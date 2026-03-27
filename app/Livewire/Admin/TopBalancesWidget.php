<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class TopBalancesWidget extends Component
{
    use WithPagination;

    // Use a custom pagination theme or bootstrap/tailwind defaults if available
    protected $paginationTheme = 'tailwind';

    public function render()
    {
        // Subquery for total invoiced amount
        $invoicedSubquery = DB::table('invoices')
            ->selectRaw('SUM(total_amount)')
            ->whereColumn('customer_id', 'customers.id');

        // Subquery for total payments received
        $paidSubquery = DB::table('payments')
            ->selectRaw('SUM(amount)')
            ->whereColumn('customer_id', 'customers.id');

        $topBalances = Customer::select('customers.*')
            ->selectRaw("COALESCE(({$invoicedSubquery->toSql()}), 0) - COALESCE(({$paidSubquery->toSql()}), 0) as balance_due")
            // Apply bounds from subquery manually instead of using mergeBindings since they don't have bindings right now
            ->having('balance_due', '>', 0)
            ->orderByDesc('balance_due')
            ->paginate(5);

        return view('livewire.admin.top-balances-widget', [
            'topBalances' => $topBalances,
        ]);
    }
}
