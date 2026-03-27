<?php

namespace App\Livewire\Admin;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $status = 'all';
    public $sortField = 'invoice_number';
    public $sortDirection = 'desc';

    // Create Modal State
    public $showModal = false;
    public $selectedCustomerId = '';
    public $selectedTransactions = [];
    public $invoiceDate = '';
    public $availableTransactions = [];

    // View Modal State
    public $showViewModal = false;
    public $viewingInvoice = null;

    // Edit Modal State
    public $showEditModal = false;
    public $editingInvoiceId = null;

    // Delete Modal State
    public $showDeleteModal = false;
    public $deletingInvoiceId = null;

    // Search Filter for Customer
    public $searchCustomer = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => 'all'],
    ];

    public function mount()
    {
        $this->invoiceDate = now()->format('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openModal()
    {
        $this->reset(['selectedCustomerId', 'selectedTransactions', 'availableTransactions', 'searchCustomer']);
        $this->invoiceDate = now()->format('Y-m-d');
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->showViewModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->reset(['viewingInvoice', 'editingInvoiceId', 'deletingInvoiceId', 'selectedTransactions', 'availableTransactions', 'selectedCustomerId', 'searchCustomer']);
    }

    public function selectCustomer($id, $name)
    {
        $this->selectedCustomerId = $id;
        $this->searchCustomer = $name;
        
        $this->availableTransactions = Transaction::where('customer_id', $id)
            ->where('invoice_status', 'open')
            ->orderBy('date', 'desc')
            ->get();
        
        $this->selectedTransactions = [];
    }

    public function confirmDelete($id)
    {
        $this->deletingInvoiceId = $id;
        $this->showDeleteModal = true;
    }

    public function openViewModal($id)
    {
        $this->viewingInvoice = Invoice::with(['customer', 'transactions.service'])->findOrFail($id);
        $this->showViewModal = true;
    }

    public function openEditModal($id)
    {
        $invoice = Invoice::with('transactions')->findOrFail($id);
        $this->editingInvoiceId = $id;
        $this->selectedCustomerId = $invoice->customer_id;
        $this->invoiceDate = $invoice->invoice_date->format('Y-m-d');
        
        // Combine already linked transactions with other available "open" transactions
        $linkedTxIds = $invoice->transactions->pluck('id')->toArray();
        $this->selectedTransactions = $linkedTxIds;

        $this->availableTransactions = Transaction::where('customer_id', $this->selectedCustomerId)
            ->where(function($query) use ($id) {
                $query->where('invoice_status', 'open')
                      ->orWhere('invoice_id', $id);
            })
            ->orderBy('date', 'desc')
            ->get();

        $this->showEditModal = true;
    }

    public function updatedSelectedCustomerId($value)
    {
        if ($value) {
            $this->availableTransactions = Transaction::where('customer_id', $value)
                ->where('invoice_status', 'open')
                ->orderBy('date', 'desc')
                ->get();
        } else {
            $this->availableTransactions = [];
        }
        $this->selectedTransactions = [];
    }

    public function createInvoice()
    {
        $this->validate([
            'selectedCustomerId' => 'required|exists:customers,id',
            'selectedTransactions' => 'required|array|min:1',
            'invoiceDate' => 'required|date',
        ]);

        $totalAmount = Transaction::whereIn('id', $this->selectedTransactions)->sum('amount');
        
        // Generate a unique invoice number
        $lastInvoice = Invoice::orderBy('id', 'desc')->first();
        $nextId = $lastInvoice ? $lastInvoice->id + 1 : 1;
        $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'customer_id' => $this->selectedCustomerId,
            'invoice_date' => $this->invoiceDate,
            'total_amount' => $totalAmount,
            'status' => 'Pending',
        ]);

        Transaction::whereIn('id', $this->selectedTransactions)->update([
            'invoice_id' => $invoice->id,
            'invoice_status' => 'invoiced'
        ]);

        $this->closeModal();
        session()->flash('message', "Invoice $invoiceNumber created successfully.");
        $this->resetPage();
    }

    public function updateInvoice()
    {
        $this->validate([
            'selectedTransactions' => 'required|array|min:1',
            'invoiceDate' => 'required|date',
        ]);

        $invoice = Invoice::findOrFail($this->editingInvoiceId);
        $totalAmount = Transaction::whereIn('id', $this->selectedTransactions)->sum('amount');

        // Reset all transactions previously linked to this invoice
        Transaction::where('invoice_id', $invoice->id)->update([
            'invoice_id' => null,
            'invoice_status' => 'open'
        ]);

        // Update invoice details
        $invoice->update([
            'invoice_date' => $this->invoiceDate,
            'total_amount' => $totalAmount,
        ]);

        // Link newly selected transactions
        Transaction::whereIn('id', $this->selectedTransactions)->update([
            'invoice_id' => $invoice->id,
            'invoice_status' => 'invoiced'
        ]);

        $this->syncInvoicePayments($invoice);

        $this->closeModal();
        session()->flash('message', "Invoice {$invoice->invoice_number} updated successfully.");
    }

    private function syncInvoicePayments($invoice)
    {
        $payments = $invoice->payments()->orderBy('invoice_payment.created_at', 'asc')->get();
        $totalPaid = 0;

        foreach ($payments as $payment) {
            $currentPivotAmount = $payment->pivot->amount;
            $needed = max(0, $invoice->total_amount - $totalPaid);
            
            if ($needed <= 0) {
                // If we don't need this payment anymore, detach it
                $invoice->payments()->detach($payment->id);
            } else {
                if ($currentPivotAmount > $needed) {
                    // Reduce the applied amount to match the new total
                    $invoice->payments()->updateExistingPivot($payment->id, ['amount' => $needed]);
                    $totalPaid += $needed;
                } else {
                    $totalPaid += $currentPivotAmount;
                }
            }
        }

        if ($invoice->total_amount == 0) {
            $invoice->status = 'Paid';
        } elseif ($totalPaid <= 0) {
            $invoice->status = 'Pending';
        } elseif ($totalPaid >= $invoice->total_amount) {
            $invoice->status = 'Paid';
        } else {
            $invoice->status = 'Partial Payment';
        }
        
        $invoice->save();
    }

    public function deleteInvoice($id)
    {
        $invoice = Invoice::findOrFail($id);
        
        // Unlink payments so they can be reused
        $invoice->payments()->detach();
        
        // Mark as Cancelled and unlink transactions (soft delete logic as requested)
        Transaction::where('invoice_id', $invoice->id)->update([
            'invoice_id' => null,
            'invoice_status' => 'open'
        ]);

        $invoice->update(['status' => 'Cancelled']);

        $this->closeModal();
        
        session()->flash('message', "Invoice {$invoice->invoice_number} has been cancelled and its transactions are now open.");
    }

    public function render()
    {
        $invoices = Invoice::with('customer')
            ->when($this->status !== 'all', function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('invoice_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('customer', function ($customerQuery) {
                          $customerQuery->where('company_en', 'like', '%' . $this->search . '%')
                                        ->orWhere('company_ar', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $customers = match(true) {
            strlen($this->searchCustomer) > 0 && !$this->selectedCustomerId => 
                Customer::where('company_en', 'like', '%' . $this->searchCustomer . '%')
                        ->orWhere('owner', 'like', '%' . $this->searchCustomer . '%')
                        ->take(10)->get(),
            default => Customer::take(10)->get()
        };

        return view('livewire.admin.invoice-management', [
            'invoices' => $invoices,
            'customers' => $customers,
        ])->layout('components.layouts.app');
    }
}
