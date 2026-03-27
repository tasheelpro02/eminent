<div class="detail-container">
    <div class="detail-header">
        <div class="header-left">
            <a href="{{ route('accounting.balances') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Accounts
            </a>
            <h1>{{ $modeName }} Detail Dashboard</h1>
        </div>
        <div class="header-right flex items-center gap-6">
            <div class="filter-controls flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div class="input-group-inline">
                    <label>From</label>
                    <input type="date" wire:model.live="fromDate">
                </div>
                <div class="input-group-inline">
                    <label>To</label>
                    <input type="date" wire:model.live="toDate">
                </div>
            </div>
            
            <div class="export-actions flex items-center gap-2">
                <button wire:click="exportExcel" class="btn-export excel">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
                <button wire:click="exportPDF" class="btn-export pdf">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
            </div>

            <div class="current-balance-badge p-0 shadow-none border-none">
                <span class="label">Current Balance</span>
                <span class="amount {{ $currentBalance >= 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                    {{ number_format($currentBalance, 2) }} <small>AED</small>
                </span>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="stats-grid">
        <div class="stat-card initial">
            <div class="stat-icon"><i class="fas fa-flag"></i></div>
            <div class="stat-info">
                <span class="stat-label">Initial Balance</span>
                <span class="stat-value">{{ number_format($initialBalance, 2) }} <small>AED</small></span>
            </div>
        </div>
        <div class="stat-card payments">
            <div class="stat-icon"><i class="fas fa-arrow-up"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Payments (In)</span>
                <span class="stat-value">{{ number_format($totalPayments, 2) }} <small>AED</small></span>
            </div>
        </div>
        <div class="stat-card transactions">
            <div class="stat-icon"><i class="fas fa-arrow-down"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Transactions (Out)</span>
                <span class="stat-value">{{ number_format($totalTransactions, 2) }} <small>AED</small></span>
            </div>
        </div>
        <div class="stat-card expenses">
            <div class="stat-icon"><i class="fas fa-receipt"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Expenses (Out)</span>
                <span class="stat-value">{{ number_format($totalExpenses, 2) }} <small>AED</small></span>
            </div>
        </div>
    </div>

    <!-- Tabs/Sections -->
    <div class="sections-container" x-data="{ activeTab: 'transactions' }">
        <div class="tabs-bar">
            <button @click="activeTab = 'transactions'" :class="{ 'active': activeTab === 'transactions' }">
                <i class="fas fa-exchange-alt"></i> Transactions ({{ $transactions->count() }})
            </button>
            <button @click="activeTab = 'payments'" :class="{ 'active': activeTab === 'payments' }">
                <i class="fas fa-money-bill-wave"></i> Payments ({{ $payments->count() }})
            </button>
            <button @click="activeTab = 'expenses'" :class="{ 'active': activeTab === 'expenses' }">
                <i class="fas fa-wallet"></i> Expenses ({{ $expenses->count() }})
            </button>
        </div>

        <!-- Transactions Section -->
        <div x-show="activeTab === 'transactions'" class="tab-content" x-transition>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Reference</th>
                            <th class="text-right">Amount (AED)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $txn)
                            <tr>
                                <td>{{ $txn->date ? $txn->date->format('d M Y') : '—' }}</td>
                                <td>{{ $txn->customer?->company_en ?? '—' }}</td>
                                <td>{{ $txn->service?->name ?? '—' }}</td>
                                <td><span class="ref-badge">{{ $txn->reference_number }}</span></td>
                                <td class="text-right font-bold text-slate-700">{{ number_format($txn->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No transactions recorded for this mode.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments Section -->
        <div x-show="activeTab === 'payments'" class="tab-content" x-transition style="display: none;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th class="text-right">Amount (AED)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $pay)
                            <tr>
                                <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '—' }}</td>
                                <td>{{ $pay->customer?->company_en ?? '—' }}</td>
                                <td>
                                    <span class="status-badge {{ $pay->status === 'Received' ? 'received' : 'pending' }}">
                                        {{ $pay->status }}
                                    </span>
                                </td>
                                <td><span class="ref-badge">{{ $pay->reference_number }}</span></td>
                                <td class="text-right font-bold text-emerald-600">{{ number_format($pay->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No payments recorded for this mode.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Expenses Section -->
        <div x-show="activeTab === 'expenses'" class="tab-content" x-transition style="display: none;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Remark</th>
                            <th class="text-right">Amount (AED)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            <tr>
                                <td>{{ $exp->date ? $exp->date->format('d M Y') : '—' }}</td>
                                <td>{{ $exp->category?->name ?? '—' }}</td>
                                <td>{{ $exp->remark }}</td>
                                <td class="text-right font-bold text-rose-500">{{ number_format($exp->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">No expenses recorded for this mode.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .detail-container { padding: 40px; animation: slideUp 0.5s ease-out; }
        
        .detail-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; gap: 20px; flex-wrap: wrap; }
        .header-left h1 { font-size: 2.22rem; font-weight: 900; color: #0f172a; margin: 10px 0 0; letter-spacing: -1px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-weight: 700; text-decoration: none; font-size: 0.9rem; transition: 0.2s; }
        .back-link:hover { color: #2563eb; transform: translateX(-4px); }

        .header-right { gap: 1.5rem; flex-wrap: wrap; }
        .input-group-inline { display: flex; flex-direction: column; gap: 2px; }
        .input-group-inline label { font-size: 0.65rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-left: 4px; }
        .input-group-inline input { border: 1px solid #e2e8f0; border-radius: 12px; padding: 6px 12px; font-size: 0.85rem; font-weight: 600; background: #f8fafc; outline: none; }
        .input-group-inline input:focus { border-color: #3b82f6; background: white; }

        .btn-export { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 16px; font-weight: 700; border: none; cursor: pointer; transition: 0.2s; color: white; font-size: 0.9rem; }
        .btn-export.excel { background: #107c41; box-shadow: 0 4px 12px rgba(16, 124, 65, 0.2); }
        .btn-export.pdf { background: #e11d48; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.2); }
        .btn-export:hover { transform: translateY(-2px); filter: brightness(1.1); }

        .current-balance-badge { background: white; padding: 20px 32px; border-radius: 24px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.03); text-align: right; }
        .current-balance-badge .label { display: block; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-bottom: 4px; }
        .current-balance-badge .amount { font-size: 2rem; font-weight: 900; }
        .current-balance-badge small { font-size: 1rem; color: #94a3b8; margin-left: 4px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 48px; }
        .stat-card { background: white; border-radius: 28px; padding: 24px; display: flex; align-items: center; gap: 20px; border: 1px solid rgba(0,0,0,0.02); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }
        .stat-icon { width: 56px; height: 56px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .stat-label { display: block; font-size: 0.8rem; font-weight: 700; color: #64748b; margin-bottom: 2px; }
        .stat-value { font-size: 1.25rem; font-weight: 800; color: #1e293b; }
        .stat-value small { font-size: 0.8rem; color: #94a3b8; font-weight: 600; }

        .stat-card.initial .stat-icon { background: #f1f5f9; color: #475569; }
        .stat-card.payments .stat-icon { background: #ecfdf5; color: #059669; }
        .stat-card.transactions .stat-icon { background: #f8fafc; color: #1e293b; }
        .stat-card.expenses .stat-icon { background: #fef2f2; color: #e11d48; }

        .sections-container { background: white; border-radius: 32px; padding: 12px; border: 1px solid rgba(0,0,0,0.03); box-shadow: 0 20px 50px -10px rgba(0,0,0,0.03); }
        .tabs-bar { display: flex; gap: 8px; padding: 8px; background: #f8fafc; border-radius: 24px; margin-bottom: 12px; }
        .tabs-bar button { flex: 1; padding: 14px; border-radius: 18px; border: none; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.2s; color: #64748b; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .tabs-bar button i { font-size: 1.1rem; }
        .tabs-bar button:hover { background: #f1f5f9; color: #1e293b; }
        .tabs-bar button.active { background: white; color: #2563eb; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        .tab-content { padding: 12px; }
        .table-wrapper { border-radius: 20px; overflow: hidden; border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #f8fafc; padding: 18px; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: 800; }
        td { padding: 18px; border-bottom: 1px solid #f8fafc; font-size: 0.95rem; color: #1e293b; }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fcfdfe; }

        .ref-badge { font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 6px; font-weight: 600; }
        .status-badge { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; padding: 4px 10px; border-radius: 50px; }
        .status-badge.received { background: #ecfdf5; color: #059669; }
        .status-badge.pending { background: #fffbeb; color: #d97706; }
        .empty-state { text-align: center; padding: 60px !important; color: #94a3b8; font-style: italic; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .text-right { text-align: right; }
    </style>
</div>
