<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\PaymentMode;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Expense;
use Carbon\Carbon;

class AccountBalance extends Component
{
    public $dateFilter;
    public $modes = [];

    // Modal state
    public $showNewModeModal = false;
    public $newModeName = '';
    public $newModeInitial = 0;
    public $newModeIcon = 'fa-wallet';

    public $showEditModal = false;
    public $editingModeId = null;
    public $editingModeName = '';
    public $editInitialBalance = 0;

    public function mount()
    {
        $this->dateFilter = now()->format('Y-m-d');
    }

    public function updatedDateFilter()
    {
        $this->calculateBalances();
    }

    public function calculateBalances()
    {
        // Formula requested: Balance = Initial balance + Payments - Transaction - Expenses
        // Note: Transactions = Cash Out (typing center business model), Payments = Cash In.
        
        $paymentModes = PaymentMode::where('is_active', true)->get();
        $this->modes = [];

        foreach ($paymentModes as $mode) {
            $initial = (float) $mode->initial_balance;
            $name = $mode->name;

            // Optional Date Filter Cutoff
            $cutoff = $this->dateFilter ? Carbon::parse($this->dateFilter)->endOfDay() : null;

            // Payments (Cash In)
            $totalPayments = Payment::where('payment_method', $name)
                ->when($cutoff, fn($q) => $q->where('payment_date', '<=', $cutoff))
                ->sum('amount');

            // Transactions (Cash Out)
            $totalTransactions = Transaction::where('payment_method', $name)
                ->when($cutoff, fn($q) => $q->where('date', '<=', $cutoff))
                ->sum('amount');

            // Expenses (Cash Out)
            $totalExpenses = Expense::where('payment_mode', $name)
                ->when($cutoff, fn($q) => $q->where('date', '<=', $cutoff))
                ->sum('amount');

            $balance = $initial + $totalPayments - $totalTransactions - $totalExpenses;

            $this->modes[] = [
                'id' => $mode->id,
                'name' => $name,
                'initial' => $initial,
                'balance' => $balance,
                'icon' => $mode->icon
            ];
        }
    }

    public function getTotalAvailableProperty()
    {
        return collect($this->modes)->sum('balance');
    }

    // --- Modal Logic: Add New Mode ---
    public function openNewModeModal()
    {
        $this->newModeName = '';
        $this->newModeInitial = 0;
        $this->newModeIcon = 'fa-wallet';
        $this->showNewModeModal = true;
    }

    public function saveNewMode()
    {
        $this->validate([
            'newModeName' => 'required|string|unique:payment_modes,name',
            'newModeInitial' => 'required|numeric'
        ]);

        PaymentMode::create([
            'name' => trim($this->newModeName),
            'icon' => $this->newModeIcon,
            'initial_balance' => $this->newModeInitial,
            'is_active' => true,
        ]);

        $this->showNewModeModal = false;
        $this->calculateBalances();
        $this->dispatch('swal', [
            'title' => 'Success',
            'text' => 'Payment mode added successfully',
            'icon' => 'success'
        ]);
    }

    // --- Modal Logic: Edit Initial Balance ---
    public function openEditModal($id)
    {
        $mode = PaymentMode::find($id);
        if ($mode) {
            $this->editingModeId = $mode->id;
            $this->editingModeName = $mode->name;
            $this->editInitialBalance = $mode->initial_balance;
            $this->showEditModal = true;
        }
    }

    public function saveEditMode()
    {
        $this->validate([
            'editInitialBalance' => 'required|numeric'
        ]);

        $mode = PaymentMode::find($this->editingModeId);
        if ($mode) {
            $mode->initial_balance = $this->editInitialBalance;
            $mode->save();
        }

        $this->showEditModal = false;
        $this->calculateBalances();
        $this->dispatch('swal', [
            'title' => 'Updated',
            'text' => 'Initial balance updated',
            'icon' => 'success'
        ]);
    }

    public function deleteMode($id)
    {
        $mode = PaymentMode::find($id);
        if ($mode) {
            $name = $mode->name;

            // Check for any associations across the system
            $hasExpenses = Expense::where('payment_mode', $name)->exists();
            $hasPayments = Payment::where('payment_method', $name)->exists();
            $hasTransactions = Transaction::where('payment_method', $name)->exists();

            if ($hasExpenses || $hasPayments || $hasTransactions) {
                $this->dispatch('swal', [
                    'title' => 'Action Blocked',
                    'text' => 'This Payment Method has used before,Please delink the transactions before Delete the Payment Mode!!!',
                    'icon' => 'warning'
                ]);
                return;
            }

            // No associations found, safe to hard delete
            $mode->delete();
            
            $this->calculateBalances();
            $this->dispatch('swal', [
                'title' => 'Deleted',
                'text' => 'Payment mode removed successfully',
                'icon' => 'success'
            ]);
        }
    }

    public function resetDateFilter()
    {
        $this->dateFilter = null;
        $this->calculateBalances();
    }

    public function render()
    {
        // Re-calculate unconditionally on render to catch real-time backend edits 
        if (empty($this->modes)) {
            $this->calculateBalances();
        }

        return view('livewire.admin.account-balance')->layout('components.layouts.app');
    }
}
