<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinancialReport extends Component
{
    public $dateFrom;
    public $dateTo;

    public function mount()
    {
        // Default to beginning of the year to today for a good initial report scope
        $this->dateFrom = now()->startOfYear()->format('Y-m-d');
        $this->dateTo = now()->endOfDay()->format('Y-m-d');
    }

    public function getMetricsProperty()
    {
        // Total Invoices (Revenue)
        $totalRevenue = Invoice::when($this->dateFrom, fn($q) => $q->whereDate('invoice_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('invoice_date', '<=', $this->dateTo))
            ->sum('total_amount');

        // Total Payments Received (Cash In)
        $totalCollected = Payment::when($this->dateFrom, fn($q) => $q->whereDate('payment_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('payment_date', '<=', $this->dateTo))
            ->sum('amount');

        // Total Expenses (Cash Out)
        $totalExpenses = Expense::when($this->dateFrom, fn($q) => $q->whereDate('date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('date', '<=', $this->dateTo))
            ->sum('amount');

        // Outstanding (Invoiced but not collected - strictly global calculation)
        $outstanding = $totalRevenue - $totalCollected;
        
        // Net Profit (Revenue minus Expenses)
        $netProfit = $totalRevenue - $totalExpenses;

        return [
            'totalRevenue' => $totalRevenue,
            'totalCollected' => $totalCollected,
            'totalExpenses' => $totalExpenses,
            'outstanding' => $outstanding > 0 ? $outstanding : 0,
            'netProfit' => $netProfit,
        ];
    }

    public function getChartDataProperty()
    {
        // Group data by Month for the selected date range
        $start = Carbon::parse($this->dateFrom)->startOfMonth();
        $end = Carbon::parse($this->dateTo)->endOfMonth();
        
        $labels = [];
        $revenueData = [];
        $expenseData = [];
        $profitData = [];

        $current = $start->copy();
        while ($current <= $end) {
            $monthStart = $current->copy()->startOfMonth();
            $monthEnd = $current->copy()->endOfMonth();
            
            $labels[] = $current->format('M Y');

            $rev = Invoice::whereBetween('invoice_date', [$monthStart, $monthEnd])->sum('total_amount');
            $exp = Expense::whereBetween('date', [$monthStart, $monthEnd])->sum('amount');
            
            $revenueData[] = $rev;
            $expenseData[] = $exp;
            $profitData[] = $rev - $exp;

            $current->addMonth();
        }

        return [
            'labels' => $labels,
            'revenue' => $revenueData,
            'expense' => $expenseData,
            'profit' => $profitData,
        ];
    }

    public function getCustomerBalancesProperty()
    {
        // To get accurate balances, we need to sum for all time, not just the date filter.
        // If we filter, it's just a snapshot, but "Balance to be paid" generally implies all-time context.
        // Let's calculate all-time balance for them.
        
        $customers = Customer::with(['invoices', 'payments'])->get();
        
        return $customers->map(function ($cust) {
            $invoiced = $cust->invoices()->sum('total_amount');
            $paid = $cust->payments()->sum('amount');
            
            $diff = $invoiced - $paid;
            
            $status = 'Settled';
            $balance = 0;
            
            if ($diff > 0) {
                $status = 'Pending';
                $balance = $diff;
            } elseif ($diff < 0) {
                $status = 'Excess';
                $balance = abs($diff);
            }

            return (object) [
                'id' => $cust->id,
                'name' => $cust->company_en,
                'phone' => $cust->mobile_number,
                'total_invoiced' => $invoiced,
                'total_paid' => $paid,
                'status' => $status,
                'balance' => $balance
            ];
        })->sortByDesc('balance')->values();
    }

    public function render()
    {
        return view('livewire.admin.financial-report', [
            'metrics' => $this->metrics,
            'chartData' => $this->chartData,
            'customerBalances' => $this->customerBalances,
        ])->layout('components.layouts.app');
    }
}
