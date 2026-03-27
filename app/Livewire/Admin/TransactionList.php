<?php

namespace App\Livewire\Admin;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class TransactionList extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'date';
    public $sortDirection = 'desc';

    public $isCreating = false; // Kept for compatibility but we'll use it as boolean for modal state
    public $mode = 'create'; // 'create', 'edit', 'view'
    public $transaction_id;

    // Form Fields
    public $date;
    public $customer_id = '';
    public $company_name = '';
    public $service_id = '';
    public $reference_number = '';
    public $employee_name = '';
    public $amount = 0;
    public $discount = 0;
    public $service_charge = 0;
    public $total = 0;
    public $payment_method = 'Cash';

    // Search filters for custom dropdowns
    public $searchCustomer = '';
    public $searchService = '';

    // Invoiced Warning Modal - No longer used for Blade modal, but kept for logic
    public $invoicedNumber = '';

    protected $queryString = ['search', 'sortBy', 'sortDirection'];

    protected function rules()
    {
        return [
            'date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'company_name' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'employee_name' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'service_charge' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:' . \App\Models\PaymentMode::where('is_active', true)->pluck('name')->implode(','),
        ];
    }

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function createTransaction()
    {
        $this->mode = 'create';
        $this->transaction_id = null;
        $this->resetValidation();
        $this->reset(['customer_id', 'company_name', 'service_id', 'employee_name', 'amount', 'discount', 'service_charge', 'total', 'searchCustomer', 'searchService', 'reference_number']);
        $this->date = now()->format('Y-m-d');
        $this->payment_method = 'Cash';
        $this->isCreating = true;
    }

    public function editTransaction($id)
    {
        $transaction = Transaction::findOrFail($id);
        if ($transaction->invoice_status === 'invoiced') {
            $this->dispatch('show-invoiced-warning', 
                invoiceNumber: $transaction->invoice->invoice_number ?? 'N/A'
            );
            return;
        }

        $this->mode = 'edit';
        $this->transaction_id = $id;
        $this->resetValidation();
        $this->loadTransactionData($id);
        $this->isCreating = true;
    }

    public function viewTransaction($id)
    {
        $this->mode = 'view';
        $this->transaction_id = $id;
        $this->resetValidation();
        $this->loadTransactionData($id);
        $this->isCreating = true;
    }

    private function loadTransactionData($id)
    {
        $txn = Transaction::with(['customer', 'service', 'user'])->findOrFail($id);
        $this->date = $txn->date->format('Y-m-d');
        $this->customer_id = $txn->customer_id;
        $this->company_name = $txn->company_name;
        $this->service_id = $txn->service_id;
        $this->employee_name = $txn->employee_name;
        $this->reference_number = $txn->reference_number;
        $this->payment_method = $txn->payment_method;
        
        // Since discount and service charge aren't in DB currently, we just infer amount
        // If we add those to DB later, populate them here.
        $service = $txn->service;
        if ($service && $txn->amount != $service->total_fee) {
            // we can't accurately split discount/service charge without columns, so we just set amount to the final one for edit
            $this->amount = $txn->amount;
            $this->discount = 0;
            $this->service_charge = 0;
        } else {
            $this->amount = $service ? $service->total_fee : $txn->amount;
            $this->discount = 0;
            $this->service_charge = 0;
        }
        
        $this->searchCustomer = $txn->customer ? $txn->customer->company_en : '';
        $this->searchService = $txn->service ? $txn->service->name : '';
        
        $this->calculateTotal();
    }

    public function confirmDelete($id)
    {
        $transaction = Transaction::with('invoice')->findOrFail($id);

        if ($transaction->invoice_status === 'invoiced') {
            $this->dispatch('show-invoiced-warning', 
                invoiceNumber: $transaction->invoice->invoice_number ?? 'N/A'
            );
        } else {
            $this->dispatch('confirm-delete-txn', id: $id);
        }
    }

    public function deleteTransaction($id)
    {
        Transaction::findOrFail($id)->delete();
        $this->dispatch('show-notification', message: 'Transaction deleted successfully!');
    }

    public function closeInvoicedWarning()
    {
        $this->showInvoicedWarning = false;
        $this->invoicedNumber = '';
    }

    public function cancelCreate()
    {
        $this->isCreating = false;
    }

    public function selectCustomer($id, $company_en)
    {
        $this->customer_id = $id;
        $customer = Customer::find($id);
        if ($customer) {
            $this->searchCustomer = $customer->company_en;
            $this->company_name = $customer->company_en;
        }
    }

    public function selectService($id)
    {
        $this->service_id = $id;
        $service = Service::find($id);
        if ($service) {
            $this->amount = $service->total_fee ?? 0;
            $this->calculateTotal();
            $this->searchService = $service->name;
        }
    }

    public function updatedDiscount()
    {
        if ($this->discount === '') $this->discount = 0;
        $this->calculateTotal();
    }

    public function updatedServiceCharge()
    {
        if ($this->service_charge === '') $this->service_charge = 0;
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $amt = (float)($this->amount ?: 0);
        $disc = (float)($this->discount ?: 0);
        $sc = (float)($this->service_charge ?: 0);
        
        $this->total = $amt - $disc + $sc;
    }

    public function saveTransaction()
    {
        $this->validate();

        $data = [
            'date' => $this->date,
            'customer_id' => $this->customer_id,
            'service_id' => $this->service_id,
            'company_name' => $this->company_name,
            'employee_name' => $this->employee_name,
            'reference_number' => $this->reference_number,
            'amount' => $this->total,
            'payment_method' => $this->payment_method,
        ];

        if ($this->mode === 'create') {
            Transaction::create($data);
            $this->dispatch('show-notification', message: 'Transaction created successfully!');
        } else if ($this->mode === 'edit') {
            Transaction::findOrFail($this->transaction_id)->update($data);
            $this->dispatch('show-notification', message: 'Transaction updated successfully!');
        }

        $this->isCreating = false;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function render()
    {
        $query = Transaction::with(['customer', 'service', 'user', 'invoice']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('customer', function ($cq) {
                    $cq->where('company_en', 'like', '%' . $this->search . '%')
                       ->orWhere('owner', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('service', function ($sq) {
                    $sq->where('name', 'like', '%' . $this->search . '%');
                })
                ->orWhere('employee_name', 'like', '%' . $this->search . '%')
                ->orWhere('company_name', 'like', '%' . $this->search . '%')
                ->orWhere('reference_number', 'like', '%' . $this->search . '%')
                ->orWhere('payment_method', 'like', '%' . $this->search . '%');
            });
        }

        $sortMap = [
            'date' => 'transactions.date',
            'customer' => 'customers.company_en',
            'company_name' => 'transactions.company_name',
            'employee_name' => 'transactions.employee_name',
            'service' => 'services.name',
            'reference_number' => 'transactions.reference_number',
            'amount' => 'transactions.amount',
            'payment_method' => 'transactions.payment_method',
            'status' => 'transactions.invoice_status',
        ];

        $sortColumn = $sortMap[$this->sortBy] ?? 'transactions.date';

        if ($this->sortBy === 'customer') {
            $query->leftJoin('customers', 'transactions.customer_id', '=', 'customers.id');
        } elseif ($this->sortBy === 'service') {
            $query->leftJoin('services', 'transactions.service_id', '=', 'services.id');
        }
        
        $query->select('transactions.*');

        $transactions = $query->orderBy($sortColumn, $this->sortDirection)
                             ->orderBy('transactions.id', 'desc')
                             ->paginate(15);
        $totalCount = Transaction::count();

        $customers = match(true) {
            strlen($this->searchCustomer) > 0 => Customer::where('company_en', 'like', '%' . $this->searchCustomer . '%')
                                                        ->orWhere('owner', 'like', '%' . $this->searchCustomer . '%')
                                                        ->take(10)->get(),
            default => Customer::take(10)->get()
        };

        $services = match(true) {
            strlen($this->searchService) > 0 => Service::where('name', 'like', '%' . $this->searchService . '%')
                                                      ->take(10)->get(),
            default => Service::take(10)->get()
        };

        return view('livewire.admin.transaction-list', compact('transactions', 'totalCount', 'customers', 'services'));
    }
}
