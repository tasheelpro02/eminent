<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\PaymentMode;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Expense;
use Carbon\Carbon;

class PaymentModeDetail extends Component
{
    public $modeName;
    public $paymentMode;
    public $initialBalance;
    
    // Filters
    public $fromDate;
    public $toDate;
    
    // Totals
    public $totalTransactions = 0;
    public $totalPayments = 0;
    public $totalExpenses = 0;
    public $currentBalance = 0;

    public function mount($mode)
    {
        $this->modeName = $mode;
        $this->paymentMode = PaymentMode::where('name', $mode)->firstOrFail();
        $this->initialBalance = $this->paymentMode->initial_balance;
        
        // Default to current month
        $this->fromDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->toDate = Carbon::now()->format('Y-m-d');
    }

    public function getData($type, $filtered = true)
    {
        $query = null;
        if ($type === 'transactions') {
            $query = Transaction::with(['customer', 'service'])->where('payment_method', $this->modeName);
            if ($filtered) {
                if ($this->fromDate) $query->where('date', '>=', $this->fromDate);
                if ($this->toDate) $query->where('date', '<=', $this->toDate);
            }
            return $query->orderBy('date', 'desc')->get();
        } elseif ($type === 'payments') {
            $query = Payment::with('customer')->where('payment_method', $this->modeName);
            if ($filtered) {
                if ($this->fromDate) $query->where('payment_date', '>=', $this->fromDate);
                if ($this->toDate) $query->where('payment_date', '<=', $this->toDate);
            }
            return $query->orderBy('payment_date', 'desc')->get();
        } elseif ($type === 'expenses') {
            $query = Expense::with('category')->where('payment_mode', $this->modeName);
            if ($filtered) {
                if ($this->fromDate) $query->where('date', '>=', $this->fromDate);
                if ($this->toDate) $query->where('date', '<=', $this->toDate);
            }
            return $query->orderBy('date', 'desc')->get();
        }
        return collect();
    }

    public function exportExcel()
    {
        $txns = $this->getData('transactions');
        $pays = $this->getData('payments');
        $exps = $this->getData('expenses');

        $filename = "payment_mode_" . str_replace(' ', '_', $this->modeName) . "_report_" . now()->format('Y-m-d') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($txns, $pays, $exps) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ["Report for: " . $this->modeName]);
            fputcsv($file, ["Date Range: " . ($this->fromDate ?? 'All') . " to " . ($this->toDate ?? 'All')]);
            fputcsv($file, []);

            // Summary
            fputcsv($file, ["SUMMARY"]);
            fputcsv($file, ["Type", "Total Amount (AED)"]);
            fputcsv($file, ["Initial Balance", number_format($this->initialBalance, 2)]);
            fputcsv($file, ["Payments (In)", number_format($pays->sum('amount'), 2)]);
            fputcsv($file, ["Transactions (Out)", number_format($txns->sum('amount'), 2)]);
            fputcsv($file, ["Expenses (Out)", number_format($exps->sum('amount'), 2)]);
            fputcsv($file, ["Current Balance", number_format($this->initialBalance + $pays->sum('amount') - $txns->sum('amount') - $exps->sum('amount'), 2)]);
            fputcsv($file, []);

            // Transactions
            fputcsv($file, ["TRANSACTIONS"]);
            fputcsv($file, ["Date", "Customer", "Service", "Reference", "Amount (AED)"]);
            foreach ($txns as $t) {
                fputcsv($file, [$t->date->format('Y-m-d'), $t->customer?->company_en, $t->service?->name, $t->reference_number, number_format($t->amount, 2)]);
            }
            fputcsv($file, []);

            // Payments
            fputcsv($file, ["PAYMENTS"]);
            fputcsv($file, ["Date", "Customer", "Status", "Reference", "Amount (AED)"]);
            foreach ($pays as $p) {
                fputcsv($file, [$p->payment_date->format('Y-m-d'), $p->customer?->company_en, $p->status, $p->reference_number, number_format($p->amount, 2)]);
            }
            fputcsv($file, []);

            // Expenses
            fputcsv($file, ["EXPENSES"]);
            fputcsv($file, ["Date", "Category", "Remark", "Amount (AED)"]);
            foreach ($exps as $e) {
                fputcsv($file, [$e->date->format('Y-m-d'), $e->category?->name, $e->remark, number_format($e->amount, 2)]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPDF()
    {
        $txns = $this->getData('transactions');
        $pays = $this->getData('payments');
        $exps = $this->getData('expenses');
        
        $summary = [
            'initial' => $this->initialBalance,
            'payments' => $pays->sum('amount'),
            'transactions' => $txns->sum('amount'),
            'expenses' => $exps->sum('amount'),
            'balance' => $this->initialBalance + $pays->sum('amount') - $txns->sum('amount') - $exps->sum('amount')
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.payment_mode_report', [
            'modeName' => $this->modeName,
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
            'transactions' => $txns,
            'payments' => $pays,
            'expenses' => $exps,
            'summary' => $summary,
            'date' => now()->format('d/m/Y H:i')
        ]);

        return response()->streamDownload(function() use($pdf) {
            echo $pdf->output();
        }, "payment_mode_" . str_replace(' ', '_', $this->modeName) . "_report_" . now()->format('Y-m-d') . ".pdf");
    }

    public function render()
    {
        $txns = $this->getData('transactions');
        $pays = $this->getData('payments');
        $exps = $this->getData('expenses');

        $this->totalTransactions = $txns->sum('amount');
        $this->totalPayments = $pays->sum('amount');
        $this->totalExpenses = $exps->sum('amount');
        $this->currentBalance = $this->initialBalance + $this->totalPayments - $this->totalTransactions - $this->totalExpenses;

        return view('livewire.admin.payment-mode-detail', [
            'transactions' => $txns,
            'payments' => $pays,
            'expenses' => $exps
        ])->layout('components.layouts.app');
    }
}
