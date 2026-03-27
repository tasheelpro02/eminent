
<div class="employee-container">
<style>
    /* Employee container - two column layout for form section */
    .employee-container {
      padding: 8px 28px 28px;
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

    /* Two column layout for form and ID preview */
    .form-preview-row {
      display: flex;
      gap: 2rem;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }
    .id-preview-card {
      flex: 0 0 320px;
      background: linear-gradient(135deg, rgba(255,255,255,0.85), rgba(240,248,255,0.9));
      backdrop-filter: blur(16px);
      border-radius: 32px;
      padding: 1.5rem;
      border: 1px solid rgba(255,255,255,0.9);
      box-shadow: 0 20px 35px -15px rgba(0,0,0,0.15);
      position: relative;
      overflow: hidden;
      transition: all 0.3s;
    }
    .id-preview-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(30,109,242,0.08) 0%, transparent 70%);
      pointer-events: none;
    }
    .id-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .id-photo {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid white;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      background: #eef2fa;
      margin-bottom: 1rem;
    }
    .id-photo-placeholder {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: #eef2fa;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: #8fabbd;
      margin-bottom: 1rem;
      border: 2px dashed #2f6ed4;
    }
    .id-name {
      font-size: 1.5rem;
      font-weight: 700;
      color: #1f3a60;
      margin-bottom: 0.25rem;
    }
    .id-designation {
      font-size: 0.9rem;
      color: #2f6ed4;
      font-weight: 500;
      margin-bottom: 0.75rem;
    }
    .id-detail {
      width: 100%;
      margin-top: 0.75rem;
      padding-top: 0.75rem;
      border-top: 1px solid rgba(0,0,0,0.1);
      font-size: 0.8rem;
      text-align: left;
    }
    .id-detail p {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.3rem;
    }
    .id-detail .label {
      font-weight: 600;
      color: #4b6f8f;
    }
    .id-detail .value {
      color: #1f3a60;
    }
    .company-badge {
      margin-top: 0.75rem;
      font-size: 0.7rem;
      color: #2f6ed4;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    /* Form card */
    .form-card {
      flex: 1;
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(16px);
      border-radius: 48px;
      padding: 28px 32px;
      border: 1px solid rgba(255,255,255,0.8);
      box-shadow: 0 20px 40px -20px rgba(0,30,60,0.2);
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }
    .input-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .input-group label {
      font-weight: 600;
      font-size: 0.85rem;
      color: #1f4870;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .input-group label i {
      width: 20px;
      color: #2f6ed4;
    }
    .input-group label .required {
      color: #e74c3c;
      font-size: 0.7rem;
    }
    .form-card input, .form-card select, .form-card textarea {
      background: white;
      border: 1px solid #dee4ed;
      border-radius: 28px;
      padding: 12px 18px;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      color: #111e2e;
      transition: all 0.2s;
      outline: none;
    }
    .form-card input:focus, .form-card select:focus, .form-card textarea:focus {
      border-color: #2f6ed4;
      box-shadow: 0 0 0 3px rgba(47,110,212,0.15);
    }
    .form-card textarea {
      resize: vertical;
      min-height: 80px;
    }

    .btn-primary {
      background: #1e6df2;
      border: none;
      color: white;
      font-weight: 600;
      padding: 12px 28px;
      border-radius: 40px;
      cursor: pointer;
      transition: 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }
    .btn-primary:hover {
      background: #0f58d4;
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(30,109,242,0.3);
    }
    .btn-secondary {
      background: rgba(255,255,240,0.9);
      border: 1px solid #cddae9;
      color: #2c4c7c;
      font-weight: 500;
      padding: 8px 20px;
      border-radius: 40px;
      cursor: pointer;
      transition: 0.2s;
    }
    .btn-secondary:hover {
      background: white;
      transform: translateY(-2px);
    }
    .action-buttons {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      margin-top: 1rem;
    }

    /* Employee table */
    .employee-table-wrapper {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(16px);
      border-radius: 32px;
      padding: 1.2rem;
      border: 1px solid rgba(255,255,255,0.8);
      overflow-x: auto;
    }
    .employee-table-wrapper table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.85rem;
      min-width: 800px;
    }
    .employee-table-wrapper th {
      background: #f1f5f9;
      padding: 12px 10px;
      text-align: left;
      font-weight: 600;
      color: #15345e;
    }
    .employee-table-wrapper td {
      padding: 10px 10px;
      border-bottom: 1px solid #e2e8f0;
      vertical-align: middle;
    }
    .employee-photo {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      background: #ddd;
    }
    .action-icons i {
      margin: 0 5px;
      cursor: pointer;
      font-size: 1.1rem;
      transition: 0.1s;
    }
    .action-icons i:hover {
      transform: scale(1.1);
    }
    .fa-edit { color: #2f6ed4; }
    .fa-trash-alt { color: #e74c3c; }
    .employee-table-wrapper .search-bar {
      margin-bottom: 1rem;
      display: flex;
      justify-content: flex-end;
    }
    .employee-table-wrapper .search-bar input {
      width: 250px;
      padding: 8px 16px;
      border-radius: 40px;
    }
    .no-data {
      text-align: center;
      padding: 2rem;
      color: #6f85a2;
      font-style: italic;
    }
    header {
        margin-bottom: 24px;
    }

    /* Toggle Switch */
    .switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 24px;
    }
    .switch input { 
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #cbd5e1;
        transition: .4s;
        border-radius: 24px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .switch input:checked + .slider {
        background-color: #3b82f6;
    }
    .switch input:checked + .slider:before {
        transform: translateX(22px);
    }
</style>
    <div class="page-header">
        <h1><i class="fas fa-id-card"></i> Employee Directory</h1>
    </div>

    <div class="form-preview-row">
        <!-- Live ID Preview Card -->
        <div class="id-preview-card">
            <div class="id-card">
                <div id="previewPhotoArea">
                    @if($photo)
                        <img src="{{ $photo->temporaryUrl() }}" class="id-photo">
                    @elseif($existing_photo)
                        <img src="{{ $existing_photo }}" class="id-photo">
                    @else
                        <div class="id-photo-placeholder">
                            <i class="fas fa-user-circle"></i>
                        </div>
                    @endif
                </div>
                <div class="id-name" id="cardName">{{ $name ?: 'Employee Name' }}</div>
                <div class="id-designation" id="cardDesignation">{{ $designation ?: 'Designation' }}</div>
                <div class="id-detail">
                    <p><span class="label">EID:</span> <span class="value" id="cardEid">{{ $eid_number ?: '—' }}</span></p>
                    <p><span class="label">Mobile:</span> <span class="value" id="cardMobile">{{ $mobile ?: '—' }}</span></p>
                    <p><span class="label">Email:</span> <span class="value" id="cardEmail">{{ $email ?: '—' }}</span></p>
                </div>
                <div class="company-badge">{{ $company->name ?? 'Eminent Business Solutions' }}</div>
            </div>
        </div>

        <!-- Employee Form Card -->
        <div class="form-card">
            <h3 style="margin-bottom: 1rem;">
                <i class="fas {{ $isEdit ? 'fa-user-edit' : 'fa-user-plus' }}"></i> 
                {{ $isEdit ? 'Edit Employee' : 'Add New Employee' }}
            </h3>
            <div class="employee-form-fields">
                <div class="form-grid">
                    <div class="input-group">
                        <label><i class="fas fa-user"></i> Full Name <span class="required">*</span></label>
                        <input type="text" id="empName" wire:model.live="name" placeholder="Ahmed Al Mansoori" required>
                        @error('name') <span class="error-text" style="color: #e74c3c; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-briefcase"></i> Designation</label>
                        <input type="text" id="empDesignation" wire:model.live="designation" placeholder="Senior Accountant">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-money-bill-wave"></i> Salary (AED)</label>
                        <input type="number" wire:model.live="salary" placeholder="0.00" step="0.01">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-id-card"></i> Emirates ID Number</label>
                        <input type="text" id="empEid" wire:model.live="eid_number" placeholder="784-xxxx-xxxxxxx-x">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-map-marker-alt"></i> Address</label>
                        <textarea wire:model="address" rows="2" placeholder="Street, City, Dubai"></textarea>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-phone-alt"></i> Mobile Number</label>
                        <input type="tel" id="empMobile" wire:model.live="mobile" placeholder="+971 50 123 4567">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-envelope"></i> Email ID</label>
                        <input type="email" id="empEmail" wire:model.live="email" placeholder="ahmed@eminent.com">
                        @error('email') <span class="error-text" style="color: #e74c3c; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="input-group">
                        <label><i class="fas fa-camera"></i> Profile Photo <span class="required">*</span></label>
                        <div class="file-upload-area">
                            <input type="file" id="profilePhoto" wire:model="photo" accept="image/jpeg,image/png">
                            @error('photo') <span class="error-text" style="color: #e74c3c; font-size: 0.75rem;">{{ $message }}</span> @enderror
                            <small class="text-xs opacity-60">Upload JPG/PNG. Direct Base64 conversion.</small>
                        </div>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-passport"></i> Passport Copy</label>
                        <input type="file" wire:model="passport_copy" accept="image/jpeg,image/png">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-id-card"></i> Emirates ID Copy</label>
                        <input type="file" wire:model="eid_copy" accept="image/jpeg,image/png">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-file-contract"></i> MOL Card</label>
                        <input type="file" wire:model="mol_card" accept="image/jpeg,image/png">
                    </div>
                    
                    <!-- System Login Section -->
                    <div class="input-group" style="grid-column: 1 / -1; margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed #cbd5e1;">
                        <label><i class="fas fa-user-shield"></i> Create System Login?</label>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <label class="switch" style="margin: 0;">
                                <input type="checkbox" wire:model.live="allow_login">
                                <span class="slider"></span>
                            </label>
                            <span style="font-size: 0.85rem; color: #64748b;">Give this employee access to login via email</span>
                        </div>
                    </div>

                    @if($allow_login)
                        <div class="input-group">
                            <label><i class="fas fa-key"></i> System Password <span class="required">*</span></label>
                            <input type="password" wire:model.live="password" placeholder="{{ $isEdit && $employeeId ? 'Leave blank to keep current' : 'Min 6 characters' }}">
                            @error('password') <span class="error-text" style="color: #e74c3c; font-size: 0.75rem;">{{ $message }}</span> @enderror
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-id-badge"></i> System Role <span class="required">*</span></label>
                            <select wire:model.live="role_name">
                                <option value="">-- Select Role --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @error('role_name') <span class="error-text" style="color: #e74c3c; font-size: 0.75rem;">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
                <div class="action-buttons">
                    @if($isEdit)
                        <button type="button" wire:click="resetForm" class="btn-secondary"><i class="fas fa-times"></i> Cancel</button>
                    @endif
                    <button type="button" wire:click="storeEmployee" wire:loading.attr="disabled" class="btn-primary">
                        <i class="fas fa-save" wire:loading.remove></i>
                        <i class="fas fa-spinner fa-spin" wire:loading></i>
                        {{ $isEdit ? 'Update Profile' : 'Save Employee' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee List Card -->
    <div class="employee-table-wrapper">
        <div class="search-bar">
            <input type="text" wire:model.live="search" placeholder="Search by name, email, designation...">
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Salary</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr wire:key="emp-{{ $emp->id }}">
                            <td>
                                @if($emp->photo)
                                    <img src="{{ $emp->photo }}" class="employee-photo">
                                @else
                                    <div class="employee-photo" style="background:#f0f5fe; display:flex; align-items:center; justify-content:center;">
                                        <i class="fas fa-user-circle text-gray-400"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="font-semibold">{{ $emp->name }}</td>
                            <td class="text-blue-600">{{ $emp->designation }}</td>
                            <td>AED {{ number_format($emp->salary, 2) }}</td>
                            <td>{{ $emp->mobile }}</td>
                            <td>{{ $emp->email }}</td>
                            <td class="action-icons">
                                <i class="fas fa-edit fa-edit" wire:click="edit({{ $emp->id }})" title="Edit"></i>
                                <i class="fas fa-trash-alt fa-trash-alt" 
                                   onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" 
                                   wire:click="delete({{ $emp->id }})" title="Delete"></i>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data">No employees found in directory.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
