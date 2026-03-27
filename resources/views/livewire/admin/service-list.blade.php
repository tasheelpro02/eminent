<div class="services-content">
    <!-- Header -->
    <div class="page-header">
        <h1>Services</h1>
        <div class="header-actions">
            <button class="new-service-btn" wire:click="$dispatchTo('admin.manage-service', 'openModal')">
                <i class="fas fa-plus-circle"></i> New Service
            </button>
        </div>
    </div>

    <!-- Services card -->
    <div class="services-card">
        <!-- Filter bar -->
        <div class="filter-bar relative flex items-center gap-4 bg-[#f8fafd] p-4 rounded-[60px] border border-[#dde3ed] mb-8">
            <div class="flex-1 flex items-center gap-4">
                <div class="search-wrapper-compact flex items-center bg-white border border-gray-200 rounded-full px-4 py-2 w-full max-w-sm">
                    <i class="fas fa-search text-gray-400 mr-2"></i>
                    <input type="text" wire:model.live="search" placeholder="Search service name or code..." class="outline-none text-sm w-full">
                </div>

                <div class="filter-label flex items-center gap-2 font-medium text-[#1e2f44]">
                    <i class="fas fa-filter text-[#1e6df2]"></i>
                    <select wire:model.live="category" class="bg-white border border-[#cbd5e1] rounded-full px-6 py-2 text-sm outline-none focus:border-[#1e6df2] cursor-pointer">
                        <option value="ALL">All categories</option>
                        <option value="MoHRE">MoHRE</option>
                        <option value="Immigration">Immigration</option>
                        <option value="Economic Department">Economic Department</option>
                        <option value="Municipality">Municipality</option>
                        <option value="ICP-Federal Authority">ICP-Federal Authority</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
            </div>

            <div class="stats bg-[#e6edf9] px-4 py-1.5 rounded-full text-[#15345e] font-semibold text-sm">
                {{ $filteredCount }} {{ \Illuminate\Support\Str::plural('service', $filteredCount) }}
            </div>
            
            <!-- Loading Indicator -->
            <div wire:loading wire:target="search, category, sortBy, deleteService" class="absolute -top-1 right-10">
                <i class="fas fa-circle-notch fa-spin text-blue-500 text-xl"></i>
            </div>
        </div>

        <!-- Table -->
        <div class="table-wrapper relative">
            <div wire:loading.flex wire:target="search, category, sortBy, gotoPage, deleteService" class="absolute inset-0 bg-white/40 backdrop-blur-[2px] z-10 items-center justify-center rounded-2xl">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-10 h-10 border-4 border-blue-100 border-t-blue-500 rounded-full animate-spin"></div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th wire:click="sortBy('code')" class="cursor-pointer">
                            Service code
                            @if($sortBy === 'code')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('category')" class="cursor-pointer">
                            Category
                            @if($sortBy === 'category')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th wire:click="sortBy('name')" class="cursor-pointer">
                            Service name
                            @if($sortBy === 'name')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                            @else
                                <i class="fas fa-sort ml-1 opacity-30"></i>
                            @endif
                        </th>
                        <th class="text-right">Gov Fee <span class="text-[0.7rem] text-gray-400">(AED)</span></th>
                        <th class="text-right">Trans Fee <span class="text-[0.7rem] text-gray-400">(AED)</span></th>
                        <th class="text-right">Service Fee <span class="text-[0.7rem] text-gray-400">(AED)</span></th>
                        <th class="text-right">Other <span class="text-[0.7rem] text-gray-400">(AED)</span></th>
                        <th class="text-right">Total <span class="text-[0.7rem] text-gray-400">(AED)</span></th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td><span class="font-mono font-medium">{{ $service->code }}</span></td>
                            <td>
                                @php
                                    $categoryClass = 'category-' . str_replace([' ', '-'], '', $service->category);
                                @endphp
                                <span class="category-badge {{ $categoryClass }}">{{ $service->category }}</span>
                            </td>
                            <td>{{ $service->name }}</td>
                            <td class="text-right">{{ number_format($service->gov_fee, 2) }}</td>
                            <td class="text-right">{{ number_format($service->trans_fee, 2) }}</td>
                            <td class="text-right">{{ number_format($service->service_fee, 2) }}</td>
                            <td class="text-right">{{ number_format($service->other_charges, 2) }}</td>
                            <td class="text-right font-bold text-[#0a2540] bg-blue-50/30">{{ number_format($service->total_fee, 2) }}</td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="$dispatchTo('admin.manage-service', 'editService', { service: {{ $service->id }} })" class="p-2 text-blue-600 hover:bg-blue-50 rounded-full transition-colors" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="confirmDeleteService({{ $service->id }})" class="p-2 text-red-600 hover:bg-red-50 rounded-full transition-colors" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-20 text-gray-400 italic">
                                <i class="fas fa-search mb-4 text-4xl block opacity-20"></i>
                                No services found matching your criteria
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $services->links() }}
        </div>
        
        <footer class="mt-6 text-right text-xs text-gray-400 italic">
            All fees in UAE Dirham · totals include all components
        </footer>
    </div>

    <!-- Custom Modals & Scripts -->
    <div x-data="{}" 
         @service-deleted.window="Swal.fire({ icon: 'success', title: 'Deleted!', text: 'Service has been removed.', timer: 1500, showConfirmButton: false, customClass: { popup: 'premium-swal-popup' } })"
         @service-saved.window="Swal.fire({ icon: 'success', title: 'Saved!', text: 'Service details updated.', timer: 1500, showConfirmButton: false, customClass: { popup: 'premium-swal-popup' } })"
         class="contents">
    </div>

    <script>
        function confirmDeleteService(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This service will be permanently removed!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1f3a60',
                cancelButtonColor: '#9bb0c9',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                borderRadius: '36px',
                customClass: {
                    popup: 'premium-swal-popup',
                    confirmButton: 'premium-swal-confirm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('deleteService', id);
                }
            })
        }
    </script>

    <style>
        .category-badge {
            display: inline-block;
            padding: 0.25rem 0.8rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            background: #e5ecf5;
            color: #1f3a68;
        }
        .category-MoHRE { background: #e1eaf8; color: #024d8c; }
        .category-Immigration { background: #e0f2f1; color: #006b6b; }
        .category-EconomicDepartment { background: #e9e0f0; color: #4a2c6d; }
        .category-Municipality { background: #fff0db; color: #9e5f00; }
        .category-ICPFederalAuthority { background: #d9f0ec; color: #005f5f; }
        .category-Others { background: #eaeef3; color: #3f4b5e; }

        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; color: #15345e; font-weight: 600; padding: 1rem; text-align: left; border-bottom: 2px solid #cdddec; font-size: 0.85rem; }
        td { padding: 1rem; border-bottom: 1px solid #e9eef3; color: #1f2c40; font-size: 0.95rem; }
        tbody tr:hover { background: #f5f9ff; }

        /* Premium Alert Styles */
        .premium-swal-popup {
            border-radius: 36px !important;
            padding: 2.5rem !important;
            font-family: 'Inter', sans-serif !important;
        }
        .premium-swal-confirm {
            border-radius: 60px !important;
            padding: 12px 35px !important;
            font-weight: 600 !important;
        }
    </style>
</div>
