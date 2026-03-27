<div x-data="{ 
    showConfirmDelete: false, 
    deleteId: null
}" @open-delete-modal.window="deleteId = $event.detail.id; showConfirmDelete = true;">
    <!-- Search bar and total customers card -->
    <div class="search-total-row relative">
        <div class="search-wrapper-large">
            <i class="fas fa-search"></i>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, email, mobile, emirates...">
            <div wire:loading wire:target="search" class="ml-4">
                <i class="fas fa-circle-notch fa-spin text-blue-500"></i>
            </div>
        </div>
        <div class="total-card">
            <i class="fas fa-users"></i>
            <div class="total-info">
                <h4 x-text="search ? 'Search Results' : 'Total Customers'">Total Customers</h4>
                <span class="count">{{ $totalCount }}</span>

            </div>
        </div>
    </div>

    <!-- Customer Table -->
    <div class="table-card relative">
        <div wire:loading.flex wire:target="search, sortBy, gotoPage" class="absolute inset-0 bg-white/40 backdrop-blur-[2px] z-10 items-center justify-center rounded-[48px]">
            <div class="flex flex-col items-center gap-3">
                <div class="w-12 h-12 border-4 border-blue-100 border-t-blue-500 rounded-full animate-spin"></div>
                <span class="text-blue-600 font-semibold text-sm">Updating List...</span>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th wire:click="sortBy('company_en')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Customer Name
                        @if($sortField === 'company_en')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('emirates')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Emirates
                        @if($sortField === 'emirates')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('category')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Category
                        @if($sortField === 'category')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('mohre_number')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        MoHRE #
                        @if($sortField === 'mohre_number')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('license_number')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        License #
                        @if($sortField === 'license_number')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('is_pro')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        PRO
                        @if($sortField === 'is_pro')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>
                            <a href="{{ route('customers.show', $customer->id) }}" style="color: #1e3b5e; text-decoration: none; font-weight: 700; border-bottom: 1px dashed #cbd5e1; transition: 0.2s;" onmouseover="this.style.color='#2563eb'; this.style.borderColor='#2563eb';" onmouseout="this.style.color='#1e3b5e'; this.style.borderColor='#cbd5e1';">
                                {{ $customer->company_en }}
                            </a>
                        </td>
                        <td>{{ $customer->emirates }}</td>
                        <td><span class="category-badge">Cat {{ $customer->category }}</span></td>
                        <td>{{ $customer->mohre_number }}</td>
                        <td>{{ $customer->license_number }}</td>
                        <td>
                            @if($customer->is_pro)
                                <span class="pro-tag bg-blue-100 text-[#2f6ed4] px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border border-blue-200 shadow-sm">PRO</span>
                            @else
                                <span class="text-gray-400 text-xs font-medium">—</span>
                            @endif
                        </td>
                        <td>{{ $customer->mobile_number }}</td>

                        <td>{{ $customer->email }}</td>
                        <td class="whitespace-nowrap">
                            <div class="flex gap-2 items-center">
                                <button class="action-btn" wire:click="$dispatch('viewCustomer', { id: {{ $customer->id }} })">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                @canany(['edit-Customers', 'edit_own-Customers'])
                                <button class="action-btn" wire:click="$dispatch('editCustomer', { id: {{ $customer->id }} })">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                @endcanany
                                @canany(['delete-Customers', 'delete_own-Customers'])
                                <button class="action-btn delete-btn" wire:click="requestDelete({{ $customer->id }})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                @endcanany
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="no-results">No customers match your search</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $customers->links() }}
    </div>


    <!-- Premium Custom Confirmation Modal -->
    <div x-show="showConfirmDelete" 
         class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-md"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;"
         @keydown.escape.window="showConfirmDelete = false">
        
        <div class="bg-white rounded-[40px] shadow-2xl p-10 w-full max-w-[440px] text-center transform transition-all border border-white/60"
             x-show="showConfirmDelete"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="scale-90 opacity-0"
             x-transition:enter-end="scale-100 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="scale-100 opacity-100"
             x-transition:leave-end="scale-90 opacity-0"
             @click.away="showConfirmDelete = false">
            
            <div class="w-24 h-24 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner">
                <i class="fas fa-trash-alt"></i>
            </div>
            
            <h3 class="text-3xl font-bold text-[#1f3a60] mb-3">Delete Customer?</h3>
            <p class="text-[#5b7290] mb-10 leading-relaxed text-lg">Are you sure you want to permanently delete this customer? This action cannot be undone.</p>
            
            <div class="flex gap-4">
                <button @click="showConfirmDelete = false" 
                        class="flex-1 py-4 rounded-full border border-gray-100 text-[#1f3a60] font-bold text-lg hover:bg-gray-50 transition-all active:scale-95">
                    Cancel
                </button>
                <button @click="$wire.deleteCustomer(deleteId); showConfirmDelete = false;" 
                        class="flex-1 py-4 rounded-full bg-red-500 text-white font-bold text-lg hover:bg-red-600 shadow-xl shadow-red-200 transition-all active:scale-95">
                    Delete Now
                </button>
            </div>
        </div>
    </div>
</div>

