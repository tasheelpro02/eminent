<div class="customer-profile-wrapper">
    <!-- Header: Customer Info Cards -->
    <div class="profile-header">
        <div class="customer-main-card">
            <div class="customer-avatar">
                <i class="fas fa-building"></i>
            </div>
            <div class="customer-info">
                <h1>{{ $customer->company_en }}</h1>
                <div class="info-badges">
                    <span class="badge-tag"><i class="fas fa-map-marker-alt"></i> {{ $customer->emirates }}</span>
                    <span class="badge-tag"><i class="fas fa-tag"></i> Category {{ $customer->category }}</span>
                    @if($customer->is_pro)
                        <span class="badge-pro">PRO CUSTOMER</span>
                    @endif
                </div>
            </div>
            <div class="customer-stats">
                <div class="stat-item">
                    <label>Balance Due</label>
                    <span class="value {{ $finalBalance > 0 ? 'text-red' : 'text-green' }}">AED {{ number_format($finalBalance, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-card">
                <i class="fas fa-phone"></i>
                <div>
                    <label>Mobile</label>
                    <p>{{ $customer->mobile_number }}</p>
                </div>
            </div>
            <div class="detail-card">
                <i class="fas fa-envelope"></i>
                <div>
                    <label>Email</label>
                    <p>{{ $customer->email }}</p>
                </div>
            </div>
            <div class="detail-card">
                <i class="fas fa-id-card"></i>
                <div>
                    <label>MoHRE / License</label>
                    <p>{{ $customer->mohre_number }} / {{ $customer->license_number }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statement Section -->
    <div class="statement-container">
        <div class="statement-header">
            <div class="title-area">
                <h2><i class="fas fa-file-invoice-dollar"></i> Customer Statement</h2>
                <p>Detailed ledger of all transactions and payments</p>
            </div>
            
            <div class="statement-actions">
                <button wire:click="exportExcel" class="btn-export excel"><i class="fas fa-file-excel"></i> Excel</button>
                <button wire:click="exportPdf" class="btn-export pdf"><i class="fas fa-file-pdf"></i> PDF</button>
            </div>
        </div>

        <!-- Filters -->
        <div class="statement-filters">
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
                    <option value="TRANSACTION">Transactions Only</option>
                    <option value="PAYMENT">Payments Only</option>
                </select>
            </div>
            <button class="btn-reset" onclick="window.location.reload()"><i class="fas fa-sync-alt"></i></button>
        </div>

        <!-- Table -->
        <div class="statement-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Reference</th>
                        <th>Description</th>
                        <th class="text-right">Debit (Dr)</th>
                        <th class="text-right">Credit (Cr)</th>
                        <th class="text-right">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @php $runningBal = 0; @endphp
                    @forelse($statement as $row)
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
                            <td>{{ $row->description }}</td>
                            <td class="text-right debit">{{ $row->debit > 0 ? number_format($row->debit, 2) : '—' }}</td>
                            <td class="text-right credit">{{ $row->credit > 0 ? number_format($row->credit, 2) : '—' }}</td>
                            <td class="text-right balance font-bold">AED {{ number_format($row->balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">No financial activity found for this period.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($statement) > 0)
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-right font-bold">Totals:</td>
                            <td class="text-right font-bold text-red">AED {{ number_format($totalDebit, 2) }}</td>
                            <td class="text-right font-bold text-green">AED {{ number_format($totalCredit, 2) }}</td>
                            <td class="text-right font-bold {{ $finalBalance > 0 ? 'text-red' : 'text-green' }}" style="background: rgba(0,0,0,0.02)">
                                AED {{ number_format($finalBalance, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Reference Modal -->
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

                    @else
                        <!-- Payment Details -->
                        <div class="grid grid-cols-2 gap-y-6 gap-x-8 mb-6">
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
                            <span class="text-emerald-700 font-semibold">Total Amount Received</span>
                            <span class="text-2xl font-black text-emerald-700">AED {{ number_format($referenceData->amount, 2) }}</span>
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
        .customer-profile-wrapper { display: flex; flex-direction: column; gap: 30px; animation: fadeIn 0.5s ease-out; }
        
        /* Header Section */
        .profile-header { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; }
        
        .customer-main-card {
            background: white; border-radius: 32px; padding: 30px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 25px;
            position: relative; overflow: hidden;
        }
        .customer-avatar {
            width: 80px; height: 80px; background: #eef2ff; color: #4f46e5;
            border-radius: 24px; display: flex; align-items: center; justify-content: center; font-size: 2rem;
        }
        .customer-info h1 { margin: 0; font-size: 1.8rem; color: #1e293b; font-weight: 800; }
        .info-badges { display: flex; gap: 10px; margin-top: 8px; }
        .badge-tag { background: #f1f5f9; color: #64748b; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-pro { background: #4f46e5; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 800; }
        
        .customer-stats { margin-left: auto; text-align: right; }
        .stat-item label { display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase; }
        .stat-item .value { font-size: 2rem; font-weight: 800; }
        
        .details-grid { display: grid; grid-template-columns: 1fr; gap: 10px; }
        .detail-card {
            background: white; border-radius: 20px; padding: 15px 20px;
            display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }
        .detail-card i { color: #64748b; font-size: 1.1rem; width: 24px; }
        .detail-card label { display: block; font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; }
        .detail-card p { margin: 0; font-size: 0.95rem; color: #1e293b; font-weight: 600; }

        /* Statement Section */
        .statement-container {
            background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(16px);
            border-radius: 40px; border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 50px -20px rgba(0,0,0,0.1); padding: 35px;
        }
        .statement-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
        .title-area h2 { margin: 0; font-size: 1.5rem; color: #1e293b; font-weight: 700; }
        .title-area p { margin: 5px 0 0; color: #64748b; font-size: 0.9rem; }
        
        .statement-actions { display: flex; gap: 12px; }
        .btn-export {
            padding: 10px 20px; border-radius: 12px; border: none; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; gap: 8px; transition: 0.2s; font-size: 0.9rem;
        }
        .btn-export.excel { background: #107c41; color: white; }
        .btn-export.pdf { background: #e11d48; color: white; }
        .btn-export:hover { transform: translateY(-2px); filter: brightness(1.1); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .statement-filters {
            background: #f8fafc; border-radius: 20px; padding: 20px; margin-bottom: 25px;
            display: flex; gap: 20px; align-items: flex-end; border: 1px solid #eef2f6;
        }
        .filter-group { display: flex; flex-direction: column; gap: 5px; flex: 1; }
        .filter-group label { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; }
        .filter-group input, .filter-group select {
            padding: 10px 15px; border-radius: 10px; border: 1px solid #eef2f6;
            background: white; outline: none; font-size: 0.9rem; color: #1e293b;
        }
        .btn-reset { 
            background: white; border: 1px solid #eef2f6; padding: 10px; border-radius: 10px;
            color: #64748b; cursor: pointer; height: 42px; width: 42px; display: flex; align-items: center; justify-content: center;
        }

        .statement-table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { text-align: left; padding: 15px 20px; color: #64748b; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 0.95rem; }
        
        .type-tag { font-size: 0.7rem; font-weight: 800; padding: 4px 10px; border-radius: 8px; text-transform: uppercase; }
        .type-tag.transaction { background: #eef2ff; color: #4f46e5; }
        .type-tag.payment { background: #f0fdf4; color: #16a34a; }
        
        .text-red { color: #e11d48 !important; }
        .text-green { color: #16a34a !important; }
        .text-right { text-align: right; }
        .font-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
        .font-bold { font-weight: 700; }
        
        .empty-state { text-align: center; padding: 80px !important; color: #94a3b8; font-style: italic; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        @media (max-width: 992px) {
            .profile-header { grid-template-columns: 1fr; }
            .details-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
    </style>
</div>
