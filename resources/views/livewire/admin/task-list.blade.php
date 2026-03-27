<div class="tasks-content" x-data="{ 
    showConfirmDelete: false, 
    deleteId: null,
    confirmDelete(id) {
        this.deleteId = id;
        this.showConfirmDelete = true;
    }
}">
    <!-- Header with create button + pending card -->
    <div class="tasks-header">
        <button class="create-btn" wire:click="$dispatch('openManageTaskModal')">
            <i class="fas fa-plus-circle"></i> Create New Task
        </button>
        <div class="pending-card">
            <i class="fas fa-clock"></i>
            <div class="pending-info">
                <h4>Pending Tasks</h4>
                <span class="count">{{ $pendingCount }}</span>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-row mb-6 relative">
        <div class="search-wrapper-large">
            <i class="fas fa-search"></i>
            <input type="text" wire:model.live="search" placeholder="Search tasks by customer, service, or status...">
            <div wire:loading wire:target="search" class="ml-4">
                <i class="fas fa-circle-notch fa-spin text-blue-500"></i>
            </div>
        </div>
    </div>

    <!-- Task list table -->
    <div class="task-table-wrapper relative">
        <div wire:loading.flex wire:target="search, sortBy, gotoPage" class="absolute inset-0 bg-white/40 backdrop-blur-[2px] z-10 items-center justify-center rounded-[36px]">
            <div class="flex flex-col items-center gap-3">
                <div class="w-12 h-12 border-4 border-blue-100 border-t-blue-500 rounded-full animate-spin"></div>
                <span class="text-blue-600 font-semibold text-sm">Updating List...</span>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th wire:click="sortBy('customer_name')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Customer
                        @if($sortField === 'customer_name')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('service')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Service
                        @if($sortField === 'service')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('task_date')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Date
                        @if($sortField === 'task_date')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('due_date')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
                        Due Date
                        @if($sortField === 'due_date')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                        @else
                            <i class="fas fa-sort ml-1 opacity-30"></i>
                        @endif
                    </th>
                    <th>Pending Days</th>
                    <th wire:click="sortBy('status')" class="cursor-pointer hover:text-[#2f6ed4] transition-colors">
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

            <tbody>
                @forelse($tasks as $task)
                    <tr>
                        <td>{{ $task->customer_name }}</td>
                        <td>{{ $task->service }}</td>
                        <td>{{ $task->task_date->format('Y-m-d') }}</td>
                        <td>{{ $task->due_date->format('Y-m-d') }}</td>
                        <td>
                            @php $pendingDays = $task->pending_days; @endphp
                            @if($pendingDays > 0)
                                <span class="text-red-500 font-bold">{{ $pendingDays }} Days</span>
                            @else
                                <span class="text-gray-400">0</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusClass = 'status-badge';
                                $status = strtolower(str_replace(' ', '-', $task->status));
                                if ($status === 'processing') $statusClass .= ' processing';
                                else if ($status === 'pending') $statusClass .= ' pending';
                                else if ($status === 'cancelled') $statusClass .= ' cancelled';
                                else if ($status === 'completed') $statusClass .= ' completed';
                                else if ($status === 'not-started') $statusClass .= ' not-started';
                            @endphp
                            <span class="{{ $statusClass }}">{{ $task->status }}</span>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="flex gap-2 items-center">
                                <button class="action-btn" wire:click="$dispatch('viewTask', { id: {{ $task->id }} })">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn" wire:click="$dispatch('editTask', { id: {{ $task->id }} })">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="action-btn delete-btn" @click="confirmDelete({{ $task->id }})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                        

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="no-results text-center py-10 text-gray-400 italic">No tasks found matching your search.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $tasks->links() }}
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
            
            <h3 class="text-3xl font-bold text-[#1f3a60] mb-3">Delete Task?</h3>
            <p class="text-[#5b7290] mb-10 leading-relaxed text-lg">Are you sure you want to permanently delete this task? This action cannot be undone.</p>
            
            <div class="flex gap-4">
                <button @click="showConfirmDelete = false" 
                        class="flex-1 py-4 rounded-full border border-gray-100 text-[#1f3a60] font-bold text-lg hover:bg-gray-50 transition-all active:scale-95">
                    Cancel
                </button>
                <button @click="$wire.deleteTask(deleteId); showConfirmDelete = false;" 
                        class="flex-1 py-4 rounded-full bg-red-500 text-white font-bold text-lg hover:bg-red-600 shadow-xl shadow-red-200 transition-all active:scale-95">
                    Delete Now
                </button>
            </div>
        </div>
    </div>

    <style>
        .search-wrapper-large { 
            background: rgba(255,255,255,0.8); 
            backdrop-filter: blur(8px); border-radius: 60px; padding: 12px 24px; 
            display: flex; align-items: center; border: 1px solid rgba(0,0,0,0.06); 
            box-shadow: 0 8px 18px -12px rgba(0,0,0,0.1); margin-bottom: 24px;
        }
        .search-wrapper-large i { color: #6a7f9f; font-size: 1.2rem; margin-right: 14px; }
        .search-wrapper-large input { border: none; background: transparent; outline: none; width: 100%; font-size: 1rem; color: #1e3b5c; }
        
        .delete-btn:hover { border-color: #e53e3e !important; color: #e53e3e !important; }
    </style>
</div>

