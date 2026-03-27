<div class="balance-container">
    <div class="page-header">
        <h1><i class="fas fa-wallet text-blue-600"></i> Account Balance</h1>
        <button wire:click="openNewModeModal" class="btn-primary-sm">
            <i class="fas fa-plus-circle"></i> Add New Payment Mode
        </button>
    </div>

    <!-- Total Balance Card -->
    <div class="total-balance-card">
        <div class="total-balance-label">Total Available Balance</div>
        <div class="total-balance-amount">
            <span>{{ number_format($this->totalAvailable, 2) }}</span> 
            <span class="total-balance-currency">AED</span>
        </div>
    </div>

    <!-- Date Filter Bar -->
    <div class="filter-bar-balance">
        <div class="filter-group">
            <label><i class="fas fa-calendar-alt"></i> Balance as of date</label>
            <input type="date" wire:model.live="dateFilter">
        </div>
        <button wire:click="resetDateFilter" class="btn-outline ml-4">
            <i class="fas fa-undo-alt"></i> Reset
        </button>
        <div class="text-xs text-blue-800 ml-auto font-semibold flex items-center gap-2">
            <i class="fas fa-info-circle"></i> Balance = Initial + Payments In - Transactions Out - Expenses Out
        </div>
    </div>

    <!-- Payment Mode Cards Grid -->
    <div class="balance-cards-grid">
        @forelse($modes as $mode)
            @php
                $iconClass = $mode['icon'] ?? 'fa-wallet';
                // Fallback for older modes without icons
                if (!$mode['icon']) {
                    $lowerName = strtolower($mode['name']);
                    if (str_contains($lowerName, 'cash')) $iconClass = 'fa-money-bill-wave text-emerald-600';
                    elseif (str_contains($lowerName, 'card')) $iconClass = 'fa-credit-card text-blue-600';
                    elseif (str_contains($lowerName, 'bank') || str_contains($lowerName, 'transfer')) $iconClass = 'fa-building-columns text-indigo-600';
                    elseif (str_contains($lowerName, 'cheque')) $iconClass = 'fa-money-check-dollar text-orange-500';
                }
                
                // Ensure text colors for common icons if they are just the class name
                $displayIcon = $iconClass;
                if (!str_contains($displayIcon, 'text-')) {
                    if (str_contains($displayIcon, 'money-bill')) $displayIcon .= ' text-emerald-600';
                    elseif (str_contains($displayIcon, 'credit-card')) $displayIcon .= ' text-blue-600';
                    elseif (str_contains($displayIcon, 'building-columns')) $displayIcon .= ' text-indigo-600';
                    elseif (str_contains($displayIcon, 'money-check')) $displayIcon .= ' text-orange-500';
                    elseif (str_contains($displayIcon, 'mobile')) $displayIcon .= ' text-purple-600';
                    elseif (str_contains($displayIcon, 'coins')) $displayIcon .= ' text-yellow-500';
                }
            @endphp
            <div class="balance-card">
                <a href="{{ route('accounting.balances.detail', ['mode' => $mode['name']]) }}" class="block no-underline transition-all hover:opacity-80">
                    <div class="card-icon"><i class="fas {{ $displayIcon }}"></i></div>
                    <div class="card-mode">{{ $mode['name'] }}</div>
                    <div class="card-balance font-black {{ $mode['balance'] >= 0 ? 'text-blue-600' : 'text-red-500' }}">
                        {{ number_format($mode['balance'], 2) }} <span class="text-sm font-semibold">AED</span>
                    </div>
                    <div class="text-right mt-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-500 bg-blue-50 px-2 py-1 rounded-md">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </span>
                    </div>
                </a>
                <div class="card-sub">
                    <span class="font-semibold text-slate-500">Initial: {{ number_format($mode['initial'], 2) }} AED</span>
                    <button wire:click="openEditModal({{ $mode['id'] }})" class="edit-initial-btn">
                        <i class="fas fa-pen"></i> Edit
                    </button>
                    <button wire:click="deleteMode({{ $mode['id'] }})" 
                            wire:confirm="Are you sure you want to delete this payment mode? All calculations for this mode will be removed from this dashboard." 
                            class="delete-mode-btn">
                        <i class="fas fa-trash-alt"></i> Delete
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <div class="text-slate-400 mb-2"><i class="fas fa-wallet text-4xl"></i></div>
                <p class="font-semibold text-slate-600">No payment modes found.</p>
                <p class="text-sm text-slate-400">Click "Add New Payment Mode" to get started.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal for adding new payment mode -->
    @if($showNewModeModal)
    <div class="modal open">
        <div class="modal-content">
            <h3 class="text-xl font-bold text-slate-800"><i class="fas fa-plus-circle text-blue-600"></i> Add New Payment Mode</h3>
            
            <div class="mt-4">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Payment Mode Name</label>
                <input type="text" wire:model="newModeName" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="e.g., Physical Cash, Stripe, PayPal">
                @error('newModeName') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mt-4">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Initial Balance (AED)</label>
                <input type="number" wire:model="newModeInitial" step="0.01" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="0.00">
                @error('newModeInitial') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mt-5">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-3">Choose Icon</label>
                <div class="grid grid-cols-5 gap-3">
                    @foreach(['fa-wallet', 'fa-credit-card', 'fa-money-bill-wave', 'fa-building-columns', 'fa-money-check-dollar', 'fa-coins', 'fa-piggy-bank', 'fa-hand-holding-dollar', 'fa-mobile-screen-button', 'fa-vault'] as $icon)
                        <button type="button" 
                                wire:click="$set('newModeIcon', '{{ $icon }}')"
                                class="w-full aspect-square rounded-xl border-2 flex items-center justify-center text-xl transition-all {{ $newModeIcon === $icon ? 'border-blue-500 bg-blue-50 text-blue-600 shadow-sm' : 'border-slate-100 text-slate-400 hover:border-slate-200 hover:bg-slate-50' }}">
                            <i class="fas {{ $icon }}"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="modal-buttons">
                <button wire:click="$set('showNewModeModal', false)" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition-colors">Cancel</button>
                <button wire:click="saveNewMode" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors">Add Mode</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal for editing initial balance -->
    @if($showEditModal)
    <div class="modal open">
        <div class="modal-content">
            <h3 class="text-xl font-bold text-slate-800"><i class="fas fa-edit text-blue-600"></i> Edit Initial Balance</h3>
            <p class="mb-4 text-sm font-semibold text-slate-500">Mode: <span class="text-slate-800">{{ $editingModeName }}</span></p>
            
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Initial Balance (AED)</label>
                <input type="number" wire:model="editInitialBalance" step="0.01" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                @error('editInitialBalance') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="modal-buttons">
                <button wire:click="$set('showEditModal', false)" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition-colors">Cancel</button>
                <button wire:click="saveEditMode" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors">Update Balance</button>
            </div>
        </div>
    </div>
    @endif

    <style>
        .balance-container { padding: 30px; animation: fadeIn 0.4s ease-out; }
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 15px; }
        .page-header h1 { font-size: 2rem; font-weight: 800; color: #1e293b; margin: 0; }

        .total-balance-card {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.08), rgba(37, 99, 235, 0.02));
            backdrop-filter: blur(16px); border-radius: 32px; padding: 32px 40px; margin-bottom: 32px;
            border: 1px solid rgba(255,255,255,0.8); box-shadow: 0 15px 35px -15px rgba(0,0,0,0.05); text-align: center;
        }
        .total-balance-label { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 2px; color: #3b82f6; font-weight: 800; margin-bottom: 8px; }
        .total-balance-amount { font-size: 3.5rem; font-weight: 900; color: #0f172a; line-height: 1.2; }
        .total-balance-currency { font-size: 1.5rem; font-weight: 600; color: #64748b; }

        .filter-bar-balance {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border-radius: 20px;
            padding: 16px 24px; margin-bottom: 32px; display: flex; align-items: flex-end; gap: 1rem;
            border: 1px solid rgba(255,255,255,0.9); box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        .filter-group label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748b; }
        .filter-group input { background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 16px; font-size: 0.95rem; font-weight: 600; outline: none; }
        .filter-group input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }

        .btn-primary-sm { background: #2563eb; color: white; font-weight: 700; padding: 10px 24px; border-radius: 14px; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; border: none; cursor: pointer; }
        .btn-primary-sm:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37,99,235,0.3); }
        .btn-outline { background: white; border: 1px solid #e2e8f0; color: #64748b; padding: 10px 20px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-outline:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }

        .balance-cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; margin-bottom: 2rem; }
        .balance-card {
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(16px);
            border-radius: 24px; padding: 24px; border: 1px solid rgba(255,255,255,1);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05); transition: 0.3s;
        }
        .balance-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px -15px rgba(0,0,0,0.1); border-color: #e0e7ff; }
        .card-icon { font-size: 2.5rem; margin-bottom: 12px; }
        .card-mode { font-size: 1.25rem; font-weight: 800; color: #1e293b; margin-bottom: 4px; }
        .card-balance { font-size: 2rem; margin: 12px 0; }
        .card-sub { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; border-top: 1px solid #f1f5f9; padding-top: 16px; font-size: 0.85rem; }
        
        .edit-initial-btn { background: none; border: none; color: #3b82f6; cursor: pointer; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border-radius: 6px; transition: 0.2s; }
        .edit-initial-btn:hover { background: #eff6ff; }
        
        .delete-mode-btn { background: none; border: none; color: #ef4444; cursor: pointer; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border-radius: 6px; transition: 0.2s; }
        .delete-mode-btn:hover { background: #fef2f2; }

        .modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px); z-index: 1000; justify-content: center; align-items: center; padding: 20px; }
        .modal.open { display: flex; animation: fadeIn 0.2s ease-out; }
        .modal-content { background: white; border-radius: 24px; padding: 32px; width: 100%; max-width: 440px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); animation: zoomIn 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        .modal-buttons { display: flex; justify-content: flex-end; gap: 12px; margin-top: 32px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</div>
