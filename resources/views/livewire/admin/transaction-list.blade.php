<div x-data="{ isCreating: @entangle('isCreating') }">
    <!-- Search & Stats Row -->
    <div class="txn-search-row flex flex-wrap justify-between items-center gap-4">
        <div class="txn-filter-bar flex-1">
            <span class="filter-label">
                <i class="fas fa-search"></i> Search
            </span>
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Customer, company, reference, service or employee..."
                class="txn-search-input"
            >
            <div wire:loading wire:target="search" class="ml-2">
                <i class="fas fa-circle-notch fa-spin text-blue-500"></i>
            </div>
            <div class="txn-stats">
                {{ $totalCount }} {{ \Illuminate\Support\Str::plural('transaction', $totalCount) }}
            </div>
        </div>
        @canany(['create-Transactions'])
        <button wire:click="createTransaction" class="bg-[#1f3a60] hover:bg-[#2a4b7a] text-white px-8 py-3.5 rounded-full font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all flex items-center gap-3 shrink-0 border border-white/20">
            <i class="fas fa-plus text-xl"></i> 
            <span>New Transaction</span>
        </button>
        @endcanany
    </div>

    <!-- Transactions Card -->
    <div class="txn-card relative mt-6">
        <!-- Loading overlay -->
        <div wire:loading.flex wire:target="search, sortBy, gotoPage" 
             class="absolute inset-0 bg-white/40 backdrop-blur-[2px] z-10 items-center justify-center rounded-[48px]">
            <div class="flex flex-col items-center gap-3">
                <div class="w-12 h-12 border-4 border-blue-100 border-t-blue-500 rounded-full animate-spin"></div>
                <span class="text-blue-600 font-semibold text-sm">Loading...</span>
            </div>
        </div>

        <!-- Table -->
        <div class="txn-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th wire:click="sortBy('date')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Date
                            @if($sortBy === 'date')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('customer')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Customer
                            @if($sortBy === 'customer')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('company_name')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Company Name
                            @if($sortBy === 'company_name')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('employee_name')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Employee
                            @if($sortBy === 'employee_name')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('service')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Service
                            @if($sortBy === 'service')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('reference_number')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Reference #
                            @if($sortBy === 'reference_number')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('amount')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Amount (AED)
                            @if($sortBy === 'amount')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('status')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors text-center">
                            Status
                            @if($sortBy === 'status')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $txn)
                        <tr wire:key="txn-{{ $txn->id }}">
                            <td>{{ $txn->date ? $txn->date->format('d M Y') : '—' }}</td>
                            <td>
                                @if($txn->customer)
                                    <a href="{{ route('customers.show', $txn->customer->id) }}" style="color: #1e3b5e; text-decoration: none; font-weight: 700; border-bottom: 1px dashed #cbd5e1; transition: 0.2s;" onmouseover="this.style.color='#2563eb'; this.style.borderColor='#2563eb';" onmouseout="this.style.color='#1e3b5e'; this.style.borderColor='#cbd5e1';">
                                        {{ $txn->customer?->company_en ?? '—' }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $txn->company_name ?? '—' }}</td>
                            <td>{{ $txn->employee_name ?? '—' }}</td>
                            <td>{{ $txn->service?->name ?? '—' }}</td>
                            <td><span class="txn-ref">{{ $txn->reference_number }}</span></td>
                            <td class="amount-positive">{{ number_format($txn->amount, 2) }}</td>
                            <td class="text-center">
                                @if($txn->invoice_status === 'invoiced')
                                    <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-[10px] font-bold uppercase tracking-wider border border-amber-200" title="Invoiced with {{ $txn->invoice?->invoice_number }}">
                                        <i class="fas fa-file-invoice mr-1"></i> Invoiced
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-bold uppercase tracking-wider border border-emerald-200">
                                        <i class="fas fa-check mr-1"></i> Open
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="viewTransaction({{ $txn->id }})" class="action-btn text-blue-500 hover:bg-blue-50 p-2 rounded-full transition-colors" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @canany(['edit-Transactions', 'edit_own-Transactions'])
                                    <button wire:click="editTransaction({{ $txn->id }})" class="action-btn text-amber-500 hover:bg-amber-50 p-2 rounded-full transition-colors" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @endcanany
                                    @canany(['delete-Transactions', 'delete_own-Transactions'])
                                    <button wire:click="confirmDelete({{ $txn->id }})" 
                                            class="action-btn text-red-500 hover:bg-red-50 p-2 rounded-full transition-colors" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endcanany
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="no-results">
                                <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                No transactions match your search
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination & Footer -->
        <div class="mt-6 flex items-center justify-between flex-wrap gap-4">
            <div class="text-sm text-[#546e86]">All transactions · updated in real time</div>
            {{ $transactions->links() }}
        </div>
    </div>

    <!-- NEW TRANSACTION MODAL OVERLAY -->
    <div x-show="isCreating" 
         class="fixed inset-0 z-[1200] bg-black/40 backdrop-blur-[6px] overflow-y-auto w-full h-full flex items-start justify-center p-4 sm:p-6 lg:p-8"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="modal-content-wrapper w-full max-w-7xl animate-in fade-in zoom-in duration-300">
            <div class="new-transaction-container pt-4 pb-12">
            <div class="page-header">
                <h1>
                    @if($mode === 'create') New transaction
                    @elseif($mode === 'edit') Edit transaction
                    @else View transaction
                    @endif
                </h1>
                <div class="header-actions">
                    <button type="button" class="cancel-btn" wire:click="cancelCreate">
                        <i class="fas fa-{{ $mode === 'view' ? 'arrow-left' : 'times' }}"></i> {{ $mode === 'view' ? 'Back' : 'Cancel' }}
                    </button>
                </div>
            </div>

            <!-- form card -->
            <div class="form-card">
                <form wire:submit.prevent="saveTransaction">
                    <!-- Row 1: Date, Customer, Service -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date <span style="color:#b22222;">*</span></label>
                            <input type="date" wire:model="date" required {{ $mode === 'view' ? 'disabled' : '' }}>
                            @error('date') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group relative" x-data="{ showDrop: false }">
                            <label>Customer name <span style="color:#b22222;">*</span></label>
                            <input type="text" wire:model.live.debounce.300ms="searchCustomer" 
                                   placeholder="e.g. Fatima Al Zaabi" 
                                   @focus="showDrop = {{ $mode === 'view' ? 'false' : 'true' }}"
                                   @click.away="showDrop = false" required {{ $mode === 'view' ? 'disabled' : '' }}>
                                   
                            @if($customer_id)
                                    <div class="mt-2 text-sm text-green-600 font-semibold flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i> Selected: {{ $customer_id ? \App\Models\Customer::find($customer_id)?->company_en : '' }}
                                    </div>
                            @endif
                            @error('customer_id') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror

                            <div x-show="showDrop" class="absolute z-20 w-full left-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl max-h-60 overflow-y-auto" style="display: none;">
                                @foreach($customers as $c)
                                    <div class="px-5 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition-colors text-sm"
                                         wire:click="selectCustomer({{ $c->id }}, '{{ addslashes($c->company_en) }}')"
                                         @click="showDrop = false">
                                        <div class="font-bold text-[#1f3a60]">{{ $c->company_en }}</div>
                                        <div class="text-xs text-gray-500 mt-1">{{ $c->owner }} | {{ $c->mobile_number }}</div>
                                    </div>
                                @endforeach
                                @if(count($customers) === 0)
                                    <div class="px-5 py-3 text-gray-400 italic text-sm">No customers found</div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group relative" x-data="{ showDrop: false }">
                            <label>Service <span style="color:#b22222;">*</span></label>
                            <input type="text" wire:model.live.debounce.300ms="searchService" 
                                   placeholder="e.g. Work permit issuance" 
                                   @focus="showDrop = {{ $mode === 'view' ? 'false' : 'true' }}"
                                   @click.away="showDrop = false" required {{ $mode === 'view' ? 'disabled' : '' }}>
                                   
                            @if($service_id)
                                @php $selectedService = collect($services)->firstWhere('id', $service_id) ?? \App\Models\Service::find($service_id); @endphp
                                @if($selectedService)
                                    <div class="mt-2 text-sm text-green-600 font-semibold flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i> Selected: {{ $selectedService->name }}
                                    </div>
                                @endif
                            @endif
                            @error('service_id') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror

                            <div x-show="showDrop" class="absolute z-20 w-full left-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl max-h-60 overflow-y-auto" style="display: none;">
                                @foreach($services as $s)
                                    <div class="px-5 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition-colors text-sm"
                                         wire:click="selectService({{ $s->id }})"
                                         @click="showDrop = false">
                                        <div class="font-bold text-[#1f3a60]">{{ $s->name }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Total Fee: <strong>AED {{ number_format($s->total_fee, 2) }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                                @if(count($services) === 0)
                                    <div class="px-5 py-3 text-gray-400 italic text-sm">No services found</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Company Name, Reference Number, Employee Name -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Company name</label>
                            <input type="text" wire:model="company_name" placeholder="e.g. TechSource LLC" {{ $mode === 'view' ? 'disabled' : '' }}>
                            @error('company_name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Reference number</label>
                            <input type="text" wire:model="reference_number" placeholder="e.g. REF-1001" {{ $mode === 'view' ? 'disabled' : '' }}>
                            @error('reference_number') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Employee name</label>
                            <input type="text" wire:model="employee_name" placeholder="e.g. John Doe" {{ $mode === 'view' ? 'disabled' : '' }}>
                            @error('employee_name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Row 3: Amount, Discount, Service Charge -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Amount (AED) <span style="color:#b22222;">*</span></label>
                            <input type="number" step="0.01" min="0" wire:model="amount" required readonly>
                            @error('amount') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Discount (AED) <span style="font-weight:400; color:#5f7da0;">(default 0)</span></label>
                            <input type="number" step="0.01" min="0" wire:model.live.debounce.500ms="discount" {{ $mode === 'view' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label>Service charge (AED) <span style="font-weight:400; color:#5f7da0;">(default 0)</span></label>
                            <input type="number" step="0.01" min="0" wire:model.live.debounce.500ms="service_charge" {{ $mode === 'view' ? 'disabled' : '' }}>
                        </div>
                    </div>

                    <!-- Row 4: Total (readonly) and Payment Method -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Total (AED)</label>
                            <input type="number" step="0.01" wire:model="total" readonly>
                        </div>
                        <div class="form-group">
                            <label>Payment method <span style="color:#b22222;">*</span></label>
                            <select wire:model="payment_method" required {{ $mode === 'view' ? 'disabled' : '' }}>
                                <option value="">Select method</option>
                                @foreach(\App\Models\PaymentMode::where('is_active', true)->pluck('name') as $pm)
                                    <option value="{{ $pm }}">{{ $pm }}</option>
                                @endforeach
                            </select>
                            @error('payment_method') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <div class="fee-hint" style="margin-top:28px;"><i class="fas fa-calculator"></i> Total = Amount – Discount + Service charge</div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Save button sticky -->
            @if($mode !== 'view')
            <div class="save-transaction-fixed">
                <button type="button" class="save-btn" wire:click="saveTransaction">
                    <div wire:loading wire:target="saveTransaction" class="animate-spin mr-2"><i class="fas fa-circle-notch"></i></div>
                    <i class="fas fa-save" wire:loading.remove wire:target="saveTransaction"></i> 
                    <span style="margin-left: 8px;">Save {{ $mode === 'edit' ? 'Changes' : 'Transaction' }}</span>
                </button>
            </div>
            @endif
        </div>
    </div>


    <style>
        /* Shared Styles */
        .txn-search-row { margin-bottom: 1.5rem; }
        .txn-filter-bar {
            display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; background: #f8fafd;
            padding: 0.9rem 1.8rem; border-radius: 60px; border: 1px solid #dde3ed;
        }
        .filter-label { display: flex; align-items: center; gap: 8px; font-weight: 500; color: #1e2f44; }
        .filter-label i { font-size: 1.1rem; color: #1e6df2; }
        .txn-search-input {
            background: white; border: 1px solid #cbd5e1; border-radius: 40px; padding: 0.6rem 1.5rem;
            font-size: 0.95rem; color: #0f1e32; flex: 1 1 280px; min-width: 280px; outline: none; transition: 0.2s;
        }
        .txn-search-input:focus { border-color: #2f6ed4; }
        .txn-stats { margin-left: auto; font-size: 0.9rem; background: #e6edf9; padding: 0.35rem 1rem; border-radius: 40px; color: #15345e; font-weight: 500; white-space: nowrap; }

        .txn-card {
            background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(16px);
            border-radius: 48px; padding: 28px 32px; border: 1px solid rgba(255,255,255,0.8);
            box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2); margin-bottom: 30px;
        }
        
        .txn-table-wrapper { overflow-x: auto; border-radius: 28px; border: 1px solid #e2e8f0; background: white; box-shadow: 0 6px 14px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; font-size: 0.82rem; min-width: 1050px; white-space: nowrap; }
        th { background: #f1f5f9; color: #15345e; font-weight: 600; padding: 0.8rem 1rem; text-align: left; border-bottom: 2px solid #cdddec; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.02em; }
        td { padding: 0.8rem 1rem; border-bottom: 1px solid #e9eef3; color: #1f2c40; }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f5f9ff; transition: 0.1s; }
        .amount-positive { font-weight: 700; color: #0f5c2f; font-size: 0.85rem; }
        .txn-ref { font-family: monospace; font-weight: 500; color: #1e3b5c; font-size: 0.8rem; }
        .payment-badge { display: inline-flex; align-items: center; gap: 6px; background: #eef5ff; color: #2f6ed4; padding: 3px 10px; border-radius: 40px; font-size: 0.75rem; font-weight: 600; }
        .no-results { text-align: center; padding: 3rem; color: #667c99; font-style: italic; }

        /* Create View Styles Exact Match */
        .new-transaction-container {
            padding: 0;
            position: relative;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .page-header h1 { font-size: 2rem; font-weight: 600; color: #1f3a60; }

        .header-actions { display: flex; gap: 16px; }

        .cancel-btn {
            background: white; border: 1px solid #9bb0c9; color: #1f3a60; padding: 12px 28px;
            border-radius: 40px; font-weight: 600; font-size: 0.95rem; cursor: pointer;
            box-shadow: 0 6px 14px rgba(0,40,80,0.08); transition: 0.2s;
            display: flex; align-items: center; gap: 10px;
        }
        .cancel-btn:hover { background: #f5f7fa; transform: scale(1.02); }

        .form-card {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);
            border-radius: 48px; padding: 32px 36px; border: 1px solid rgba(255,255,255,1);
            box-shadow: 0 30px 60px -15px rgba(0,20,50,0.4); margin-bottom: 30px;
        }

        .form-row { display: flex; flex-wrap: wrap; gap: 24px; margin-bottom: 24px; }
        .form-group { flex: 1 1 calc(33.333% - 16px); min-width: 240px; }
        .form-group label { display: block; font-weight: 500; font-size: 0.9rem; color: #2a4b77; margin-bottom: 6px; }
        .form-group label span { color: #c83a3a; }
        
        .form-group input, .form-group select {
            width: 100%; padding: 12px 18px; border-radius: 30px; border: 1px solid rgba(0,0,0,0.08);
            background: white; font-size: 0.95rem; outline: none; transition: 0.2s;
        }
        .form-group input:focus:not(:disabled), .form-group select:focus:not(:disabled) {
            border-color: #3f7bcb; box-shadow: 0 0 0 3px rgba(60,110,200,0.15);
        }
        
        .form-group input[readonly], .form-group input:disabled, .form-group select:disabled {
            background-color: #f0f4fa; color: #2c4b6f; font-weight: 600; border: 1px solid #d2deed; opacity: 0.9;
        }

        .fee-hint { font-size: 0.8rem; color: #6b85a4; margin-top: 4px; }

        .save-transaction-fixed {
            position: fixed; bottom: 30px; right: 30px; z-index: 100;
        }
        
        .save-btn {
            background: #1f3a60; color: white; border: none; padding: 16px 42px; border-radius: 60px;
            font-weight: 700; font-size: 1.2rem; cursor: pointer; box-shadow: 0 20px 35px -10px #0a2a4a;
            transition: 0.2s; display: flex; align-items: center; gap: 12px; border: 1px solid rgba(255,255,255,0.3);
        }
        .save-btn:hover { background: #2a4b7a; transform: scale(1.02); box-shadow: 0 25px 45px -12px #1e4e8f; }
    </style>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('confirm-delete-txn', (event) => {
                Swal.fire({
                    title: 'Delete Transaction?',
                    text: 'This action cannot be undone!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, delete it',
                    background: '#ffffff',
                    borderRadius: '24px',
                    customClass: {
                        popup: 'rounded-[32px] border-none shadow-2xl',
                        confirmButton: 'rounded-full px-8 py-3',
                        cancelButton: 'rounded-full px-8 py-3'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.deleteTransaction(event.id);
                    }
                });
            });

            Livewire.on('show-invoiced-warning', (event) => {
                const invNum = event.invoiceNumber;
                const invUrl = `/invoices?search=${invNum}`;
                
                Swal.fire({
                    title: 'Deletion Blocked',
                    html: `This Transaction is already linked with an Invoice.<br><br>Please Delete or Edit <strong>Invoice <a href="${invUrl}" style="color: #2563eb; text-decoration: underline; font-weight: bold;">#${invNum}</a></strong> first.`,
                    icon: 'error',
                    confirmButtonText: 'View Invoice',
                    showCancelButton: true,
                    cancelButtonText: 'Close',
                    confirmButtonColor: '#1f3a60',
                    customClass: {
                        popup: 'rounded-[32px] border-none shadow-2xl',
                        confirmButton: 'rounded-full px-8 py-3',
                        cancelButton: 'rounded-full px-8 py-3'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = invUrl;
                    }
                });
            });
        });
    </script>
</div>
