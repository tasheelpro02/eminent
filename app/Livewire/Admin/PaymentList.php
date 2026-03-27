<?php

namespace App\Livewire\Admin;

use App\Models\Payment;
use App\Models\Customer;
use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;

class PaymentList extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $sortBy = 'payment_date';
    public $sortDirection = 'desc';

    public $isCreating = false;
    public $mode = 'create';
    public $payment_id;

    // Form Fields
    public $payment_date;
    public $customer_id = '';
    public $selectedInvoices = []; // Array of invoice IDs
    public $amount = 0;
    public $payment_method = 'Cash';
    public $reference_number = '';
    public $note = '';
    public $status = 'Received';
    public $attachment; // For file upload
    public $attachment_base64; // For storage/preview
    public $existing_attachment; // For view mode

    // Search filters for custom dropdowns
    public $searchCustomer = '';

    protected $queryString = ['search', 'sortBy', 'sortDirection'];

    protected function rules()
    {
        return [
            'payment_date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'selectedInvoices' => 'nullable|array',
            'selectedInvoices.*' => 'exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:' . \App\Models\PaymentMode::where('is_active', true)->pluck('name')->implode(','),
            'reference_number' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'status' => 'required|in:Received,Pending,Void',
            'attachment' => 'nullable|image|mimes:jpg,jpeg|max:2048', // 2MB max
        ];
    }

    public function mount()
    {
        $this->payment_date = now()->format('Y-m-d');
    }

    public function createPayment()
    {
        $this->mode = 'create';
        $this->payment_id = null;
        $this->resetValidation();
        $this->reset(['customer_id', 'selectedInvoices', 'amount', 'payment_method', 'reference_number', 'note', 'status', 'searchCustomer', 'attachment', 'attachment_base64', 'existing_attachment']);
        $this->payment_date = now()->format('Y-m-d');
        $this->payment_method = 'Cash';
        $this->status = 'Received';
        $this->isCreating = true;
    }

    public function editPayment($id)
    {
        $this->mode = 'edit';
        $this->payment_id = $id;
        $this->resetValidation();
        $this->loadPaymentData($id);
        $this->isCreating = true;
    }

    public function viewPayment($id)
    {
        $this->mode = 'view';
        $this->payment_id = $id;
        $this->resetValidation();
        $this->loadPaymentData($id);
        $this->isCreating = true;
    }

    private function loadPaymentData($id)
    {
        $payment = Payment::with(['customer', 'invoices'])->findOrFail($id);
        $this->payment_date = $payment->payment_date->format('Y-m-d');
        $this->customer_id = $payment->customer_id;
        $this->selectedInvoices = $payment->invoices->pluck('id')->map(fn($id) => (string)$id)->toArray();
        $this->amount = $payment->amount;
        $this->payment_method = $payment->payment_method;
        $this->reference_number = $payment->reference_number;
        $this->note = $payment->note;
        $this->status = $payment->status;
        $this->existing_attachment = $payment->attachment;
        $this->attachment_base64 = $payment->attachment;
        $this->searchCustomer = $payment->customer ? $payment->customer->company_en : '';
    }

    public function updatedAttachment()
    {
        $this->validateOnly('attachment');
        
        $this->attachment_base64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($this->attachment->getRealPath()));
    }

    public function updatedSelectedInvoices()
    {
        $this->calculateAmountFromInvoices();
    }

    private function calculateAmountFromInvoices()
    {
        if (empty($this->selectedInvoices)) {
            $this->amount = 0;
            return;
        }

        $this->amount = Invoice::whereIn('id', $this->selectedInvoices)->get()->sum('remaining_balance');
    }

    public function deletePayment($id)
    {
        $payment = Payment::findOrFail($id);
        
        // Before deleting, find linked invoices to revert status if needed
        $invoiceIds = $payment->invoices->pluck('id');
        
        $payment->delete();

        // Optional: Re-calculate status of linked invoices after deletion
        foreach ($invoiceIds as $invId) {
            $this->updateInvoiceStatus($invId);
        }

        $this->dispatch('show-notification', message: 'Payment record deleted successfully!');
    }

    public function cancelCreate()
    {
        $this->isCreating = false;
    }

    public function selectCustomer($id, $company_en)
    {
        $this->customer_id = $id;
        $this->searchCustomer = $company_en;
        $this->selectedInvoices = []; // Reset selected invoices when customer changes
        $this->amount = 0;
    }

    public function savePayment()
    {
        $this->validate();

        DB::transaction(function() {
            $data = [
                'payment_date' => $this->payment_date,
                'customer_id' => $this->customer_id,
                'amount' => $this->amount,
                'payment_method' => $this->payment_method,
                'reference_number' => $this->reference_number,
                'note' => $this->note,
                'status' => $this->status,
                'attachment' => $this->attachment_base64,
            ];

            if ($this->mode === 'create') {
                $payment = Payment::create($data);
                $this->dispatch('show-notification', message: 'Payment recorded successfully!');
            } else {
                $payment = Payment::findOrFail($this->payment_id);
                $payment->update($data);
                $this->dispatch('show-notification', message: 'Payment updated successfully!');
            }

            // Prepare pivot data with distribution logic
            $pivotData = [];
            $remainingPaymentAmount = $this->amount;

            foreach ($this->selectedInvoices as $invId) {
                $invoice = Invoice::find($invId);
                $canTake = $invoice->remaining_balance;
                
                // If we have enough remaining in this payment to cover this invoice's balance
                if ($remainingPaymentAmount >= $canTake) {
                    $applied = $canTake;
                } else {
                    $applied = $remainingPaymentAmount;
                }
                
                $pivotData[$invId] = ['amount' => $applied];
                $remainingPaymentAmount -= $applied;
                
                if ($remainingPaymentAmount <= 0) break;
            }

            // Sync Invoices with pivot amounts
            $payment->invoices()->sync($pivotData);

            // Update Invoice Statuses
            foreach ($this->selectedInvoices as $invId) {
                $this->updateInvoiceStatus($invId);
            }
        });

        $this->isCreating = false;
    }

    private function updateInvoiceStatus($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $totalPaid = $invoice->payments()->where('payments.status', 'Received')->sum('invoice_payment.amount');
        
        if ($totalPaid <= 0) {
            $invoice->status = 'Pending';
        } elseif ($totalPaid >= $invoice->total_amount) {
            $invoice->status = 'Paid';
        } else {
            $invoice->status = 'Partial Payment';
        }
        
        $invoice->save();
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
        $query = Payment::with(['customer', 'invoices']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('customer', function ($cq) {
                    $cq->where('company_en', 'like', '%' . $this->search . '%')
                       ->orWhere('owner', 'like', '%' . $this->search . '%');
                })
                ->orWhere('reference_number', 'like', '%' . $this->search . '%')
                ->orWhere('payment_method', 'like', '%' . $this->search . '%');
            });
        }

        $sortMap = [
            'payment_date' => 'payments.payment_date',
            'customer' => 'customers.company_en',
            'amount' => 'payments.amount',
            'payment_method' => 'payments.payment_method',
            'status' => 'payments.status',
        ];

        $sortColumn = $sortMap[$this->sortBy] ?? 'payments.payment_date';

        if ($this->sortBy === 'customer') {
            $query->leftJoin('customers', 'payments.customer_id', '=', 'customers.id');
            $query->select('payments.*');
        }

        $payments = $query->orderBy($sortColumn, $this->sortDirection)->paginate(15);
        $totalReceived = Payment::where('status', 'Received')->sum('amount');

        $customers = match(true) {
            strlen($this->searchCustomer) > 0 => Customer::where('company_en', 'like', '%' . $this->searchCustomer . '%')
                                                        ->orWhere('owner', 'like', '%' . $this->searchCustomer . '%')
                                                        ->take(10)->get(),
            default => Customer::take(10)->get()
        };

        // Get invoices for the selected customer
        $invoices = $this->customer_id ? Invoice::where('customer_id', $this->customer_id)
                                          ->where('status', '!=', 'Cancelled')
                                          ->where(function($q) {
                                              $q->where('status', '!=', 'Paid');
                                              
                                              if ($this->mode !== 'create') {
                                                  $q->orWhereHas('payments', function($pq) {
                                                      $pq->where('payments.id', $this->payment_id);
                                                  });
                                              }
                                          })
                                          ->orderBy('invoice_date', 'desc')
                                          ->get() : [];

        return view('livewire.admin.payment-list', compact('payments', 'totalReceived', 'customers', 'invoices'))
               ->layout('components.layouts.app');
    }
}
