<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Customer;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $listeners = [
        'customerSaved' => '$refresh'
    ];

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function requestDelete($id)
    {
        $customer = Customer::withCount(['transactions', 'invoices', 'payments'])->find($id);
        
        if ($customer) {
            if ($customer->transactions_count > 0 || $customer->invoices_count > 0 || $customer->payments_count > 0) {
                $this->dispatch('notify', [
                    'message' => 'There are Transactions Under this Customer,Please Delete it First!!', 
                    'type' => 'error'
                ]);
                return;
            }

            $this->dispatch('open-delete-modal', id: $id);
        }
    }

    public function deleteCustomer($id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            $customer->delete();
            $this->dispatch('notify', ['message' => 'Customer deleted successfully!', 'type' => 'success']);
        }
    }

    public function render()
    {
        $query = Customer::orderBy($this->sortField, $this->sortDirection);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('company_en', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('mobile_number', 'like', '%' . $this->search . '%')
                  ->orWhere('emirates', 'like', '%' . $this->search . '%')
                  ->orWhere('mohre_number', 'like', '%' . $this->search . '%')
                  ->orWhere('license_number', 'like', '%' . $this->search . '%');
            });
        }

        $customers = $query->paginate(10);

        return view('livewire.admin.customer-list', [
            'customers' => $customers,
            'totalCount' => $this->search ? $customers->total() : Customer::count(),
            'isFiltered' => !empty($this->search)
        ]);
    }


}
