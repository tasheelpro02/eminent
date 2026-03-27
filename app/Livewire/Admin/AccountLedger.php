<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;

class AccountLedger extends Component
{
    // Filters
    public $dateFrom;
    public $dateTo;
    public $filterType = 'ALL'; // ALL, TRANSACTION, PAYMENT, EXPENSE
    public $searchCustomer = '';
    public $selectedCustomerId = '';

    // Modal State
    public $showReferenceModal = false;
    public $referenceType = '';
    public $referenceData = null;

    public function mount()
    {
        // Default to current month or similar if desired, but let's leave empty for all time initial view
        // $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        // $this->dateTo = now()->endOfMonth()->format('Y-m-d');
    }

    public function getLedgerProperty()
    {
        $transactionsQuery = Transaction::with(['customer', 'service', 'invoice'])
            ->when($this->dateFrom, fn($q) => $q->whereDate('date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('date', '<=', $this->dateTo))
            ->when($this->filterType === 'TRANSACTION', fn($q) => $q, fn($q) => in_array($this->filterType, ['PAYMENT', 'EXPENSE']) ? $q->where('id', 0) : $q)
            ->when($this->selectedCustomerId, fn($q) => $q->where('customer_id', $this->selectedCustomerId));

        $paymentsQuery = Payment::with(['customer', 'invoices'])
            ->when($this->dateFrom, fn($q) => $q->whereDate('payment_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('payment_date', '<=', $this->dateTo))
            ->when($this->filterType === 'PAYMENT', fn($q) => $q, fn($q) => in_array($this->filterType, ['TRANSACTION', 'EXPENSE']) ? $q->where('id', 0) : $q)
            ->when($this->selectedCustomerId, fn($q) => $q->where('customer_id', $this->selectedCustomerId));

        $expensesQuery = Expense::with('category')
            ->when($this->dateFrom, fn($q) => $q->whereDate('date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('date', '<=', $this->dateTo))
            ->when($this->filterType === 'EXPENSE', fn($q) => $q, fn($q) => in_array($this->filterType, ['TRANSACTION', 'PAYMENT']) ? $q->where('id', 0) : $q);
            
        if ($this->selectedCustomerId) {
            $expensesQuery->where('id', 0); // Hide expenses if a customer is selected
        }

        $transactions = $transactionsQuery->get()->map(function ($tx) {
            return [
                'id' => $tx->id,
                'date' => $tx->date,
                'type' => 'Transaction',
                'ref' => '#T-' . $tx->id,
                'customer_id' => $tx->customer_id,
                'customer_name' => $tx->customer?->company_en ?? '—',
                'description' => $tx->service?->name ?? $tx->service_name ?? 'Service',
                'debit' => $tx->amount,
                'credit' => 0,
                'expense' => 0,
            ];
        });

        $payments = $paymentsQuery->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'date' => $p->payment_date,
                'type' => 'Payment',
                'ref' => '#P-' . $p->id,
                'customer_id' => $p->customer_id,
                'customer_name' => $p->customer?->company_en ?? '—',
                'description' => ($p->payment_method ?? 'Cash') . ' - ' . ($p->reference_number ?: 'No Ref'),
                'debit' => 0,
                'credit' => $p->amount,
                'expense' => 0,
            ];
        });

        $expenses = $expensesQuery->get()->map(function ($e) {
            return [
                'id' => $e->id,
                'date' => $e->date,
                'type' => 'Expense',
                'ref' => '#E-' . $e->id,
                'customer_id' => null,
                'customer_name' => 'Internal / ' . ($e->payment_mode ?? 'Cash'),
                'description' => ($e->category?->name ?? 'General') . ' - ' . $e->remark,
                'debit' => 0,
                'credit' => 0,
                'expense' => $e->amount,
            ];
        });

        $merged = $transactions->concat($payments)->concat($expenses)->sortByDesc('date')->values();
        
        return $merged->map(function ($item) {
            return (object)$item;
        });
    }

    public function selectCustomer($id, $name)
    {
        $this->selectedCustomerId = $id;
        $this->searchCustomer = $name;
    }

    public function clearCustomerFilter()
    {
        $this->selectedCustomerId = '';
        $this->searchCustomer = '';
    }

    public function viewReference($type, $id)
    {
        $this->referenceType = $type;
        if ($type === 'Transaction') {
            $this->referenceData = Transaction::with(['customer', 'service', 'user', 'invoice'])->find($id);
        } else if ($type === 'Payment') {
            $this->referenceData = Payment::with(['customer', 'invoices'])->find($id);
        } else if ($type === 'Expense') {
            $this->referenceData = Expense::with('category')->find($id);
        }
        
        if ($this->referenceData) {
            $this->showReferenceModal = true;
        }
    }

    public function closeReferenceModal()
    {
        $this->showReferenceModal = false;
        $this->referenceData = null;
    }

    public function resetFilters()
    {
        $this->reset(['dateFrom', 'dateTo', 'filterType', 'searchCustomer', 'selectedCustomerId']);
    }

    public function exportExcel()
    {
        $data = $this->ledger;
        $csvHeader = ['Date', 'Type', 'Reference', 'Customer', 'Description', 'Invoice Value', 'Payment Received', 'Expense'];
        $filename = 'Global_Ledger_' . date('Ymd_His') . '.csv';
        
        return response()->streamDownload(function () use ($csvHeader, $data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $csvHeader);
            foreach ($data as $row) {
                fputcsv($handle, [
                    $row->date->format('d/m/Y'),
                    $row->type,
                    $row->ref,
                    $row->customer_name,
                    $row->description,
                    $row->debit,
                    $row->credit,
                    $row->expense,
                ]);
            }
            fclose($handle);
        }, $filename);
    }

    public function exportPdf()
    {
        $ledger = $this->ledger;
        $totalDebit = $ledger->sum('debit');
        $totalCredit = $ledger->sum('credit');
        $totalExpense = $ledger->sum('expense');
        $netCash = $totalCredit - $totalExpense;
        $pendingBalance = $totalDebit - $totalCredit;
        
        $pdf = Pdf::loadView('pdf.account_ledger', compact('ledger', 'totalDebit', 'totalCredit', 'totalExpense', 'netCash', 'pendingBalance'))
                    ->setPaper('a4', 'landscape');
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'Global_Ledger_' . date('Ymd_His') . '.pdf');
    }

    public function render()
    {
        $ledger = $this->ledger;
        $totalDebit = $ledger->sum('debit');
        $totalCredit = $ledger->sum('credit');
        $totalExpense = $ledger->sum('expense');
        
        $pendingBalance = $totalDebit - $totalCredit;
        $netCash = $totalCredit - $totalExpense;

        $customers = match(true) {
            strlen($this->searchCustomer) > 0 && !$this->selectedCustomerId => 
                Customer::where('company_en', 'like', '%' . $this->searchCustomer . '%')
                        ->orWhere('owner', 'like', '%' . $this->searchCustomer . '%')
                        ->take(10)->get(),
            default => Customer::take(10)->get()
        };

        return view('livewire.admin.account-ledger', [
            'ledger' => $ledger,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'totalExpense' => $totalExpense,
            'netCash' => $netCash,
            'pendingBalance' => $pendingBalance,
            'customers' => $customers,
        ])->layout('components.layouts.app');
    }
}
