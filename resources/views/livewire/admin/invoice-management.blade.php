<div>
    <div class="invoices-container">
        <div class="page-header">
            <h1><i class="fas fa-file-invoice-dollar" style="margin-right: 12px; color:#2f6ed4;"></i> Invoice Management</h1>
            <div class="header-actions">
                <button wire:click="openModal" class="new-invoice-btn" id="createNewInvoiceBtn"><i class="fas fa-plus-circle"></i> New Invoice</button>
            </div>
        </div>

        <div class="invoices-card">
            <!-- filter bar: quick status filter + search -->
            <div class="filter-bar">
                <span class="filter-label"><i class="fas fa-filter"></i> Status</span>
                <select wire:model.live="status" id="statusFilter">
                    <option value="all">All statuses</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                
                <div class="ml-4 search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search invoices...">
                </div>

                <div class="stats" id="invoiceCount">{{ $invoices->total() }} {{ Str::plural('invoice', $invoices->total()) }}</div>
            </div>

            @if (session()->has('message'))
                <div class="p-4 mb-4 text-green-700 bg-green-100 border-l-4 border-green-500 rounded-xl" role="alert">
                    <p>{{ session('message') }}</p>
                </div>
            @endif

            <div class="table-wrapper">
                <table id="invoiceTable">
                    <thead>
                        <tr>
                            <th wire:click="sortBy('invoice_date')" style="cursor: pointer;">
                                Date 
                                @if($sortField === 'invoice_date')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @else
                                    <i class="fas fa-sort ml-1 opacity-30"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('invoice_number')" style="cursor: pointer;">
                                Inv# 
                                @if($sortField === 'invoice_number')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @else
                                    <i class="fas fa-sort ml-1 opacity-30"></i>
                                @endif
                            </th>
                            <th>Customer Name</th>
                            <th wire:click="sortBy('total_amount')" style="cursor: pointer;">
                                Total Amount (AED) 
                                @if($sortField === 'total_amount')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @else
                                    <i class="fas fa-sort ml-1 opacity-30"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('status')" style="cursor: pointer;">
                                Status 
                                @if($sortField === 'status')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @else
                                    <i class="fas fa-sort ml-1 opacity-30"></i>
                                @endif
                            </th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse ($invoices as $invoice)
                            <tr wire:key="invoice-{{ $invoice->id }}">
                                <td>{{ $invoice->invoice_date->format('d M, Y') }}</td>
                                <td><strong>{{ $invoice->invoice_number }}</strong></td>
                                <td>
                                    @if($invoice->customer)
                                        <a href="{{ route('customers.show', $invoice->customer->id) }}" style="color: #1e3b5e; text-decoration: none; font-weight: 700; border-bottom: 1px dashed #cbd5e1; transition: 0.2s;" onmouseover="this.style.color='#2563eb'; this.style.borderColor='#2563eb';" onmouseout="this.style.color='#1e3b5e'; this.style.borderColor='#cbd5e1';">
                                            {{ $invoice->customer->company_en }}
                                        </a>
                                    @else
                                        <span class="text-red-500 italic">Unknown Customer</span>
                                    @endif
                                </td>
                                <td class="amount-positive">AED {{ number_format($invoice->total_amount, 2) }}</td>
                                <td>
                                    <span class="status-badge {{ $invoice->status === 'Paid' ? 'status-paid' : ($invoice->status === 'Pending' ? 'status-pending' : 'status-cancelled') }}">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                                <td class="action-btns">
                                    <button wire:click="openViewModal({{ $invoice->id }})" class="action-btn view-btn" title="View Invoice"><i class="fas fa-eye"></i></button>
                                    @if($invoice->status !== 'Cancelled')
                                        <button wire:click="openEditModal({{ $invoice->id }})" class="action-btn edit-btn" title="Edit Invoice"><i class="fas fa-edit"></i></button>
                                    @endif
                                    <button wire:click="confirmDelete({{ $invoice->id }})" class="action-btn delete-btn" title="Cancel Invoice"><i class="fas fa-trash-alt"></i></button>
                                    <a href="{{ route('invoices.download', $invoice->id) }}" class="action-btn download-btn" title="Download PDF"><i class="fas fa-download"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="no-data">📭 No invoices match the criteria</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $invoices->links() }}
            </div>

            <footer>All invoices · manage payments & documents</footer>
        </div>
    </div>

    <!-- Create/Edit Invoice Modal -->
    @if($showModal || $showEditModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto outline-none focus:outline-none">
        <div class="fixed inset-0 bg-black opacity-30"></div>
        <div class="relative w-full max-w-4xl mx-auto my-6">
            <div class="relative flex flex-col w-full bg-white border-0 shadow-2xl rounded-3xl outline-none focus:outline-none" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px);">
                <!-- Modal Header -->
                <div class="flex items-start justify-between p-6 border-b border-solid border-gray-100 rounded-t">
                    <h3 class="text-2xl font-bold text-gray-800">
                        <i class="fas {{ $showEditModal ? 'fa-edit text-blue-600' : 'fa-plus-circle text-blue-600' }} mr-2"></i> {{ $showEditModal ? 'Edit Invoice' : 'Create New Invoice' }}
                    </h3>
                    <button wire:click="closeModal" class="p-1 ml-auto bg-transparent border-0 text-gray-400 hover:text-gray-600 text-3xl leading-none font-semibold outline-none focus:outline-none">
                        ×
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="relative p-8 flex-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Date Picker -->
                        <div class="flex flex-col gap-2">
                            <label class="font-semibold text-gray-700">Invoice Date</label>
                            <input type="date" wire:model="invoiceDate" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 outline-none transition-all">
                            @error('invoiceDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Customer Dropdown (Disabled in Edit) -->
                        <div class="flex flex-col gap-2 relative" x-data="{ showDrop: false }">
                            <label class="font-semibold text-gray-700">Customer</label>
                            @if($showEditModal)
                                <div class="w-full px-4 py-3 rounded-2xl border border-gray-100 bg-gray-50 text-gray-500 font-medium">
                                    {{ $searchCustomer }}
                                </div>
                            @else
                                <div class="relative">
                                    <input type="text" 
                                           wire:model.live.debounce.300ms="searchCustomer" 
                                           placeholder="Type customer name to search..."
                                           @focus="showDrop = true"
                                           @click.away="showDrop = false"
                                           class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 outline-none transition-all pr-10">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    
                                    <!-- Customer Dropdown -->
                                    <div x-show="showDrop" 
                                         class="absolute z-[60] w-full left-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl max-h-60 overflow-y-auto py-2"
                                         style="display: none;"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 translate-y-2"
                                         x-transition:enter-end="opacity-100 translate-y-0">
                                        @forelse($customers as $c)
                                            <div wire:click="selectCustomer({{ $c->id }}, '{{ addslashes($c->company_en) }}')"
                                                 @click="showDrop = false"
                                                 class="px-5 py-3 hover:bg-blue-50 cursor-pointer transition-colors border-b border-gray-50 last:border-0">
                                                <div class="font-bold text-gray-800">{{ $c->company_en }}</div>
                                                <div class="text-xs text-gray-500">{{ $c->owner }} | {{ $c->mobile_number }}</div>
                                            </div>
                                        @empty
                                            <div class="px-5 py-3 text-gray-400 italic text-sm">No customers found</div>
                                        @endforelse
                                    </div>
                                </div>
                                @if($selectedCustomerId)
                                    <div class="mt-1 text-xs text-green-600 font-bold flex items-center gap-1 px-2">
                                        <i class="fas fa-check-circle"></i> Selected: {{ $searchCustomer }}
                                    </div>
                                @endif
                            @endif
                            @error('selectedCustomerId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Transaction List -->
                    @if($selectedCustomerId)
                    <div class="mt-4">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-exchange-alt text-blue-500 mr-2"></i> Transactions
                        </h4>
                        @if(count($availableTransactions) > 0)
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm max-h-64">
                            <table class="w-full text-left bg-white">
                                <thead class="bg-gray-50 text-gray-600 sticky top-0">
                                    <tr>
                                        <th class="p-4 font-semibold">Select</th>
                                        <th class="p-4 font-semibold">Date</th>
                                        <th class="p-4 font-semibold">Ref#</th>
                                        <th class="p-4 font-semibold">Service</th>
                                        <th class="p-4 font-semibold">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($availableTransactions as $tx)
                                    <tr class="border-t border-gray-50 hover:bg-blue-50 transition-colors">
                                        <td class="p-4">
                                            <input type="checkbox" wire:model.live="selectedTransactions" value="{{ $tx->id }}" class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        </td>
                                        <td class="p-4">{{ $tx->date->format('d M, Y') }}</td>
                                        <td class="p-4">{{ $tx->reference_number }}</td>
                                        <td class="p-4">{{ $tx->service->name ?? 'N/A' }}</td>
                                        <td class="p-4 font-semibold text-blue-700">AED {{ number_format($tx->amount, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="p-8 text-center bg-gray-50 rounded-2xl text-gray-500 italic">
                            No unlinked transactions found for this customer.
                        </div>
                        @endif
                        @error('selectedTransactions') <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror
                    </div>
                    @endif
                </div>
                
                <!-- Modal Footer -->
                <div class="flex items-center justify-end p-8 border-t border-solid border-gray-100 rounded-b gap-4">
                    <div class="mr-auto">
                        @php
                            $selectedTotal = \App\Models\Transaction::whereIn('id', $selectedTransactions)->sum('amount');
                        @endphp
                        @if($selectedTotal > 0)
                        <span class="text-lg font-bold text-gray-800">
                            Total: <span class="text-blue-600">AED {{ number_format($selectedTotal, 2) }}</span>
                        </span>
                        @endif
                    </div>
                    <button wire:click="closeModal" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl font-bold hover:bg-gray-200 transition-all outline-none focus:outline-none">
                        Cancel
                    </button>
                    @if($showEditModal)
                        <button wire:click="updateInvoice" class="px-10 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all outline-none focus:outline-none" @if(count($selectedTransactions) == 0) disabled style="opacity:0.5; cursor:not-allowed;" @endif>
                            Update Invoice
                        </button>
                    @else
                        <button wire:click="createInvoice" class="px-10 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all outline-none focus:outline-none" @if(count($selectedTransactions) == 0) disabled style="opacity:0.5; cursor:not-allowed;" @endif>
                            Create Invoice
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Beautiful Delete Confirmation Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto outline-none focus:outline-none">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-md mx-auto">
            <div class="relative flex flex-col w-full bg-white border-0 shadow-2xl rounded-[2.5rem] outline-none focus:outline-none overflow-hidden">
                <!-- Top Warning Bar -->
                <div class="h-2 w-full bg-rose-500"></div>
                
                <div class="p-10 text-center">
                    <!-- Warning Icon Animation -->
                    <div class="w-24 h-24 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-rose-100 shadow-inner">
                        <i class="fas fa-exclamation-triangle text-4xl text-rose-500 animate-pulse"></i>
                    </div>
                    
                    <h3 class="text-2xl font-black text-slate-800 mb-3 tracking-tight">Confirm Cancellation</h3>
                    <p class="text-slate-500 leading-relaxed mb-8 px-4">
                        Are you sure you want to cancel this invoice? This will <span class="font-bold text-slate-700">automatically unlink</span> all transactions and return them to the open pool.
                    </p>
                    
                    <div class="flex flex-col gap-3">
                        <button wire:click="deleteInvoice({{ $deletingInvoiceId }})" class="w-full py-4 bg-rose-500 text-white rounded-2xl font-bold hover:bg-rose-600 shadow-lg shadow-rose-200 transition-all active:scale-95 flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i> Yes, Cancel Invoice
                        </button>
                        <button wire:click="closeModal" class="w-full py-4 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition-all active:scale-95">
                            No, keep it
                        </button>
                    </div>
                </div>
                
                <div class="bg-slate-50 py-4 px-6 text-center">
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Sensitive Action Required</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- View Invoice Modal -->
    @if($showViewModal && $viewingInvoice)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto outline-none focus:outline-none">
        <div class="fixed inset-0 bg-black opacity-40"></div>
        <div class="relative w-full max-w-4xl mx-auto my-6">
            <div class="relative flex flex-col w-full bg-white border-0 shadow-2xl rounded-3xl outline-none focus:outline-none">
                <!-- Modal Header -->
                <div class="flex items-start justify-between p-6 border-b border-solid border-gray-100 rounded-t bg-gray-50">
                    <h3 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-file-invoice text-blue-600 mr-2"></i> Invoice Details: {{ $viewingInvoice->invoice_number }}
                    </h3>
                    <button wire:click="closeModal" class="p-1 ml-auto bg-transparent border-0 text-gray-400 hover:text-gray-600 text-3xl leading-none font-semibold outline-none focus:outline-none">
                        ×
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="relative p-8 flex-auto">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                        <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100">
                            <span class="text-sm text-blue-600 font-bold uppercase tracking-wider">Customer</span>
                            <p class="text-lg font-bold text-gray-800 mt-1">{{ $viewingInvoice->customer->company_en ?? 'Unknown' }}</p>
                        </div>
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">Invoice Date</span>
                            <p class="text-lg font-bold text-gray-800 mt-1">{{ $viewingInvoice->invoice_date->format('d M, Y') }}</p>
                        </div>
                        <div class="bg-amber-50 p-6 rounded-2xl border border-amber-100 text-center">
                            <span class="text-sm text-amber-600 font-bold uppercase tracking-wider">Total Amount</span>
                            <p class="text-2xl font-black text-amber-800 mt-1">AED {{ number_format($viewingInvoice->total_amount, 2) }}</p>
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-list text-blue-500 mr-2"></i> Linked Transactions
                    </h4>
                    <div class="overflow-x-auto rounded-2xl border border-gray-100">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="p-4">Date</th>
                                    <th class="p-4">Ref#</th>
                                    <th class="p-4">Service</th>
                                    <th class="p-4 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($viewingInvoice->transactions as $tx)
                                <tr class="border-t border-gray-50">
                                    <td class="p-4">{{ $tx->date->format('d M, Y') }}</td>
                                    <td class="p-4">{{ $tx->reference_number }}</td>
                                    <td class="p-4">{{ $tx->service->name ?? 'N/A' }}</td>
                                    <td class="p-4 text-right font-semibold">AED {{ number_format($tx->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="flex items-center justify-end p-8 border-t border-solid border-gray-100 rounded-b gap-4">
                    <button wire:click="closeModal" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl font-bold hover:bg-gray-200 transition-all outline-none focus:outline-none">
                        Close
                    </button>
                    <a href="{{ route('invoices.download', $viewingInvoice->id) }}" class="px-10 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all outline-none focus:outline-none flex items-center gap-2">
                        <i class="fas fa-download"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <style>
        /* Re-applying relevant styles from reference HTML to ensure they work within Livewire component */
        .invoices-container {
            padding: 8px 0px 28px;
            position: relative;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .page-header h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #1f3a60;
        }

        .header-actions {
            display: flex;
            gap: 16px;
        }

        .new-invoice-btn {
            background: white;
            border: 1px solid #2f6ed4;
            color: #2f6ed4;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(0,40,80,0.08);
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .new-invoice-btn:hover {
            background: #eef5ff;
            transform: scale(1.02);
        }

        .invoices-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            border-radius: 48px;
            padding: 28px 32px;
            border: 1px solid rgba(255,255,255,0.8);
            box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2);
            margin-bottom: 30px;
        }

        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            background: #f8fafd;
            padding: 0.9rem 1.8rem;
            border-radius: 60px;
            border: 1px solid #dde3ed;
        }
        .filter-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: #1e2f44;
        }
        .filter-label i {
            font-size: 1.2rem;
            color: #1e6df2;
        }
        .filter-bar select {
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 40px;
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
            color: #0f1e32;
            min-width: 180px;
        }
        .stats {
            margin-left: auto;
            font-size: 0.9rem;
            background: #e6edf9;
            padding: 0.35rem 1rem;
            border-radius: 40px;
            color: #15345e;
            font-weight: 500;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 28px;
            border: 1px solid #e2e8f0;
            background: white;
            box-shadow: 0 6px 14px rgba(0,0,0,0.02);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            min-width: 1000px;
        }
        th {
            background: #f1f5f9;
            color: #15345e;
            font-weight: 600;
            padding: 1rem 1rem;
            text-align: left;
            border-bottom: 2px solid #cdddec;
        }
        td {
            padding: 1rem 1rem;
            border-bottom: 1px solid #e9eef3;
            color: #1f2c40;
            vertical-align: middle;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tbody tr:hover {
            background: #f5f9ff;
            transition: 0.1s;
        }

        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.9rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            min-width: 85px;
        }
        .status-paid { background: #e0f2e9; color: #146c43; }
        .status-pending { background: #fff3e0; color: #b45f06; }
        .status-cancelled { background: #ffe6e6; color: #b91c1c; }

        .action-btns {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .action-btn {
            background: transparent;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 6px;
            border-radius: 40px;
            transition: 0.2s;
            width: 32px;
            color: #4a627a;
        }
        .action-btn.view-btn:hover { background: #e3f0ff; color: #1e6df2; }
        .action-btn.edit-btn:hover { background: #eef2fa; color: #2c6e9e; }
        .action-btn.delete-btn:hover { background: #ffe6ec; color: #dc3545; }
        .action-btn.download-btn:hover { background: #e6f7ec; color: #198754; }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #667c99;
            font-style: italic;
        }
        footer {
            margin-top: 1rem;
            display: flex;
            justify-content: flex-end;
            color: #546e86;
            font-size: 0.8rem;
        }
        
        .search-wrapper {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 40px;
            padding: 6px 16px;
            border: 1px solid #cbd5e1;
            width: 250px;
        }
        .search-wrapper i { color: #6a7f9f; margin-right: 10px; }
        .search-wrapper input {
            border: none; background: transparent; outline: none; width: 100%;
            color: #1e3b5c;
            font-size: 0.9rem;
        }
    </style>
</div>
