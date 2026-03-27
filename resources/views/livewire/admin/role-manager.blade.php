<div>
<style>
    .role-manager-container {
        padding: 24px 32px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .card-header {
        padding: 20px 24px;
        background: rgba(248, 250, 252, 0.8);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        color: #334155;
    }

    .card-body {
        padding: 24px;
    }

    /* Table Styles */
    .premium-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .premium-table th {
        background: #f8fafc;
        padding: 14px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
        border-bottom: 2px solid #e2e8f0;
    }

    .premium-table td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
    }

    .premium-table tr:hover td {
        background: #f8fafc;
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
    input:checked + .slider {
        background-color: #3b82f6;
    }
    input:checked + .slider:before {
        transform: translateX(22px);
    }

    /* Inputs & Buttons */
    .input-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .password-input {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.9rem;
        width: 180px;
        outline: none;
        transition: border-color 0.2s;
    }
    .password-input:focus {
        border-color: #3b82f6;
    }
    .btn-sm {
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: 0.2s;
    }
    .btn-primary {
        background: #3b82f6;
        color: white;
    }
    .btn-primary:hover {
        background: #2563eb;
    }
    .btn-danger {
        background: #ef4444;
        color: white;
    }
    .btn-danger:hover {
        background: #dc2626;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-blue { background: #dbeafe; color: #1e40af; }
    .badge-gray { background: #f1f5f9; color: #475569; }

    .search-box {
        padding: 10px 16px;
        border-radius: 20px;
        border: 1px solid #cbd5e1;
        width: 300px;
        font-size: 0.9rem;
        outline: none;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .role-form {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
    }
    .role-form input {
        flex: 1;
        padding: 10px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        outline: none;
    }
    .role-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .role-tag {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 8px 14px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #334155;
    }
    .role-tag i { color: #ef4444; cursor: pointer; transition: 0.2s; }
    .role-tag i:hover { transform: scale(1.2); }

</style>

<div class="role-manager-container">
    <div class="page-header">
        <h1><i class="fas fa-user-shield text-blue-600"></i> Users, Roles & Permissions</h1>
    </div>

    <!-- Section 1: Roles and Permissions Matrix Builder -->
    <div class="dashboard-card mt-6">
        <div class="card-header border-b-0 pb-0 pt-6 px-6">
            <span>
                <i class="fas fa-layer-group mr-2"></i> 
                @if($editMode) Edit Role: {{ $newRoleName }} @else Create New Role & Define Permissions @endif
            </span>
        </div>
        <div class="card-body px-6 pb-6">
            <div class="role-form flex items-center gap-4 mb-6">
                <div style="flex: 1;">
                    <label style="font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 6px; display: block;">Role Name</label>
                    <input type="text" wire:model="newRoleName" placeholder="e.g., Senior Accountant, HR Manager" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; outline: none;">
                    @error('newRoleName') <span style="color:red; font-size:0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div style="margin-top: 24px; display: flex; gap: 10px;">
                    @if($editMode)
                        <button type="button" class="btn-sm btn-primary py-3 px-6" wire:click="updateRole">
                            <i class="fas fa-save mr-2"></i> Update Role
                        </button>
                        <button type="button" class="btn-sm" style="background: #e2e8f0; color: #334155; padding: 10px 16px; border-radius: 8px;" wire:click="cancelEdit">
                            Cancel
                        </button>
                    @else
                        <button type="button" class="btn-sm btn-primary py-3 px-6" wire:click="createRole">
                            <i class="fas fa-plus mr-2"></i> Create Role
                        </button>
                    @endif
                </div>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; overflow-x: auto;">
                <div class="flex justify-end gap-3 mb-4">
                    <button type="button" class="text-xs font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wider" wire:click="toggleAllPermissions(true)">
                        <i class="fas fa-check-double mr-1"></i> Select All
                    </button>
                    <button type="button" class="text-xs font-bold text-gray-500 hover:text-gray-700 uppercase tracking-wider" wire:click="toggleAllPermissions(false)">
                        <i class="fas fa-undo mr-1"></i> Clear All
                    </button>
                </div>
                <table class="premium-table" style="background: white; border-radius: 8px; overflow: hidden; font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th style="padding: 12px; text-align: left; background: #f1f5f9; width: 15%;">Module</th>
                            @foreach($permissionActions as $action)
                                <th style="padding: 12px; text-align: center; background: #f1f5f9;">{{ $action['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($modules as $module)
                            <tr>
                                <td style="font-weight: 600; padding: 12px;">{{ $module }}</td>
                                @foreach($permissionActions as $action)
                                    @php
                                        // Example: edit_own-Transactions
                                        $permName = $action['suffix'] . '-' . $module;
                                    @endphp
                                    <td style="text-align: center; padding: 12px;">
                                        <input type="checkbox" wire:model="selectedPermissions.{{ $permName }}" style="width: 18px; height: 18px; cursor: pointer; accent-color: #3b82f6;">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Existing Roles List -->
            <div class="mt-8">
                <h4 style="font-weight: 600; color: #334155; margin-bottom: 12px;">Existing Roles & Capabilities</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($roles as $role)
                        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; background: white;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                <div style="font-weight: 600; font-size: 1.1rem; color: #1e293b;">
                                    <i class="fas fa-shield-alt text-blue-500 mr-2"></i>{{ $role->name }}
                                </div>
                                <div style="display: flex; gap: 8px;">
                                    <button class="text-blue-500 hover:text-blue-700 transition" wire:click="editRole({{ $role->id }})" title="Edit Role">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700 transition" wire:click="deleteRole({{ $role->id }})" title="Delete Role" onclick="confirm('Are you sure you want to delete this role?') || event.stopImmediatePropagation()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                @forelse($role->permissions as $perm)
                                    <span style="background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 12px; font-size: 0.70rem; border: 1px solid #e2e8f0;">
                                        {{ str_replace('-', ' ', $perm->name) }}
                                    </span>
                                @empty
                                    <span style="color: #94a3b8; font-size: 0.8rem; font-style: italic;">No specific permissions assigned.</span>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div style="color: #64748b; font-size: 0.9rem;">No roles have been defined yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
</div>
