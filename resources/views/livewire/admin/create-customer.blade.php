<div x-data="{
    show: @entangle('showModal'),
    showAttach: false,
    showImage: false,
    selectedImage: '',
    mode: @entangle('mode')
}"
     @open-create-customer-modal.window="show = true"
     @close-attach-modal.window="showAttach = false">

    <!-- Error Popup Modal -->
    <div x-data="{
            showError: false,
            errorMessages: [],
            init() {
                $wire.on('showErrorPopup', (data) => {
                    this.errorMessages = data[0].errors;
                    this.showError = true;
                });
            }
         }"
         x-show="showError"
         class="fixed inset-0 z-[3000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;"
         @keydown.escape.window="showError = false">

        <div class="bg-white rounded-[40px] shadow-2xl p-10 w-full max-w-[500px] text-center transform transition-all border border-red-100/60"
             x-show="showError"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="scale-90 opacity-0"
             x-transition:enter-end="scale-100 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="scale-100 opacity-100"
             x-transition:leave-end="scale-90 opacity-0"
             @click.away="showError = false">

            <div class="w-24 h-24 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner border border-red-100">
                <i class="fas fa-exclamation-triangle"></i>
            </div>

            <h3 class="text-3xl font-bold text-[#1f3a60] mb-3">Validation Failed</h3>
            <p class="text-[#5b7290] mb-6 leading-relaxed">Please correct the following errors to proceed:</p>

            <div class="bg-red-50/50 rounded-2xl p-6 mb-8 text-left max-h-60 overflow-y-auto border border-red-50">
                <ul class="space-y-3">
                    <template x-for="error in errorMessages" :key="error">
                        <li class="flex items-start gap-3 text-red-600 font-medium">
                            <i class="fas fa-circle-exclamation mt-1 flex-shrink-0 text-red-400"></i>
                            <span x-text="error"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <button @click="showError = false"
                    class="w-full py-4 rounded-full bg-[#1f3a60] text-white font-bold text-lg hover:bg-[#2f4a70] shadow-xl shadow-blue-200 transition-all active:scale-95">
                Got it, let me fix it
            </button>
        </div>
    </div>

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

        <!-- Modal Content Container -->
        <div class="form-modal-container bg-white rounded-[48px] shadow-2xl border border-white/60 transform transition-all w-full max-w-[1100px] max-h-[92vh] overflow-y-auto relative"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="scale-95 opacity-0"
             x-transition:enter-end="scale-100 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="scale-100 opacity-100"
             x-transition:leave-end="scale-95 opacity-0">

            <!-- Modal Header -->
            <div class="px-10 pt-8 pb-4 flex justify-between items-center sticky top-0 bg-white/95 backdrop-blur-md z-30 border-b border-gray-100">
                <h2 class="text-3xl font-bold text-[#1f3a60]">
                    <span x-show="mode === 'create'">New Customer Details</span>
                    <span x-show="mode === 'edit'">Edit Customer</span>
                    <span x-show="mode === 'view'">Customer Information</span>
                </h2>
                <button @click="show = false" class="text-gray-400 hover:text-red-500 transition-all">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <div class="px-10 py-8 space-y-8">
                <!-- Company Details -->
                <div class="space-y-6">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label>Company Name (En)</label>
                            <input type="text" wire:model="company_en" placeholder="e.g. TechSource LLC" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label class="text-right">Company Name (Ar)</label>
                            <input type="text" wire:model="company_ar" placeholder="الشركة التقنية" class="text-right font-arabic" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label>License Number</label>
                            <input type="text" wire:model="license_number" placeholder="12345678" :disabled="mode === 'view'">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label>Company MoHRE Number</label>
                            <input type="text" wire:model="mohre_number" placeholder="MOHRE-9876" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label>Immigration Card Number</label>
                            <input type="text" wire:model="immigration_card_number" placeholder="IMM-54321" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label>Email</label>
                            <input type="email" wire:model="email" placeholder="contact@company.com" :disabled="mode === 'view'">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label>Mobile Number</label>
                            <input type="tel" wire:model="mobile_number" placeholder="+971 50 123 4567" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label>Owner</label>
                            <input type="text" wire:model="owner" placeholder="Ahmed Al Maktoum" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label>EID Number</label>
                            <input type="text" wire:model="eid_number" placeholder="784-1990-1234567-1" :disabled="mode === 'view'">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label>Address</label>
                            <input type="text" wire:model="address" placeholder="Office 101, Burj District" :disabled="mode === 'view'">
                        </div>
                        <div class="form-group flex-1">
                            <label>Emirates</label>
                            <select wire:model="emirates" :disabled="mode === 'view'">
                                <option>Dubai</option>
                                <option>Abu Dhabi</option>
                                <option>Sharjah</option>
                                <option>Ajman</option>
                                <option>RAK</option>
                                <option>Fujairah</option>
                                <option>Umm Al Quwain</option>
                            </select>
                        </div>
                        <div class="form-group flex-1">
                            <label>Company Category</label>
                            <select wire:model="category" :disabled="mode === 'view'">
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- PRO Toggle -->
                <div class="pro-toggle flex items-center gap-6 py-6 border-y border-gray-100">
                    <span class="pro-label text-xl font-bold text-[#1f3a60]">PRO Service</span>
                    <label class="toggle-switch relative inline-block w-[70px] h-[34px]" :class="mode === 'view' ? 'opacity-50 pointer-events-none' : ''">
                        <input type="checkbox" wire:model.live="is_pro" class="sr-only peer" :disabled="mode === 'view'">
                        <span class="toggle-slider absolute inset-0 cursor-pointer bg-gray-300 rounded-full transition-all peer-checked:bg-[#2f6ed4] before:content-[''] before:absolute before:h-26 before:w-26 before:left-4 before:bottom-4 before:bg-white before:rounded-full before:transition-all peer-checked:before:translate-x-[36px]"></span>
                    </label>
                    <span class="pro-badge px-4 py-1.5 rounded-full bg-blue-50 text-[#2f6ed4] font-semibold">
                        {{ $is_pro ? 'Yes' : 'No' }}
                    </span>
                </div>

                <!-- Attachments Section -->
                <div class="attachments-section space-y-6">
                    <div class="attachments-title text-2xl font-bold text-[#1f3a60] flex items-center gap-3">
                        <i class="fas fa-paperclip text-[#3f6190]"></i> Attachments
                    </div>
                    
                    <div class="attachment-grid flex flex-wrap gap-8">
                        @foreach($attachments as $index => $att)
                            <div class="attachment-item bg-white p-5 rounded-[28px] shadow-lg border border-gray-50 text-center w-[220px] relative group hover:shadow-xl transition-all">
                                @if(isset($att['base64']))
                                    <img src="{{ $att['base64'] }}" 
                                         class="thumb-preview w-full h-[120px] object-cover rounded-2xl mb-3 cursor-pointer hover:scale-105 transition-all"
                                         @click="selectedImage = '{{ $att['base64'] }}'; showImage = true">
                                @elseif(isset($att['file']) && is_object($att['file']))
                                    <img src="{{ $att['file']->temporaryUrl() }}" 
                                         class="thumb-preview w-full h-[120px] object-cover rounded-2xl mb-3 cursor-pointer hover:scale-105 transition-all"
                                         @click="selectedImage = '{{ $att['file']->temporaryUrl() }}'; showImage = true">
                                @else
                                    <div class="w-full h-[120px] bg-[#f4f9ff] flex items-center justify-center rounded-2xl mb-3">
                                        <i class="fas {{ $att['icon'] }} text-5xl text-[#3f6190]"></i>
                                    </div>
                                @endif
                                
                                <div class="file-name font-semibold text-gray-800 mb-4 px-2 truncate leading-tight">{{ $att['name'] }}</div>
                                
                                @if($mode !== 'view')
                                    <div class="mt-2 flex items-center justify-center gap-2">
                                        <label class="upload-simple bg-[#e3f0ff] hover:bg-blue-600 hover:text-white text-[#2f6ed4] px-4 py-2 rounded-full text-xs font-bold cursor-pointer transition-all inline-flex items-center gap-2 border border-[#b8d2f0]">
                                            <i class="fas fa-upload"></i>
                                            <span>{{ (isset($att['base64']) || isset($att['file'])) ? 'replace' : 'upload' }}</span>
                                            <input type="file" wire:model="attachments.{{ $index }}.file" class="hidden" accept="image/jpeg,image/jpg">
                                        </label>
                                        @if(isset($att['base64']))
                                            <a href="{{ $att['base64'] }}" download="{{ $att['name'] }}.jpg" class="download-btn bg-green-50 hover:bg-green-600 hover:text-white text-green-600 p-2 rounded-full border border-green-200 transition-all flex items-center justify-center shadow-sm" title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    @if(isset($att['base64']))
                                        <div class="mt-2 flex justify-center">
                                            <a href="{{ $att['base64'] }}" download="{{ $att['name'] }}.jpg" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full text-sm font-bold flex items-center gap-2 transition-all shadow-md">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    @endif
                                @endif


                                @if($mode !== 'view' && $index >= (count($is_pro ? [['name' => 'Emirates ID Copy']] : [['name' => 'License copy'],['name' => 'Immigration Card'],['name' => 'Owner EID'],['name' => 'Ejari']])))
                                    <button wire:click="removeAttachment({{ $index }})" 
                                            class="absolute -top-3 -right-3 w-8 h-8 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center shadow-lg hover:scale-110 active:scale-95">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>
                        @endforeach

                        @if($mode !== 'view')
                            <div @click="showAttach = true" 
                                 class="add-attachment-btn w-[220px] h-full min-h-[220px] border-2 border-dashed border-[#9bb4d4] rounded-[28px] bg-white/50 flex flex-col items-center justify-center gap-3 text-[#2f5b8a] hover:border-[#2f6ed4] hover:bg-white hover:text-[#2f6ed4] transition-all cursor-pointer">
                                <i class="fas fa-plus-circle text-4xl"></i>
                                <span class="font-bold text-lg">Add Attachment</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-10 flex justify-end sticky bottom-0 bg-white/80 backdrop-blur-sm -mx-10 px-10 pb-8 z-20">
                    <button wire:click="save" 
                            wire:loading.attr="disabled"
                            class="save-btn bg-[#1f3a60] hover:bg-[#2a4b7a] text-white px-12 py-5 rounded-full font-bold text-xl flex items-center gap-4 shadow-xl hover:scale-105 active:scale-95 transition-all border border-white/20 disabled:opacity-50 disabled:cursor-not-allowed"
                            x-show="mode !== 'view'">
                        <div wire:loading wire:target="save">
                            <i class="fas fa-circle-notch fa-spin text-2xl"></i>
                        </div>
                        <i class="fas fa-save text-2xl" wire:loading.remove wire:target="save"></i> 
                        <span x-show="mode === 'create'">Save Customer</span>
                        <span x-show="mode === 'edit'">Update Customer</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div x-show="showImage" 
         class="fixed inset-0 z-[1500] flex items-center justify-center bg-black/80 backdrop-blur-md p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         @click="showImage = false"
         style="display: none;">
        
        <span class="absolute top-10 right-10 text-white text-6xl cursor-pointer hover:rotate-90 transition-all z-[1501]" @click="showImage = false">&times;</span>
        <img :src="selectedImage" class="max-w-full max-h-[90vh] rounded-3xl animate-zoom border-4 border-white shadow-2xl">
    </div>

    <!-- Add Attachment Modal (Nested) -->
    <div x-show="showAttach" 
         class="fixed inset-0 z-[1400] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         style="display: none;">
        
        <div class="bg-white rounded-[48px] p-10 w-full max-w-[500px] shadow-2xl relative transform transition-all"
             @click.away="showAttach = false">
            <button @click="showAttach = false" class="absolute top-8 right-8 text-gray-300 hover:text-gray-600 text-3xl transition-all hover:rotate-90">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="text-3xl font-bold text-[#1f3a60] mb-2">Add Attachment</h2>
            <div class="text-[#5b7290] pb-4 border-b border-dashed border-[#d0ddeb] mb-8 font-medium">Document details</div>
            
            <div class="space-y-8">
                <div class="form-group space-y-3">
                    <label class="block font-bold text-[#2a4b77] text-lg">Document Name</label>
                    <input type="text" wire:model="newAttachmentName" placeholder="e.g. Trade license PDF" class="w-full px-6 py-4 rounded-full border border-[#c5d5e8] bg-gray-50 focus:bg-white focus:border-[#2f6ed4] outline-none shadow-sm transition-all focus:ring-4 focus:ring-blue-100">
                </div>
                
                <div class="form-group space-y-3">
                    <label class="block font-bold text-[#2a4b77] text-lg">Select Image (JPG)</label>
                    <div class="flex items-center gap-6">
                        <label class="flex-1 bg-[#e3f0ff] hover:bg-white border border-[#b8d2f0] hover:border-[#2f6ed4] px-8 py-4 rounded-full cursor-pointer transition-all flex items-center justify-center gap-3 text-[#1f3a60] font-bold shadow-sm">
                            <i class="fas fa-cloud-upload-alt text-2xl"></i>
                            <span>Choose File</span>
                            <input type="file" wire:model="newAttachmentFile" class="hidden" accept="image/jpeg,image/jpg">
                        </label>
                        <div wire:loading wire:target="newAttachmentFile" class="animate-spin text-blue-600 text-3xl">
                            <i class="fas fa-circle-notch"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-actions flex gap-4 mt-12">
                <button wire:click="addAttachment" class="flex-1 py-4 rounded-full bg-[#1f3a60] hover:bg-[#2a4b7a] text-white font-bold text-lg shadow-xl shadow-blue-900/10 transition-all active:scale-95">Add to list</button>
            </div>

        </div>
    </div>

    <style>
        .form-row { display: flex; flex-wrap: wrap; gap: 24px; }
        .form-group label { display: block; font-weight: 500; font-size: 0.9rem; color: #2a4b77; margin-bottom: 8px; }
        .form-group input, .form-group select {
            width: 100%; padding: 14px 22px; border-radius: 40px; border: 1px solid rgba(0,0,0,0.08);
            background: #fdfdfd; font-size: 1rem; outline: none; transition: 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #3f7bcb; background: white; box-shadow: 0 0 0 4px rgba(60,110,200,0.1);
        }
        .form-group input:disabled, .form-group select:disabled {
            background: #f5f7fa; color: #4a5568; cursor: not-allowed; border-color: rgba(0,0,0,0.05);
        }
        .toggle-slider:before {
            position: absolute; content: ""; height: 26px; width: 26px; left: 4px; bottom: 4px;
            background-color: white; transition: .3s; border-radius: 50%;
        }
        .animate-zoom { animation: animatezoom 0.4s; }
        @keyframes animatezoom {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .font-arabic { font-family: 'Inter', sans-serif; }
    </style>
</div>
