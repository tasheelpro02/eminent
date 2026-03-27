<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerDetail extends Component
{
    public Customer $customer;
    
    // Filters
    public $dateFrom;
    public $dateTo;
    public $filterType = 'ALL'; // ALL, TRANSACTION, PAYMENT

    // Modal State
    public $showReferenceModal = false;
    public $referenceType = '';
    public $referenceData = null;

    public function mount(Customer $customer)
    {
        $this->customer = $customer;
    }

    public function getStatementProperty()
    {
        $transactions = Transaction::where('customer_id', $this->customer->id)
            ->with('service')
            ->when($this->dateFrom, fn($q) => $q->whereDate('date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('date', '<=', $this->dateTo))
            ->when($this->filterType === 'TRANSACTION', fn($q) => $q, fn($q) => $this->filterType === 'PAYMENT' ? $q->where('id', 0) : $q)
            ->get()
            ->map(function ($tx) {
                return [
                    'id' => $tx->id,
                    'date' => $tx->date,
                    'type' => 'Transaction',
                    'ref' => '#T-' . $tx->id,
                    'description' => $tx->service?->name ?? $tx->service_name ?? 'Service',
                    'debit' => $tx->amount,
                    'credit' => 0,
                ];
            });

        $payments = Payment::where('customer_id', $this->customer->id)
            ->when($this->dateFrom, fn($q) => $q->whereDate('payment_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('payment_date', '<=', $this->dateTo))
            ->when($this->filterType === 'PAYMENT', fn($q) => $q, fn($q) => $this->filterType === 'TRANSACTION' ? $q->where('id', 0) : $q)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'date' => $p->payment_date,
                    'type' => 'Payment',
                    'ref' => '#P-' . $p->id,
                    'description' => ($p->payment_method ?? 'Cash') . ' - ' . ($p->reference_number ?: 'No Ref'),
                    'debit' => 0,
                    'credit' => $p->amount,
                ];
            });

        $merged = $transactions->concat($payments)->sortBy('date');

        $runningBalance = 0;
        return $merged->map(function ($item) use (&$runningBalance) {
            $runningBalance += ($item['debit'] - $item['credit']);
            $item['balance'] = $runningBalance;
            return (object)$item;
        });
    }

    public function viewReference($type, $id)
    {
        $this->referenceType = $type;
        if ($type === 'Transaction') {
            $this->referenceData = Transaction::with(['service', 'user', 'invoice'])->find($id);
        } else if ($type === 'Payment') {
            $this->referenceData = Payment::with('invoices')->find($id);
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

    public function exportExcel()
    {
        $data = $this->statement;
        $csvHeader = ['Date', 'Type', 'Reference', 'Description', 'Debit (Dr)', 'Credit (Cr)', 'Balance'];
        $filename = 'Statement_' . str_replace(' ', '_', $this->customer->company_en) . '_' . date('Ymd') . '.csv';
        
        return response()->streamDownload(function () use ($csvHeader, $data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $csvHeader);
            foreach ($data as $row) {
                fputcsv($handle, [
                    $row->date->format('d/m/Y'),
                    $row->type,
                    $row->ref,
                    $row->description,
                    $row->debit,
                    $row->credit,
                    $row->balance
                ]);
            }
            fclose($handle);
        }, $filename);
    }

    public function exportPdf()
    {
        $statement = $this->statement;
        $customer = $this->customer;
        
        $pdf = Pdf::loadView('pdf.customer_statement', compact('statement', 'customer'));
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'Statement_' . $customer->id . '.pdf');
    }

    public function render()
    {
        return view('livewire.admin.customer-detail', [
            'statement' => $this->statement,
            'totalDebit' => $this->statement->sum('debit'),
            'totalCredit' => $this->statement->sum('credit'),
            'finalBalance' => $this->statement->last()?->balance ?? 0
        ]);
    }
}
