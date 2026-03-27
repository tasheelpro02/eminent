<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Employee;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class EmployeeManager extends Component
{
    use WithFileUploads;

    public $search = '';
    
    // Form fields
    public $employeeId;
    public $name;
    public $designation;
    public $salary;
    public $eid_number;
    public $address;
    public $mobile;
    public $email;
    public $photo; // Uploaded photo
    public $passport_copy;
    public $eid_copy;
    public $mol_card;
    
    // Existing base64
    public $existing_photo;

    // Login capabilities
    public $allow_login = false;
    public $password = '';
    public $role_name = '';

    public $isEdit = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $this->employeeId,
            'eid_number' => 'required|string|min:5|unique:employees,eid_number,' . $this->employeeId,
            'mobile' => 'nullable|string|unique:employees,mobile,' . $this->employeeId,
            'photo' => 'nullable|image|max:2048', 
            'password' => $this->allow_login && !$this->isEdit ? 'required|min:6' : 'nullable|min:6',
            'role_name' => $this->allow_login ? 'required' : 'nullable',
        ];
    }

    public function mount()
    {
        \Log::emergency('EmployeeManager MOUNTED');
    }

    public function loadEmployees()
    {
        return Employee::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orWhere('designation', 'like', '%' . $this->search . '%')
            ->latest()
            ->get();
    }

    public function updatedSearch()
    {
        // This method is automatically called when $search property changes.
        // It will trigger a re-render, which in turn calls loadEmployees().
    }

    public function storeEmployee()
    {
        \Log::info('Employee store initiation', ['name' => $this->name]);
        
        try {
            $this->validate();

            if ($this->isEdit && !$this->photo && !$this->existing_photo) {
                // If editing and no new photo or existing photo, well it's nullable anyway based on rules, but let's be careful
            } else if (!$this->isEdit && !$this->photo) {
                $this->validate(['photo' => 'required|image|max:2048']);
            }

            $data = [
                'name' => $this->name,
                'designation' => $this->designation,
                'salary' => (float)($this->salary ?: 0),
                'eid_number' => $this->eid_number,
                'address' => $this->address,
                'mobile' => $this->mobile,
                'email' => $this->email,
            ];
            
            // Process attachments into Base64
            if ($this->photo) $data['photo'] = $this->fileToBase64($this->photo);
            if ($this->passport_copy) $data['passport_copy'] = $this->fileToBase64($this->passport_copy);
            if ($this->eid_copy) $data['eid_copy'] = $this->fileToBase64($this->eid_copy);
            if ($this->mol_card) $data['mol_card'] = $this->fileToBase64($this->mol_card);

            if ($this->isEdit && $this->employeeId) {
                $employee = Employee::findOrFail($this->employeeId);
                $employee->update($data);
                $msg = 'Employee profile updated successfully.';
            } else {
                $employee = Employee::create($data);
                $msg = 'New employee added successfully.';
            }
            
            // Handle User Creation / Updating
            if ($this->allow_login) {
                if ($employee->user_id) {
                    $user = User::find($employee->user_id);
                    $user->email = $employee->email;
                    $user->name = $employee->name;
                    if (!empty($this->password)) {
                        $user->password = Hash::make($this->password);
                    }
                    $user->save();
                    
                    if (!empty($this->role_name)) {
                        $user->syncRoles([$this->role_name]);
                    }
                } else {
                    $user = User::create([
                        'name' => $employee->name,
                        'email' => $employee->email,
                        'password' => Hash::make($this->password),
                    ]);
                    $user->assignRole($this->role_name);
                    
                    $employee->user_id = $user->id;
                    $employee->save();
                }
            } else {
                if ($employee->user_id) {
                    $user = User::find($employee->user_id);
                    if ($user) {
                        $user->syncRoles([]);
                        $user->delete();
                    }
                    $employee->user_id = null;
                    $employee->save();
                }
            }

            \Log::info('Employee stored successfully');

            $this->resetForm();
            
            $this->dispatch('swal', [
                'title' => 'Success!',
                'text' => $msg,
                'icon' => 'success'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', $e->errors());
            $this->dispatch('swal', [
                'title' => 'Validation Error',
                'text' => 'Please check: ' . implode(', ', array_keys($e->errors())),
                'icon' => 'error'
            ]);
        } catch (\Exception $e) {
            \Log::error('Employee store failure: ' . $e->getMessage());
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    private function fileToBase64($file)
    {
        if (!$file) return null;
        try {
            $data = file_get_contents($file->getRealPath());
            $type = $file->getMimeType();
            return 'data:' . $type . ';base64,' . base64_encode($data);
        } catch (\Exception $e) {
            \Log::error('File conversion failed: ' . $e->getMessage());
            return null;
        }
    }

    public function edit($id)
    {
        $employee = Employee::find($id);
        $this->employeeId = $id;
        $this->name = $employee->name;
        $this->designation = $employee->designation;
        $this->salary = $employee->salary;
        $this->eid_number = $employee->eid_number;
        $this->address = $employee->address;
        $this->mobile = $employee->mobile;
        $this->email = $employee->email;
        $this->existing_photo = $employee->photo;
        
        $this->allow_login = $employee->user_id ? true : false;
        if ($this->allow_login && $employee->user) {
            $role = $employee->user->roles->first();
            $this->role_name = $role ? $role->name : '';
        } else {
            $this->role_name = '';
        }
        $this->password = '';
        
        $this->isEdit = true;
    }

    public function delete($id)
    {
        Employee::destroy($id);
        $this->loadEmployees();
        $this->dispatch('swal', [
            'title' => 'Deleted',
            'text' => 'Employee record removed',
            'icon' => 'warning'
        ]);
    }

    public function resetForm()
    {
        $this->reset(['employeeId', 'name', 'designation', 'salary', 'eid_number', 'address', 'mobile', 'email', 'photo', 'passport_copy', 'eid_copy', 'mol_card', 'existing_photo', 'isEdit', 'allow_login', 'password', 'role_name']);
    }

    public function render()
    {
        \Log::emergency('EmployeeManager RENDERING');
        return view('livewire.admin.employee-manager', [
            'employees' => $this->loadEmployees(),
            'roles' => Role::all(),
        ])->layout('components.layouts.app');
    }
}
