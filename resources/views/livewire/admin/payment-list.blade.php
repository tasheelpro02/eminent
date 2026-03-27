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
                placeholder="Customer, reference or method..."
                class="txn-search-input"
            >
            <div wire:loading wire:target="search" class="ml-2">
                <i class="fas fa-circle-notch fa-spin text-blue-500"></i>
            </div>
            <div class="txn-stats">
                Total Received: AED {{ number_format($totalReceived, 2) }}
            </div>
        </div>
        <button wire:click="createPayment" class="bg-[#1f3a60] hover:bg-[#2a4b7a] text-white px-8 py-3.5 rounded-full font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all flex items-center gap-3 shrink-0 border border-white/20">
            <i class="fas fa-plus text-xl"></i> 
            <span>New Payment</span>
        </button>
    </div>

    <!-- Payments Card -->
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
                        <th wire:click="sortBy('payment_date')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Date
                            @if($sortBy === 'payment_date')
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
                        <th>Linked Invoices</th>
                        <th>Inv. Total (AED)</th>
                        <th>Inv. Balance (AED)</th>
                        <th wire:click="sortBy('amount')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Amount (AED)
                            @if($sortBy === 'amount')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('payment_method')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                            Method
                            @if($sortBy === 'payment_method')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('status')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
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
                    @forelse($payments as $pay)
                        <tr wire:key="pay-{{ $pay->id }}">
                            <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '—' }}</td>
                            <td>
                                @if($pay->customer)
                                    <a href="{{ route('customers.show', $pay->customer->id) }}" style="color: #1e3b5e; text-decoration: none; font-weight: 700; border-bottom: 1px dashed #cbd5e1; transition: 0.2s;" onmouseover="this.style.color='#2563eb'; this.style.borderColor='#2563eb';" onmouseout="this.style.color='#1e3b5e'; this.style.borderColor='#cbd5e1';">
                                        {{ $pay->customer?->company_en ?? '—' }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @forelse($pay->invoices as $inv)
                                        <a href="{{ route('invoices', ['search' => $inv->invoice_number]) }}" 
                                           class="px-2 py-0.5 bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-800 hover:underline rounded text-[10px] font-bold border border-blue-100 transition-all shadow-sm">
                                            #{{ $inv->invoice_number }}
                                        </a>
                                    @empty
                                        <span class="text-gray-400 italic text-[10px]">No link</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="font-semibold text-slate-700">
                                {{ number_format($pay->invoices->sum('total_amount'), 2) }}
                            </td>
                            <td class="font-bold text-rose-500">
                                {{ number_format($pay->invoices->sum('remaining_balance'), 2) }}
                            </td>
                            <td class="amount-positive text-emerald-600 font-bold">{{ number_format($pay->amount, 2) }}</td>
                            <td><span class="payment-badge">{{ $pay->payment_method }}</span></td>
                            <td class="text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $pay->status === 'Received' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : ($pay->status === 'Pending' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-rose-100 text-rose-700 border-rose-200') }}">
                                    {{ $pay->status }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('payments.download', $pay->id) }}" class="action-btn text-emerald-500 hover:bg-emerald-50 p-2 rounded-full transition-colors" title="Download Voucher">
                                        <i class="fas fa-file-download"></i>
                                    </a>
                                    <button wire:click="viewPayment({{ $pay->id }})" class="action-btn text-blue-500 hover:bg-blue-50 p-2 rounded-full transition-colors" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button wire:click="editPayment({{ $pay->id }})" class="action-btn text-amber-500 hover:bg-amber-50 p-2 rounded-full transition-colors" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="Swal.fire({
                                                title: 'Delete Payment?',
                                                text: 'Invoices linked to this payment may revert to Pending/Partial status!',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#ef4444',
                                                cancelButtonColor: '#64748b',
                                                confirmButtonText: 'Yes, delete it'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    @this.deletePayment({{ $pay->id }})
                                                }
                                            })" 
                                            class="action-btn text-red-500 hover:bg-red-50 p-2 rounded-full transition-colors" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="no-results">
                                <i class="fas fa-money-check-alt text-2xl mb-2 block"></i>
                                No payments match your search
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination & Footer -->
        <div class="mt-6 flex items-center justify-between flex-wrap gap-4">
            <div class="text-sm text-[#546e86]">All payments · accurate accounting and records</div>
            {{ $payments->links() }}
        </div>
    </div>

    <!-- NEW PAYMENT MODAL OVERLAY -->
    <div x-show="isCreating" 
         class="fixed inset-0 z-[1200] bg-black/40 backdrop-blur-[6px] overflow-y-auto w-full h-full flex items-start justify-center p-4 sm:p-6 lg:p-8"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="modal-content-wrapper w-full max-w-5xl animate-in fade-in zoom-in duration-300">
            <div class="new-transaction-container pt-4 pb-12">
            <div class="page-header">
                <h1>
                    @if($mode === 'create') Record Payment
                    @elseif($mode === 'edit') Edit Payment
                    @else View Payment
                    @endif
                </h1>
                <div class="header-actions">
                    <button type="button" class="cancel-btn" wire:click="cancelCreate">
                        <i class="fas fa-{{ $mode === 'view' ? 'arrow-left' : 'times' }}"></i> {{ $mode === 'view' ? 'Back' : 'Cancel' }}
                    </button>
                </div>
            </div>

            <!-- form card -->
            <div class="form-card overflow-hidden">
                <form wire:submit.prevent="savePayment">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label>Payment Date <span style="color:#b22222;">*</span></label>
                            <input type="date" wire:model="payment_date" required {{ $mode === 'view' ? 'disabled' : '' }}>
                            @error('payment_date') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group flex-1 relative" x-data="{ showDrop: false }">
                            <label>Customer <span style="color:#b22222;">*</span></label>
                            <input type="text" wire:model.live.debounce.300ms="searchCustomer" 
                                   placeholder="Type to search customer..." 
                                   @focus="showDrop = {{ $mode === 'view' ? 'false' : 'true' }}"
                                   @click.away="showDrop = false" required {{ $mode === 'view' ? 'disabled' : '' }}>
                                   
                            <div x-show="showDrop" class="absolute z-[1300] w-full left-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl max-h-60 overflow-y-auto" style="display: none;">
                                @foreach($customers as $c)
                                    <div class="px-5 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition-colors text-sm"
                                         wire:click="selectCustomer({{ $c->id }}, '{{ addslashes($c->company_en) }}')"
                                         @click="showDrop = false">
                                        <div class="font-bold text-[#1f3a60]">{{ $c->company_en }}</div>
                                        <div class="text-xs text-gray-500 mt-1">{{ $c->owner }} | {{ $c->mobile_number }}</div>
                                    </div>
                                @endforeach
                            </div>
                            @if($customer_id)
                                <div class="mt-2 text-xs text-emerald-600 font-bold flex items-center gap-1">
                                    <i class="fas fa-check-circle text-base"></i> 
                                    <span>Selected: {{ $searchCustomer }}</span>
                                </div>
                            @endif
                            @error('customer_id') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-row items-start">
                        <!-- Invoice Selection Section -->
                        <div class="form-group flex-[2]">
                            <label class="mb-3 block font-bold text-slate-700">Link to Invoices</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-64 overflow-y-auto p-4 bg-slate-50 rounded-3xl border border-slate-100">
                                @forelse($invoices as $inv)
                                    <label class="flex items-center gap-3 p-3 bg-white rounded-2xl border border-slate-100 hover:border-blue-400 transition-all cursor-pointer group">
                                        <input type="checkbox" wire:model.live="selectedInvoices" value="{{ $inv->id }}" 
                                               class="w-5 h-5 rounded-lg text-blue-600 border-slate-300 focus:ring-blue-500 transition-all"
                                               {{ $mode === 'view' ? 'disabled' : '' }}>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="font-bold text-slate-800 text-sm">#{{ $inv->invoice_number }}</span>
                                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold uppercase">{{ $inv->status }}</span>
                                            </div>
                                            <div class="text-xs text-slate-500 flex justify-between gap-4 mt-1">
                                                <span>{{ $inv->invoice_date->format('d M Y') }}</span>
                                                <div class="text-right">
                                                    <div class="font-semibold text-slate-700">Total: AED {{ number_format($inv->total_amount, 2) }}</div>
                                                    <div class="text-[10px] text-rose-500 font-bold">Balance: AED {{ number_format($inv->remaining_balance, 2) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <div class="col-span-full py-8 text-center text-slate-400 italic text-sm">
                                        {{ $customer_id ? 'No outstanding invoices for this customer' : 'Please select a customer first' }}
                                    </div>
                                @endforelse
                            </div>
                            @if(!empty($selectedInvoices))
                                <div class="mt-3 text-xs text-blue-600 font-bold px-2">
                                    <i class="fas fa-info-circle"></i> {{ count($selectedInvoices) }} invoice(s) selected. Amount auto-calculated.
                                </div>
                            @endif
                        </div>

                        <!-- Payment Details Column -->
                        <div class="flex-1 flex flex-col gap-6">
                            <div class="form-group">
                                <label>Amount (AED) <span style="color:#b22222;">*</span></label>
                                <input type="number" step="0.01" min="0.01" wire:model="amount" required 
                                       class="text-xl font-bold bg-emerald-50! border-emerald-200! text-emerald-800!"
                                       {{ $mode === 'view' ? 'disabled' : '' }}>
                                @error('amount') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Payment Method <span style="color:#b22222;">*</span></label>
                                <select wire:model="payment_method" required {{ $mode === 'view' ? 'disabled' : '' }}>
                                    @foreach(\App\Models\PaymentMode::where('is_active', true)->pluck('name') as $pm)
                                        <option value="{{ $pm }}">{{ $pm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Status <span style="color:#b22222;">*</span></label>
                                <select wire:model="status" required {{ $mode === 'view' ? 'disabled' : '' }}>
                                    <option value="Received">Received</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Void">Void</option>
                                </select>
                            </div>

                            <!-- Attachment Section -->
                            <div class="form-group mt-2">
                                <label>Receipt / Attachment (JPG only)</label>
                                @if($mode !== 'view')
                                    <div class="flex items-center gap-4">
                                        <div class="relative group">
                                            <input type="file" wire:model="attachment" accept="image/jpeg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="attachment-input">
                                            <div class="w-24 h-24 rounded-2xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center gap-1 group-hover:border-blue-400 group-hover:bg-blue-50 transition-all overflow-hidden bg-slate-50">
                                                @if($attachment_base64)
                                                    <img src="{{ $attachment_base64 }}" class="w-full h-full object-cover">
                                                @else
                                                    <i class="fas fa-camera text-slate-400"></i>
                                                    <span class="text-[10px] text-slate-500 font-bold uppercase">Upload</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($attachment_base64)
                                            <button type="button" wire:click="$set('attachment_base64', null)" class="text-xs text-rose-500 font-bold hover:underline">Remove</button>
                                        @endif
                                    </div>
                                    @error('attachment') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                                @else
                                    @if($attachment_base64)
                                        <div class="mt-2" x-data="{ showLightbox: false }">
                                            <div @click="showLightbox = true" class="block w-full rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-all cursor-zoom-in group relative">
                                                <img src="{{ $attachment_base64 }}" class="w-full h-auto max-h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 flex items-center justify-center transition-all">
                                                    <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 scale-50 group-hover:scale-100 transition-all text-2xl"></i>
                                                </div>
                                                <div class="bg-slate-50 p-2 text-center text-xs font-bold text-slate-600 border-t border-slate-100">Click to enlarge</div>
                                            </div>

                                            <!-- Lightbox Overlay -->
                                            <div x-show="showLightbox" 
                                                 @click.away="showLightbox = false"
                                                 x-transition:enter="transition ease-out duration-300"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 class="fixed inset-0 z-[2000] bg-black/90 backdrop-blur-xl flex items-center justify-center p-4"
                                                 style="display: none;">
                                                <button @click="showLightbox = false" class="absolute top-8 right-8 text-white/50 hover:text-white transition-colors text-3xl">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <img src="{{ $attachment_base64 }}" class="max-w-full max-h-full rounded-lg shadow-2xl overflow-hidden border border-white/10 animate-in zoom-in-95 duration-300">
                                            </div>
                                        </div>
                                    @else
                                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center text-xs text-slate-400 italic">No attachment</div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-row border-t border-slate-100 pt-6 mt-6">
                        <div class="form-group flex-1">
                            <label>Notes / Remarks</label>
                            <input type="text" wire:model="note" placeholder="Optional details..." {{ $mode === 'view' ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group flex-1">
                            <label>Reference #</label>
                            <input type="text" wire:model="reference_number" placeholder="Transaction ref, Cheque #, etc." {{ $mode === 'view' ? 'disabled' : '' }}>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Save button sticky -->
            @if($mode !== 'view')
            <div class="save-transaction-fixed">
                <button type="button" class="save-btn" wire:click="savePayment">
                    <div wire:loading wire:target="savePayment" class="animate-spin mr-2"><i class="fas fa-circle-notch"></i></div>
                    <i class="fas fa-save" wire:loading.remove wire:target="savePayment"></i> 
                    <span>Save Payment & Update Invoices</span>
                </button>
            </div>
            @endif
        </div>
    </div>

    <style>
        .txn-search-row { margin-bottom: 1.5rem; }
        .txn-filter-bar { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; background: #f8fafd; padding: 0.9rem 1.8rem; border-radius: 60px; border: 1px solid #dde3ed; }
        .filter-label { display: flex; align-items: center; gap: 8px; font-weight: 500; color: #1e2f44; }
        .txn-search-input { background: white; border: 1px solid #cbd5e1; border-radius: 40px; padding: 0.6rem 1.5rem; font-size: 0.95rem; color: #0f1e32; flex: 1 1 280px; outline: none; transition: 0.2s; }
        .txn-stats { margin-left: auto; font-size: 0.9rem; background: #e6edf9; padding: 0.35rem 1rem; border-radius: 40px; color: #15345e; font-weight: 500; }
        .txn-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(16px); border-radius: 48px; padding: 28px 32px; border: 1px solid rgba(255,255,255,0.8); box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2); }
        .txn-table-wrapper { overflow-x: auto; border-radius: 28px; border: 1px solid #e2e8f0; background: white; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th { background: #f1f5f9; color: #15345e; font-weight: 600; padding: 1rem; text-align: left; }
        td { padding: 1rem; border-bottom: 1px solid #e9eef3; }
        .payment-badge { background: #eef5ff; color: #2f6ed4; padding: 3px 10px; border-radius: 40px; font-size: 0.75rem; font-weight: 600; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .page-header h1 { font-size: 2rem; font-weight: 600; color: #1f3a60; }
        .cancel-btn { background: white; border: 1px solid #9bb0c9; color: #1f3a60; padding: 12px 28px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 10px; }
        .form-card { background: white; border-radius: 48px; padding: 40px; box-shadow: 0 30px 60px -15px rgba(0,20,50,0.4); border: 1px solid rgba(255,255,255,1); }
        .form-row { display: flex; gap: 32px; margin-bottom: 32px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.95rem; color: #1e3a5a; margin-bottom: 8px; }
        .form-group input, .form-group select { width: 100%; padding: 14px 20px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; transition: 0.2s; font-size: 1rem; }
        .form-group input:focus, .form-group select:focus { border-color: #2f6ed4; box-shadow: 0 0 0 4px rgba(47, 110, 212, 0.1); }
        .save-transaction-fixed { position: fixed; bottom: 30px; right: 30px; z-index: 100; }
        .save-btn { background: #1f3a60; color: white; border: none; padding: 18px 48px; border-radius: 60px; font-weight: 700; font-size: 1.2rem; cursor: pointer; box-shadow: 0 20px 35px -10px #0a2a4a; transition: 0.2s; display: flex; align-items: center; gap: 12px; }
        .save-btn:hover { background: #2a4b7a; transform: translateY(-2px); box-shadow: 0 25px 45px -12px #0a2a4a; }
        .action-btn:hover { background: #f0f4f8; }
        
        /* Custom scrollbar for invoice list */
        .grid::-webkit-scrollbar { width: 6px; }
        .grid::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .grid::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .grid::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</div>
