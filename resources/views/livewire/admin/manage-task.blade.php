<div x-data="{ 
    show: @entangle('showModal'), 
    mode: @entangle('mode')
}" 
     @open-manage-task-modal.window="show = true">

    <!-- Modal Backdrop -->
    <div x-show="show" 
         class="fixed inset-0 z-[1200] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">

        <!-- Modal Card -->
        <div class="modal-card bg-white rounded-[48px] shadow-2xl border border-white/60 transform transition-all w-full max-w-[520px] p-10 relative"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="scale-95 opacity-0"
             x-transition:enter-end="scale-100 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="scale-100 opacity-100"
             x-transition:leave-end="scale-95 opacity-0">

            <!-- Close Icon -->
            <button @click="show = false" class="absolute top-8 right-8 text-gray-400 hover:text-red-500 transition-all hover:rotate-90">
                <i class="fas fa-times text-2xl"></i>
            </button>

            <h2 class="text-4xl font-bold text-[#1f3a60] mb-2">
                <span x-show="mode === 'create'">New Task</span>
                <span x-show="mode === 'edit'">Edit Task</span>
                <span x-show="mode === 'view'">Task Details</span>
            </h2>
            <div class="modal-sub text-[#5b7290] pb-4 border-b border-dashed border-gray-200 mb-8">
                <span x-show="mode !== 'view'">fill in all details</span>
                <span x-show="mode === 'view'">review task information</span>
            </div>

            <div class="space-y-6">
                <div class="input-field">
                    <label class="block font-semibold text-[#2a4b77] mb-2">Customer Name</label>
                    <input type="text" wire:model="customer_name" placeholder="e.g. Abdul Rahman" class="w-full px-6 py-4 rounded-full border border-gray-100 bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all" :disabled="mode === 'view'">
                </div>

                <div class="input-field">
                    <label class="block font-semibold text-[#2a4b77] mb-2">Service</label>
                    <input type="text" wire:model="service" placeholder="e.g. Visa attestation" class="w-full px-6 py-4 rounded-full border border-gray-100 bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all" :disabled="mode === 'view'">
                </div>

                <div class="flex gap-4">
                    <div class="input-field flex-1">
                        <label class="block font-semibold text-[#2a4b77] mb-2">Date</label>
                        <input type="date" wire:model="task_date" class="w-full px-6 py-4 rounded-full border border-gray-100 bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all" :disabled="mode === 'view'">
                    </div>
                    <div class="input-field flex-1">
                        <label class="block font-semibold text-[#2a4b77] mb-2">Due Date</label>
                        <input type="date" wire:model="due_date" class="w-full px-6 py-4 rounded-full border border-gray-100 bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all" :disabled="mode === 'view'">
                    </div>
                </div>

                <div class="input-field">
                    <label class="block font-semibold text-[#2a4b77] mb-2">Status</label>
                    
                    <!-- Progress Status Bar (View Mode) -->
                    <div x-show="mode === 'view'" class="status-progress-container mb-6">
                        @php
                            $statuses = ['Not Started', 'Processing', 'Pending', 'Completed'];
                            $currentIndex = array_search($status, $statuses);
                            if ($status === 'Cancelled') $currentIndex = -1;
                        @endphp
                        
                        <div class="flex justify-between mb-2">
                            @foreach($statuses as $index => $s)
                                <div class="flex flex-col items-center flex-1 relative">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center z-10 transition-all duration-500 {{ $currentIndex >= $index ? 'bg-[#1f3a60] text-white' : 'bg-gray-200 text-gray-400' }}">
                                        @if($currentIndex > $index)
                                            <i class="fas fa-check text-xs"></i>
                                        @else
                                            <span class="text-xs font-bold">{{ $index + 1 }}</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] mt-1 font-bold {{ $currentIndex >= $index ? 'text-[#1f3a60]' : 'text-gray-400' }}">{{ $s }}</span>
                                    
                                    @if(!$loop->last)
                                        <div class="absolute top-4 left-1/2 w-full h-[2px] {{ $currentIndex > $index ? 'bg-[#1f3a60]' : 'bg-gray-200' }}"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        
                        @if($status === 'Cancelled')
                            <div class="bg-red-50 text-red-600 p-3 rounded-2xl text-center font-bold border border-red-100 mt-4 flex items-center justify-center gap-2">
                                <i class="fas fa-ban"></i> THIS TASK HAS BEEN CANCELLED
                            </div>
                        @endif
                    </div>

                    <select wire:model="status" class="w-full px-6 py-4 rounded-full border border-gray-100 bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all appearance-none cursor-pointer" :disabled="mode === 'view'" x-show="mode !== 'view'">
                        <option value="Not Started">Not Started</option>
                        <option value="Processing">Processing</option>
                        <option value="Pending">Pending</option>
                        <option value="Cancelled">Cancelled</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>

                <div class="input-field">
                    <label class="block font-semibold text-[#2a4b77] mb-2">Remarks / Notes</label>
                    <textarea wire:model="remarks" placeholder="Add any specific notes or updates about this task..." 
                              class="w-full px-6 py-4 rounded-[24px] border border-gray-100 bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all min-h-[100px] resize-none" 
                              :disabled="mode === 'view'"></textarea>
                </div>
            </div>


            <div class="modal-actions flex gap-4 mt-10">
                <button wire:click="save" class="flex-1 py-4 rounded-full bg-[#1f3a60] text-white font-bold text-lg hover:bg-[#2a4b7a] shadow-xl shadow-blue-900/10 transition-all active:scale-95" x-show="mode !== 'view'">
                    <span x-show="mode === 'create'">Create Task</span>
                    <span x-show="mode === 'edit'">Save Changes</span>
                </button>
            </div>

        </div>
    </div>

    <style>
        .modal-card { max-height: 90vh; overflow-y: auto; }
        select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%231f3a60'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 1.5rem center; background-size: 1.5rem; }
    </style>
</div>
