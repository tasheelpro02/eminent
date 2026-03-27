<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Log;

class RoleManager extends Component
{
    // Role/Permission Creation & Editing
    public $newRoleName = '';
    public $selectedPermissions = [];
    public $editMode = false;
    public $editRoleId = null;

    protected $rules = [
        'newRoleName' => 'required|string|min:3',
    ];

    public function mount()
    {
        $this->initializePermissionsMatrix();
    }

    public function createRole()
    {
        Log::info('Attempting to create role', ['name' => $this->newRoleName, 'permissions' => $this->selectedPermissions]);
        
        $this->validate([
            'newRoleName' => 'required|string|min:3|unique:roles,name',
        ]);
        
        try {
            // Explicitly set guard_name to 'web'
            $role = Role::create(['name' => $this->newRoleName, 'guard_name' => 'web']);
            
            $permissionsToSync = array_keys(array_filter($this->selectedPermissions));
            Log::info('Permissions to sync for NEW role', ['perms' => $permissionsToSync]);
            
            foreach ($permissionsToSync as $pName) {
                Permission::firstOrCreate(['name' => $pName, 'guard_name' => 'web']);
            }
            
            $role->syncPermissions($permissionsToSync);
            
            $this->cancelEdit();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Role and permissions created successfully.']);
        } catch (\Exception $e) {
            Log::error('Role creation failed', ['error' => $e->getMessage()]);
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to create role: ' . $e->getMessage()]);
        }
    }

    public function editRole($roleId)
    {
        $role = Role::with('permissions')->findOrFail($roleId);
        $this->editMode = true;
        $this->editRoleId = $role->id;
        $this->newRoleName = $role->name;
        
        $this->initializePermissionsMatrix();
        foreach ($role->permissions as $perm) {
            $this->selectedPermissions[$perm->name] = true;
        }
    }

    private function initializePermissionsMatrix()
    {
        $modules = [
            'Transactions', 'Customers', 'Services', 'Payments', 'Invoices', 'Expenses', 'Employees', 'Tasks', 'Accounting', 'Administration', 'Documents'
        ];
        
        $permissionActions = ['view', 'view_own', 'create', 'edit', 'edit_own', 'delete', 'delete_own'];
        
        $this->selectedPermissions = [];
        foreach ($modules as $module) {
            foreach ($permissionActions as $action) {
                $this->selectedPermissions[$action . '-' . $module] = false;
            }
        }
    }

    public function toggleAllPermissions($enable = true)
    {
        foreach ($this->selectedPermissions as $key => $value) {
            $this->selectedPermissions[$key] = $enable;
        }
    }

    public function updateRole()
    {
        Log::info('Attempting to update role', ['id' => $this->editRoleId, 'name' => $this->newRoleName, 'permissions' => $this->selectedPermissions]);

        $this->validate([
            'newRoleName' => 'required|string|min:3|unique:roles,name,' . $this->editRoleId,
        ]);
        
        try {
            $role = Role::findOrFail($this->editRoleId);
            $role->name = $this->newRoleName;
            $role->save();

            $permissionsToSync = array_keys(array_filter($this->selectedPermissions));
            Log::info('Permissions to sync for role update', ['role' => $role->name, 'perms' => $permissionsToSync]);

            foreach ($permissionsToSync as $pName) {
                Permission::firstOrCreate(['name' => $pName, 'guard_name' => 'web']);
            }
            
            $role->syncPermissions($permissionsToSync);

            $this->cancelEdit();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Role updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Role update failed', ['error' => $e->getMessage()]);
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to update role: ' . $e->getMessage()]);
        }
    }

    public function cancelEdit()
    {
        $this->reset(['newRoleName', 'selectedPermissions', 'editMode', 'editRoleId']);
    }

    public function deleteRole($roleId)
    {
        $role = Role::findOrFail($roleId);
        $role->delete();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Role deleted successfully.']);
    }

    // Assign Role to User - Removed until User model integration refined
    /* 
    public function toggleRoleAssignment($userId, $roleName)
    {
        $user = \App\Models\User::findOrFail($userId);
        if ($user->hasRole($roleName)) {
            $user->removeRole($roleName);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Role unassigned.']);
        } else {
            $user->assignRole($roleName);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Role assigned.']);
        }
    }
    */

    public function render()
    {
        $roles = Role::with('permissions')->get();

        $modules = [
            'Transactions', 'Customers', 'Services', 'Payments', 'Invoices', 'Expenses', 'Employees', 'Tasks', 'Accounting', 'Administration', 'Documents'
        ];
        
        $permissionActions = [
            ['suffix' => 'view', 'label' => 'View All'],
            ['suffix' => 'view_own', 'label' => 'View Own'],
            ['suffix' => 'create', 'label' => 'Create'],
            ['suffix' => 'edit', 'label' => 'Edit All'],
            ['suffix' => 'edit_own', 'label' => 'Edit Own'],
            ['suffix' => 'delete', 'label' => 'Delete All'],
            ['suffix' => 'delete_own', 'label' => 'Delete Own'],
        ];

        return view('livewire.admin.role-manager', [
            'roles' => $roles,
            'modules' => $modules,
            'permissionActions' => $permissionActions
        ])->layout('components.layouts.app');
    }
}
