<?php

namespace App\Livewire\Admin;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Livewire\Component;
use Livewire\WithFileUploads;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ExpenseManager extends Component
{
    use WithFileUploads;

    public $expenses;
    public $categories;
    
    // Form fields
    public $expense_id;
    public $amount;
    public $category_id;
    public $payment_mode = 'Cash';
    public $date;
    public $remark;
    public $attachment; // For file upload
    public $existing_attachment; // For editing
    
    // New category field
    public $newCategoryName;
    
    // Filters
    public $search = '';
    public $filterCategory = 'ALL';
    public $filterPaymentMode = 'ALL';
    public $filterDateFrom;
    public $filterDateTo;

    // UI States
    public $editMode = false;
    public $previewImage = null;
    public $viewingExpense = null;

    public function mount()
    {
        $this->date = Carbon::now()->format('Y-m-d');
        $this->loadCategories();
    }

    public function loadCategories()
    {
        $this->categories = ExpenseCategory::orderBy('name')->get();
        if ($this->categories->count() > 0 && !$this->category_id) {
            $this->category_id = $this->categories->first()->id;
        }
    }

    public function addCategory()
    {
        $this->validate([
            'newCategoryName' => 'required|unique:expense_categories,name'
        ]);

        $category = ExpenseCategory::create(['name' => $this->newCategoryName]);
        $this->newCategoryName = '';
        $this->loadCategories();
        $this->category_id = $category->id;
        
        $this->dispatch('close-modal');
        $this->dispatch('notify', ['message' => 'Category added successfully!']);
    }

    public function processAttachment()
    {
        if ($this->attachment) {
            $this->validate([
                'attachment' => 'image|mimes:jpg,jpeg|max:2048' // Only JPG/JPEG
            ]);

            $path = $this->attachment->getRealPath();
            $data = file_get_contents($path);
            $base64 = 'data:image/' . $this->attachment->getClientOriginalExtension() . ';base64,' . base64_encode($data);
            return $base64;
        }
        return null;
    }

    public function addExpense()
    {
        $this->validate([
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:expense_categories,id',
            'payment_mode' => 'required|in:' . \App\Models\PaymentMode::where('is_active', true)->pluck('name')->implode(','),
            'date' => 'required|date',
        ]);

        $base64Image = $this->processAttachment();

        Expense::create([
            'amount' => $this->amount,
            'category_id' => $this->category_id,
            'payment_mode' => $this->payment_mode,
            'date' => $this->date,
            'remark' => $this->remark,
            'attachment' => $base64Image
        ]);

        $this->resetForm();
        $this->dispatch('notify', ['message' => 'Expense added successfully!']);
    }

    public function editExpense($id)
    {
        $expense = Expense::findOrFail($id);
        $this->expense_id = $expense->id;
        $this->amount = $expense->amount;
        $this->category_id = $expense->category_id;
        $this->payment_mode = $expense->payment_mode;
        $this->date = $expense->date->format('Y-m-d');
        $this->remark = $expense->remark;
        $this->existing_attachment = $expense->attachment;
        $this->editMode = true;
        
        // Scroll to top or form
        $this->dispatch('scroll-to-top');
    }

    public function updateExpense()
    {
        $this->validate([
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:expense_categories,id',
            'payment_mode' => 'required|in:' . \App\Models\PaymentMode::where('is_active', true)->pluck('name')->implode(','),
            'date' => 'required|date',
        ]);

        $expense = Expense::findOrFail($this->expense_id);
        
        $base64Image = $this->processAttachment();
        if (!$base64Image) {
            $base64Image = $this->existing_attachment;
        }

        $expense->update([
            'amount' => $this->amount,
            'category_id' => $this->category_id,
            'payment_mode' => $this->payment_mode,
            'date' => $this->date,
            'remark' => $this->remark,
            'attachment' => $base64Image
        ]);

        $this->resetForm();
        $this->dispatch('notify', ['message' => 'Expense updated successfully!']);
    }

    public function resetForm()
    {
        $this->reset(['amount', 'remark', 'attachment', 'expense_id', 'editMode', 'existing_attachment']);
        $this->date = Carbon::now()->format('Y-m-d');
        $this->loadCategories();
    }

    public function deleteExpense($id)
    {
        $expense = Expense::find($id);
        if ($expense) {
            $expense->delete();
            $this->dispatch('notify', ['message' => 'Expense deleted!']);
        }
    }

    public function clearFilters()
    {
        $this->reset(['search', 'filterCategory', 'filterPaymentMode', 'filterDateFrom', 'filterDateTo']);
    }

    public function showPreview($id)
    {
        $expense = Expense::findOrFail($id);
        $this->previewImage = $expense->attachment;
    }

    public function viewExpense($id)
    {
        $this->viewingExpense = Expense::with('category')->findOrFail($id);
    }

    public function closeView()
    {
        $this->viewingExpense = null;
    }

    public function getFilteredQuery()
    {
        $query = Expense::with('category');

        if ($this->search) {
            $query->where(function($q) {
                $searchLower = strtolower($this->search);
                $q->where('remark', 'like', '%' . $this->search . '%')
                  ->orWhere('payment_mode', 'like', '%' . $this->search . '%')
                  ->orWhereHas('category', function($cq) {
                      $cq->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->filterCategory !== 'ALL') {
            $query->where('category_id', $this->filterCategory);
        }

        if ($this->filterPaymentMode !== 'ALL') {
            $query->where('payment_mode', $this->filterPaymentMode);
        }

        if ($this->filterDateFrom) {
            $query->where('date', '>=', $this->filterDateFrom);
        }

        if ($this->filterDateTo) {
            $query->where('date', '<=', $this->filterDateTo);
        }

        return $query;
    }

    public function exportExcel()
    {
        $expenses = $this->getFilteredQuery()->orderBy('date', 'desc')->get();
        
        $filename = "expenses_export_" . now()->format('Y-m-d_H-i-s') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($expenses) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Category', 'Amount (AED)', 'Payment Mode', 'Remark']);

            foreach ($expenses as $exp) {
                fputcsv($file, [
                    $exp->date->format('Y-m-d'),
                    $exp->category->name,
                    number_format($exp->amount, 2),
                    $exp->payment_mode,
                    $exp->remark
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPDF()
    {
        $expenses = $this->getFilteredQuery()->orderBy('date', 'desc')->get();
        $total = $expenses->sum('amount');
        
        $pdf = Pdf::loadView('pdf.expenses_report', [
            'expenses' => $expenses,
            'total' => $total,
            'date' => now()->format('d/m/Y')
        ]);

        return response()->streamDownload(function() use($pdf) {
            echo $pdf->output();
        }, "expenses_report_" . now()->format('Y-m-d') . ".pdf");
    }

    public function render()
    {
        $this->expenses = $this->getFilteredQuery()->orderBy('date', 'desc')->get();
        $filteredTotal = $this->expenses->sum('amount');
        
        // Total for current month
        $monthlyTotal = Expense::whereMonth('date', Carbon::now()->month)
                               ->whereYear('date', Carbon::now()->year)
                               ->sum('amount');

        return view('livewire.admin.expense-manager', [
            'filteredTotal' => $filteredTotal,
            'monthlyTotal' => $monthlyTotal,
            'currentMonth' => Carbon::now()->format('F Y')
        ]);
    }
}
