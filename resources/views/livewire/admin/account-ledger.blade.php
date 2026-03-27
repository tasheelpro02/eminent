<div class="ledger-wrapper">
    <!-- Header & Mini Dashboard -->
    <div class="header-section mb-8">
        <h1 class="text-3xl font-black text-slate-800 mb-2 tracking-tight">Global Accounting Transactions</h1>
        <p class="text-slate-500 mb-8">Unified ledger of all system transactions and payments.</p>

        <div class="dashboard-cards">
            <!-- Total Invoice Value (Debit) -->
            <div class="stat-card">
                <div class="stat-icon bg-blue-100 text-blue-600">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="stat-info">
                    <label>Total Invoice Value</label>
                    <div class="value text-blue-600">AED {{ number_format($totalDebit, 2) }}</div>
                </div>
            </div>

            <!-- Total Payments (Credit) -->
            <div class="stat-card">
                <div class="stat-icon bg-emerald-100 text-emerald-600">
                    <i class="fas fa-hand-holding-dollar"></i>
                </div>
                <div class="stat-info">
                    <label>Totals Payments Received</label>
                    <div class="value text-emerald-600">AED {{ number_format($totalCredit, 2) }}</div>
                </div>
            </div>

            <!-- Total Expenses -->
            <div class="stat-card">
                <div class="stat-icon bg-red-100 text-red-600">
                    <i class="fas fa-money-bill-transfer"></i>
                </div>
                <div class="stat-info">
                    <label>Total Expenses</label>
                    <div class="value text-red-600">AED {{ number_format($totalExpense, 2) }}</div>
                </div>
            </div>

            <!-- Net Cash Flow -->
            <div class="stat-card {{ $netCash >= 0 ? 'bg-emerald-50' : 'bg-red-50' }}">
                <div class="stat-icon {{ $netCash >= 0 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                    <i class="fas fa-scale-balanced"></i>
                </div>
                <div class="stat-info">
                    <label>Net Cash Flow</label>
                    <div class="value font-black {{ $netCash >= 0 ? 'text-emerald-700' : 'text-red-700' }}">AED {{ number_format($netCash, 2) }}</div>
                </div>
            </div>
            
            <!-- Pending Balance -->
            <div class="stat-card {{ $pendingBalance > 0 ? 'bg-orange-50' : 'bg-slate-50' }}">
                <div class="stat-icon {{ $pendingBalance > 0 ? 'bg-orange-100 text-orange-600' : 'bg-slate-200 text-slate-600' }}">
                    <i class="fas fa-scale-unbalanced"></i>
                </div>
                <div class="stat-info">
                    <label>Total Pending Balance</label>
                    <div class="value {{ $pendingBalance > 0 ? 'text-orange-600' : 'text-slate-700' }}">AED {{ number_format($pendingBalance, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Actions -->
    <div class="filters-bar">
        <div class="filter-group">
            <label>Date From</label>
            <input type="date" wire:model.live="dateFrom">
        </div>
        <div class="filter-group">
            <label>Date To</label>
            <input type="date" wire:model.live="dateTo">
        </div>
        <div class="filter-group">
            <label>Type</label>
            <select wire:model.live="filterType">
                <option value="ALL">All Activity</option>
                <option value="TRANSACTION">Invoices/Transactions</option>
                <option value="PAYMENT">Payments Received</option>
                <option value="EXPENSE">Expenses Out</option>
            </select>
        </div>
        
        <div class="filter-group relative">
            <label>Customer</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-building text-slate-400"></i>
                </div>
                <input type="text" wire:model.live="searchCustomer" placeholder="Search customer..." 
                       class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                       {{ $selectedCustomerId ? 'readonly' : '' }}>
                       
                @if($selectedCustomerId)
                    <button wire:click="clearCustomerFilter" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-red-500">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>

            @if(strlen($searchCustomer) > 0 && !$selectedCustomerId)
                <div class="absolute z-50 mt-1 w-full bg-white border border-slate-100 rounded-xl shadow-xl overflow-hidden">
                    @forelse($customers as $cust)
                        <div wire:click="selectCustomer({{ $cust->id }}, '{{ addslashes($cust->company_en) }}')" 
                             class="px-4 py-3 hover:bg-slate-50 cursor-pointer border-b border-slate-50 transition-colors">
                            <div class="text-sm font-bold text-slate-700">{{ $cust->company_en }}</div>
                            <div class="text-xs text-slate-500">{{ $cust->mobile_number }}</div>
                        </div>
                    @empty
                        <div class="px-4 py-3 text-sm text-slate-500 italic">No customers found</div>
                    @endforelse
                </div>
            @endif
        </div>

        <button wire:click="resetFilters" class="btn-reset" title="Reset Filters">
            <i class="fas fa-sync-alt"></i>
        </button>

        <div class="ml-auto flex gap-2">
            <button wire:click="exportExcel" class="btn-export excel"><i class="fas fa-file-excel"></i> Excel</button>
            <button wire:click="exportPdf" class="btn-export pdf"><i class="fas fa-file-pdf"></i> PDF</button>
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Description</th>
                    <th class="text-right">Invoice Value</th>
                    <th class="text-right">Payment In</th>
                    <th class="text-right">Expense Out</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ledger as $row)
                    <tr>
                        <td>{{ $row->date->format('d M, Y') }}</td>
                        <td>
                            <span class="type-tag {{ strtolower($row->type) }}">
                                {{ $row->type }}
                            </span>
                        </td>
                        <td class="font-mono text-xs">
                            <a href="#" wire:click.prevent="viewReference('{{ $row->type }}', {{ $row->id }})" class="text-blue-600 hover:text-blue-800 hover:underline font-bold transition-colors">
                                {{ $row->ref }}
                            </a>
                        </td>
                        <td>
                            @if($row->customer_id)
                                <a href="{{ route('customers.show', $row->customer_id) }}" class="font-bold text-slate-700 hover:text-blue-600 hover:underline transition-colors border-b border-dashed border-slate-300">
                                    {{ $row->customer_name }}
                                </a>
                            @else
                                <span class="text-slate-500 italic">{{ $row->customer_name }}</span>
                            @endif
                        </td>
                        <td class="text-sm">{{ $row->description }}</td>
                        <td class="text-right font-semibold text-blue-600">{{ $row->debit > 0 ? number_format($row->debit, 2) : '—' }}</td>
                        <td class="text-right font-semibold text-emerald-600">{{ $row->credit > 0 ? number_format($row->credit, 2) : '—' }}</td>
                        <td class="text-right font-semibold text-red-600">{{ $row->expense > 0 ? number_format($row->expense, 2) : '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400 italic">No records found matching your filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Reference Modal (Reused Logic) -->
    @if($showReferenceModal && $referenceData)
        <div class="fixed inset-0 z-[1000] flex items-center justify-center p-4 sm:p-6" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px);">
            <div class="bg-white rounded-[32px] shadow-2xl w-full max-w-2xl overflow-hidden animate-in zoom-in-95 duration-200" @click.away="$wire.closeReferenceModal()">
                
                <!-- Modal Header -->
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $referenceType === 'Transaction' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600' }}">
                            <i class="fas {{ $referenceType === 'Transaction' ? 'fa-credit-card' : 'fa-money-bill-wave' }} text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 m-0">
                                {{ $referenceType }} Details
                            </h3>
                            <p class="text-sm text-slate-500 font-mono mt-1 mb-0">
                                {{ $referenceType === 'Transaction' ? '#T-'.$referenceData->id : '#P-'.$referenceData->id }}
                            </p>
                        </div>
                    </div>
                    <button wire:click="closeReferenceModal" class="w-10 h-10 rounded-full hover:bg-slate-200 text-slate-400 hover:text-slate-600 transition-colors flex items-center justify-center">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-8">
                    @if($referenceType === 'Transaction')
                        <div class="grid grid-cols-2 gap-y-6 gap-x-8 mb-6">
                            <div class="col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Customer</label>
                                <div class="font-bold text-slate-800 text-lg">{{ $referenceData->customer?->company_en ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Service</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->service?->name ?? $referenceData->service_name ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Date</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->date?->format('d M, Y') ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Reference Number</label>
                                <div class="font-mono text-sm text-slate-800 font-semibold">{{ $referenceData->reference_number ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Payment Method</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->payment_method ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Invoice Status</label>
                                <div>
                                    @if($referenceData->invoice_status === 'invoiced')
                                        <a href="{{ route('invoices', ['search' => $referenceData->invoice?->invoice_number]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-bold transition-colors">
                                            <i class="fas fa-file-invoice"></i> {{ $referenceData->invoice?->invoice_number }}
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-bold">
                                            Open
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Employee</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->employee_name ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 flex justify-between items-center">
                            <span class="text-slate-500 font-semibold">Total Amount</span>
                            <span class="text-2xl font-black text-slate-800">AED {{ number_format($referenceData->amount, 2) }}</span>
                        </div>

                    @elseif($referenceType === 'Payment')
                        <!-- Payment Details -->
                        <div class="grid grid-cols-2 gap-y-6 gap-x-8 mb-6">
                            <div class="col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Customer</label>
                                <div class="font-bold text-slate-800 text-lg">{{ $referenceData->customer?->company_en ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Date</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->payment_date?->format('d M, Y') ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Payment Method</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->payment_method ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Reference Number</label>
                                <div class="font-mono text-sm text-slate-800 font-semibold">{{ $referenceData->reference_number ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                                <div class="font-semibold {{ $referenceData->status === 'Received' ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $referenceData->status }}
                                </div>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Notes</label>
                                <div class="text-slate-600 italic text-sm">{{ $referenceData->note ?: 'No notes provided.' }}</div>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Linked Invoices</label>
                                <div class="flex flex-wrap gap-2">
                                    @forelse($referenceData->invoices as $inv)
                                        <a href="{{ route('invoices', ['search' => $inv->invoice_number]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 hover:border-blue-400 text-slate-700 hover:text-blue-700 rounded-xl text-sm font-semibold transition-all shadow-sm hover:shadow">
                                            <i class="fas fa-file-invoice text-slate-400"></i> {{ $inv->invoice_number }}
                                        </a>
                                    @empty
                                        <span class="text-slate-400 text-sm italic">No linked invoices</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="bg-emerald-50 rounded-2xl p-6 border border-emerald-100 flex justify-between items-center">
                            <span class="text- emerald-700 font-semibold">Total Amount Received</span>
                            <span class="text-2xl font-black text-emerald-700">AED {{ number_format($referenceData->amount, 2) }}</span>
                        </div>
                    @else
                        <!-- Expense Details -->
                        <div class="grid grid-cols-2 gap-y-6 gap-x-8 mb-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Date</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->date?->format('d M, Y') ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Payment Mode</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->payment_mode ?? '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Category</label>
                                <div class="font-semibold text-slate-800">{{ $referenceData->category?->name ?? 'General' }}</div>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Remarks</label>
                                <div class="text-slate-600 italic text-sm">{{ $referenceData->remark ?: 'No remarks provided.' }}</div>
                            </div>
                        </div>
                        <div class="bg-red-50 rounded-2xl p-6 border border-red-100 flex justify-between items-center">
                            <span class="text-red-700 font-semibold">Total Expense Amount</span>
                            <span class="text-2xl font-black text-red-700">AED {{ number_format($referenceData->amount, 2) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 text-right">
                    <button wire:click="closeReferenceModal" class="px-6 py-2.5 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl transition-colors shadow-sm">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif

    <style>
        .ledger-wrapper {
            padding: 30px;
            animation: fadeIn 0.5s ease-out;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 25px -10px rgba(0,0,0,0.05);
            border-radius: 20px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -10px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .stat-info label {
            display: block;
            font-size: 0.65rem;
            text-transform: uppercase;
            font-weight: 800;
            color: #64748b;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
        }

        .stat-info .value {
            font-size: 1.25rem;
            font-weight: 900;
        }

        .filters-bar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            display: flex;
            gap: 20px;
            align-items: flex-end;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .filter-group { display: flex; flex-direction: column; gap: 5px; flex: 1; }
        .filter-group label { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; }
        .filter-group input, .filter-group select {
            padding: 10px 15px; border-radius: 10px; border: 1px solid #eef2f6;
            background: white; outline: none; font-size: 0.9rem; color: #1e293b;
            height: 42px;
        }

        .btn-reset { 
            background: white; border: 1px solid #eef2f6; padding: 10px; border-radius: 10px;
            color: #64748b; cursor: pointer; height: 42px; width: 42px; display: flex; align-items: center; justify-content: center;
            transition: 0.2s;
        }
        .btn-reset:hover { background: #f1f5f9; color: #0f172a; }

        .btn-export {
            padding: 0 20px; border-radius: 10px; border: none; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; gap: 8px; transition: 0.2s; font-size: 0.9rem; height: 42px;
        }
        .btn-export.excel { background: #107c41; color: white; }
        .btn-export.pdf { background: #e11d48; color: white; }
        .btn-export:hover { transform: translateY(-2px); filter: brightness(1.1); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .table-container {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { text-align: left; padding: 18px 24px; color: #64748b; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        td { padding: 18px 24px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 0.9rem; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(248, 250, 252, 0.5); }

        .type-tag { font-size: 0.65rem; font-weight: 800; padding: 4px 8px; border-radius: 8px; text-transform: uppercase; white-space: nowrap; }
        .type-tag.transaction { background: #eff6ff; color: #2563eb; }
        .type-tag.payment { background: #dcfce7; color: #16a34a; }
        .type-tag.expense { background: #fee2e2; color: #dc2626; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</div>
