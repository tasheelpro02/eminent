<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::get('/dashboard', function () {
    $pendingTasks = \App\Models\Task::whereNotIn('status', ['Completed', 'Cancelled'])
        ->orderBy('due_date', 'asc')
        ->limit(10)
        ->get();
        
    $lastTransactions = \App\Models\Transaction::with(['customer', 'service'])
        ->orderBy('id', 'desc')
        ->limit(10)
        ->get();
        
    $lastInvoices = \App\Models\Invoice::with('customer')
        ->orderBy('id', 'desc')
        ->limit(10)
        ->get();

    // Graph Data: Last 7 days
    $days = [];
    $incomeData = [];
    $expenseData = [];
    $profitData = [];

    // Categories
    $categories = \App\Models\Service::select('category')->distinct()->pluck('category')->filter();
    $categoriesData = [];
    foreach($categories as $cat) {
        $categoriesData[$cat] = array_fill(0, 7, 0);
    }
    $categoriesData['Others'] = array_fill(0, 7, 0);

    for ($i = 6; $i >= 0; $i--) {
        $date = \Carbon\Carbon::today()->subDays($i);
        $days[] = $date->format('d M');
        $dateStr = $date->toDateString();
        
        $income = \App\Models\Payment::whereDate('payment_date', $dateStr)->sum('amount');
        $expense = \App\Models\Expense::whereDate('date', $dateStr)->sum('amount');
        
        $incomeData[] = (float)$income;
        $expenseData[] = (float)$expense;
        $profitData[] = (float)($income - $expense);
        
        $txns = \App\Models\Transaction::with('service')->whereDate('date', $dateStr)->get();
        $dayIndex = 6 - $i;
        foreach($txns as $txn) {
            $cat = $txn->service?->category ?: 'Others';
            if (!isset($categoriesData[$cat])) {
                $categoriesData[$cat] = array_fill(0, 7, 0);
            }
            $categoriesData[$cat][$dayIndex]++;
        }
    }

    return view('dashboard', compact(
        'pendingTasks', 
        'lastTransactions', 
        'lastInvoices',
        'days',
        'incomeData',
        'expenseData',
        'profitData',
        'categoriesData'
    ));
})->middleware('auth')->name('dashboard');

Route::get('/tasks', function () {
    return view('tasks');
})->middleware(['auth', 'permission:view-Tasks|view_own-Tasks'])->name('tasks');


Route::get('/services', function () {
    return view('services');
})->middleware(['auth', 'permission:view-Services|view_own-Services'])->name('services');

Route::get('/transactions', function () {
    return view('transactions');
})->middleware(['auth', 'permission:view-Transactions|view_own-Transactions'])->name('transactions');

Route::get('/customers', function () {
    return view('customers');
})->middleware(['auth', 'permission:view-Customers|view_own-Customers'])->name('customers');

Route::get('/customers/{customer}', function (\App\Models\Customer $customer) {
    return view('admin.customer-detail', compact('customer'));
})->middleware(['auth', 'permission:view-Customers|view_own-Customers'])->name('customers.show');

Route::get('/payments', function () {
    return view('payments');
})->middleware(['auth', 'permission:view-Payments|view_own-Payments'])->name('payments');
Route::get('/payments/{payment}/download', [App\Http\Controllers\PaymentController::class, 'download'])->middleware(['auth', 'permission:view-Payments|view_own-Payments'])->name('payments.download');

Route::get('/expenses', function () {
    return view('admin.expenses');
})->middleware(['auth', 'permission:view-Expenses|view_own-Expenses'])->name('expenses');

// Accounting
Route::get('/accounting/transactions', \App\Livewire\Admin\AccountLedger::class)->middleware(['auth', 'permission:view-Accounting|view_own-Accounting'])->name('accounting.transactions');
Route::get('/accounting/reports', \App\Livewire\Admin\FinancialReport::class)->middleware(['auth', 'permission:view-Accounting|view_own-Accounting'])->name('accounting.reports');
Route::get('/accounting/balances', \App\Livewire\Admin\AccountBalance::class)->middleware(['auth', 'permission:view-Accounting|view_own-Accounting'])->name('accounting.balances');
Route::get('/accounting/balances/{mode}', \App\Livewire\Admin\PaymentModeDetail::class)->middleware(['auth', 'permission:view-Accounting|view_own-Accounting'])->name('accounting.balances.detail');

Route::get('/invoices', \App\Livewire\Admin\InvoiceManagement::class)->middleware(['auth', 'permission:view-Invoices|view_own-Invoices'])->name('invoices');
Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\InvoiceController::class, 'download'])->middleware(['auth', 'permission:view-Invoices|view_own-Invoices'])->name('invoices.download');

// Admin
Route::get('/admin/company-profile', \App\Livewire\Admin\CompanyProfileManager::class)->middleware(['auth', 'permission:view-Administration|view_own-Administration'])->name('admin.company-profile');
Route::get('/admin/employees', \App\Livewire\Admin\EmployeeManager::class)->middleware(['auth', 'permission:view-Employees|view_own-Employees'])->name('admin.employees');
Route::get('/admin/roles', \App\Livewire\Admin\RoleManager::class)->middleware(['auth', 'permission:view-Administration|view_own-Administration'])->name('admin.roles');
Route::get('/admin/documents', \App\Livewire\Admin\DocumentManager::class)->middleware(['auth', 'permission:view-Documents|view_own-Documents'])->name('admin.documents');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
