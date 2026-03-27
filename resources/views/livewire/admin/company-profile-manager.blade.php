<div class="profile-container">
    <div class="page-header">
        <h1><i class="fas fa-building text-blue-600"></i> Company Profile</h1>
    </div>

    <div class="profile-card">
        <form wire:submit.prevent="saveProfile">
            <div class="form-grid">
                <!-- Logo Upload -->
                <div class="input-group lg:col-span-1">
                    <label><i class="fas fa-image"></i> Company Logo (JPG)</label>
                    <div class="logo-area">
                        <div class="logo-preview">
                            @if($logo_base64)
                                <img src="{{ $logo_base64 }}" alt="Company Logo">
                            @else
                                <i class="fas fa-building logo-placeholder text-slate-300"></i>
                            @endif
                        </div>
                        <input type="file" wire:model="logo" id="logoUpload" accept="image/*" class="hidden">
                        <button type="button" onclick="document.getElementById('logoUpload').click()" class="btn-secondary">
                            <i class="fas fa-upload"></i> Upload Logo
                        </button>
                        <div wire:loading wire:target="logo" class="text-xs text-blue-500 font-bold mt-2">
                           <i class="fas fa-spinner fa-spin"></i> Processing...
                        </div>
                        @error('logo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="input-group">
                    <label><i class="fas fa-building"></i> Company Name *</label>
                    <input type="text" wire:model="name" placeholder="Eminent Business LLC" required>
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label><i class="fas fa-hashtag"></i> Tax Number (TRN)</label>
                    <input type="text" wire:model="trn" placeholder="1234567890">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-registered"></i> Registration Number</label>
                    <input type="text" wire:model="registration_number" placeholder="CR-123456">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-money-bill-wave"></i> Base Currency</label>
                    <select wire:model="currency">
                        <option value="AED">AED - UAE Dirham</option>
                        <option value="USD">USD - US Dollar</option>
                        <option value="EUR">EUR - Euro</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="SAR">SAR - Saudi Riyal</option>
                        <option value="INR">INR - Indian Rupee</option>
                    </select>
                </div>

                <div class="input-group">
                    <label><i class="fas fa-globe"></i> Industry / Sector</label>
                    <input type="text" wire:model="industry" placeholder="Technology, Consulting, etc.">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-calendar-alt"></i> Established Date</label>
                    <input type="date" wire:model="established_date">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-phone-alt"></i> Phone Number</label>
                    <input type="tel" wire:model="phone" placeholder="+971 4 123 4567">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" wire:model="email" placeholder="info@eminent.com">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-globe-asia"></i> Website</label>
                    <input type="url" wire:model="website" placeholder="https://www.eminent.com">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-map-marker-alt"></i> Address Line 1</label>
                    <input type="text" wire:model="address_line1" placeholder="Building, Street">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-map-marker-alt"></i> Address Line 2</label>
                    <input type="text" wire:model="address_line2" placeholder="Area, City">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-city"></i> City / Emirate</label>
                    <input type="text" wire:model="city" placeholder="Dubai">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-map-pin"></i> P.O. Box</label>
                    <input type="text" wire:model="po_box" placeholder="12345">
                </div>

                <div class="input-group">
                    <label><i class="fas fa-language"></i> Primary Language</label>
                    <select wire:model="language">
                        <option value="en">English</option>
                        <option value="ar">Arabic</option>
                        <option value="fr">French</option>
                    </select>
                </div>

                <div class="input-group lg:col-span-2">
                    <label><i class="fas fa-info-circle"></i> Company Description / Bio</label>
                    <textarea wire:model="description" rows="3" placeholder="Brief description of your company, mission, etc."></textarea>
                </div>
            </div>

            <div class="action-buttons">
                <button type="button" wire:click="resetProfile" class="btn-secondary">
                    <i class="fas fa-undo-alt"></i> Reset
                </button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Profile
                </button>
            </div>
        </form>
    </div>

    <style>
        .profile-container { padding: 30px; animation: slideUp 0.4s ease-out; }
        .page-header h1 { font-size: 2.2rem; font-weight: 800; color: #1e293b; margin-bottom: 24px; }

        .profile-card {
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(16px);
            border-radius: 32px; padding: 40px; border: 1px solid rgba(255,255,255,1);
            box-shadow: 0 20px 50px -10px rgba(0,0,0,0.05);
        }

        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
        .input-group { display: flex; flex-direction: column; gap: 8px; }
        .input-group label { font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
        .input-group label i { color: #3b82f6; margin-right: 6px; }

        input, select, textarea {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px;
            padding: 12px 18px; font-size: 0.95rem; font-weight: 500; color: #1e293b;
            transition: 0.2s; outline: none;
        }
        input:focus, select:focus, textarea:focus { border-color: #3b82f6; background: white; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }

        .logo-area { display: flex; flex-direction: column; align-items: center; gap: 15px; padding: 20px; background: #f8fafc; border-radius: 24px; border: 2px dashed #e2e8f0; }
        .logo-preview { width: 120px; height: 120px; border-radius: 30px; overflow: hidden; background: white; display: flex; align-items: center; justify-content: center; border: 4px solid white; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .logo-preview img { width: 100%; height: 100%; object-fit: contain; }
        .logo-placeholder { font-size: 3rem; }

        .btn-primary { background: #2563eb; color: white; font-weight: 700; padding: 14px 32px; border-radius: 16px; border: none; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 10px; font-size: 1rem; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(37,99,235,0.3); }

        .btn-secondary { background: white; border: 1px solid #e2e8f0; color: #64748b; padding: 10px 24px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; }
        .btn-secondary:hover { background: #f8fafc; color: #1e293b; border-color: #cbd5e1; transform: translateY(-2px); }

        .action-buttons { display: flex; justify-content: flex-end; gap: 15px; margin-top: 40px; padding-top: 30px; border-top: 1px solid #f1f5f9; }

        .hidden { display: none; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .lg\:col-span-1 { grid-column: span 1; }
        .lg\:col-span-2 { grid-column: span 2; }
        @media (min-width: 1024px) {
            .lg\:col-span-2 { grid-column: span 2; }
        }
    </style>
</div>
