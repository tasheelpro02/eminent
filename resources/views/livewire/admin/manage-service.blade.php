<div>
    @if($isOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-[#0a2540]/60 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-[48px] bg-white/90 backdrop-blur-xl text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-white/50">
                
                <!-- Close Button -->
                <button wire:click="$set('isOpen', false)" class="absolute top-8 right-8 p-2 text-gray-400 hover:text-gray-600 transition-colors z-10">
                    <i class="fas fa-times text-2xl"></i>
                </button>

                <div class="p-10">
                    <div class="mb-10">
                        <h3 class="text-3xl font-bold text-[#1f3a60]" id="modal-title">
                            {{ $serviceId ? 'Edit Service' : 'Create New Service' }}
                        </h3>
                        <p class="text-gray-500 mt-2">Fill in the details below to manage your service catalog.</p>
                    </div>

                    <form wire:submit.prevent="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Code -->
                            <div class="form-group">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Service Code <span class="text-red-500">*</span></label>
                                <input type="text" wire:model.blur="code" placeholder="e.g. MOH-101" 
                                       class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all @error('code') border-red-500 @enderror">
                                @error('code') <span class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</span> @enderror
                            </div>

                            <!-- Category -->
                            <div class="form-group">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Category <span class="text-red-500">*</span></label>
                                <select wire:model.live="category" 
                                        class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all @error('category') border-red-500 @enderror">
                                    <option value="">Select category</option>
                                    <option value="MoHRE">MoHRE</option>
                                    <option value="Immigration">Immigration</option>
                                    <option value="Economic Department">Economic Department</option>
                                    <option value="Municipality">Municipality</option>
                                    <option value="ICP-Federal Authority">ICP-Federal Authority</option>
                                    <option value="Others">Others</option>
                                </select>
                                @error('category') <span class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</span> @enderror
                            </div>

                            <!-- Name -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Service Name <span class="text-red-500">*</span></label>
                                <input type="text" wire:model.blur="name" placeholder="e.g. Work permit issuance (standard)" 
                                       class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all @error('name') border-red-500 @enderror">
                                @error('name') <span class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</span> @enderror
                            </div>

                            <!-- Fees Grid -->
                            <div class="form-group">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Gov Fee (AED)</label>
                                <input type="number" step="0.01" wire:model.live="gov_fee" 
                                       class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Trans Fee (AED)</label>
                                <input type="number" step="0.01" wire:model.live="trans_fee" 
                                       class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Service Fee (AED)</label>
                                <input type="number" step="0.01" wire:model.live="service_fee" 
                                       class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-semibold text-[#2a4b77] mb-2">Other Charges (AED)</label>
                                <input type="number" step="0.01" wire:model.live="other_charges" 
                                       class="w-full px-6 py-4 rounded-3xl border border-gray-100 bg-white/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                            </div>

                            <!-- Total Preview (Summary Card) -->
                            <div class="md:col-span-2 bg-blue-50/50 rounded-[32px] p-8 flex items-center justify-between border border-blue-100/50">
                                <div>
                                    <h4 class="text-[#1f3a60] font-bold text-lg">Total Calculation</h4>
                                    <p class="text-blue-600/70 text-sm italic">Auto-calculated based on fee components</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm text-gray-400 block mb-1">Total Amount (AED)</span>
                                    <span class="text-4xl font-bold text-[#1f3a60]">{{ number_format($this->total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-12 flex items-center justify-end gap-4">
                            <button type="button" wire:click="$set('isOpen', false)" 
                                    class="px-8 py-4 rounded-3xl border border-gray-200 text-gray-500 font-semibold hover:bg-gray-50 transition-all">
                                Cancel
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                    class="px-10 py-4 rounded-3xl bg-[#1f3a60] text-white font-bold shadow-xl shadow-blue-900/20 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center gap-3">
                                <span wire:loading.remove wire:target="save">
                                    <i class="fas fa-save mr-2"></i> {{ $serviceId ? 'Update Service' : 'Save Service' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <i class="fas fa-circle-notch fa-spin"></i> Saving...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
