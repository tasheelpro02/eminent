<div>
    <table>
        <thead>
            <tr><th>Customer</th><th class="text-right">Balance</th></tr>
        </thead>
        <tbody>
            @forelse($topBalances as $customer)
                <tr>
                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}" class="font-bold text-slate-700 hover:text-blue-600 transition-colors">
                            {{ $customer->company_en }}
                        </a>
                    </td>
                    <td class="text-right font-black text-red-600 text-sm">
                        AED {{ number_format($customer->balance_due, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-center py-6 text-slate-400 italic">No outstanding balances.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($topBalances->hasPages())
        <div class="mt-4 px-2">
            {{ $topBalances->links() }}
        </div>
    @endif
</div>
