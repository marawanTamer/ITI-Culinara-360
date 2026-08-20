<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        if ($role === 'super_admin') return redirect()->route('admin.dashboard');
        if ($role === 'branch_manager') return redirect()->route('manager.dashboard');
        if ($role === 'cashier') return redirect()->route('cashier.pos');
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/chat', [\App\Http\Controllers\AdminController::class, 'chat'])->name('admin.chat');
    Route::get('/admin/forecast', [\App\Http\Controllers\AdminController::class, 'forecast'])->name('admin.forecast');
    Route::get('/admin/optimize', [\App\Http\Controllers\AdminController::class, 'optimize'])->name('admin.optimize');
    
    // Admin features
    Route::get('admin/branches/{branch}/menu', [\App\Http\Controllers\BranchController::class, 'menu'])->name('admin.branches.menu');
    Route::post('admin/branches/{branch}/menu', [\App\Http\Controllers\BranchController::class, 'updateMenu'])->name('admin.branches.menu.update');
    Route::resource('admin/branches', \App\Http\Controllers\BranchController::class, ['as' => 'admin']);
    Route::resource('admin/menu', \App\Http\Controllers\MenuController::class, ['as' => 'admin']);
    Route::resource('admin/inventory', \App\Http\Controllers\InventoryController::class, ['as' => 'admin']);
    Route::resource('admin/users', \App\Http\Controllers\UserController::class, ['as' => 'admin']);
    
    Route::get('admin/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('admin/reports/export', [\App\Http\Controllers\ReportController::class, 'export'])->name('admin.reports.export');
    
    Route::resource('admin/settings', \App\Http\Controllers\SettingController::class, ['as' => 'admin'])->only(['index', 'store']);
    Route::resource('admin/support', \App\Http\Controllers\SupportController::class, ['as' => 'admin'])->only(['index', 'store']);
    Route::get('admin/ai-assistant', [\App\Http\Controllers\AdminController::class, 'aiAssistant'])->name('admin.ai-assistant');
    
    // Admin orders management
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.status.update');
    // Admin expenses
    Route::resource('admin/expenses', \App\Http\Controllers\AdminExpenseController::class, ['as' => 'admin']);
    Route::patch('admin/expenses/{expense}/approve', [\App\Http\Controllers\AdminExpenseController::class, 'approve'])->name('admin.expenses.approve');
    Route::patch('admin/expenses/{expense}/reject', [\App\Http\Controllers\AdminExpenseController::class, 'reject'])->name('admin.expenses.reject');

    // Admin User Registrations
    Route::get('admin/registrations', [\App\Http\Controllers\AdminRegistrationController::class, 'index'])->name('admin.registrations.index');
    Route::patch('admin/registrations/{user}/approve', [\App\Http\Controllers\AdminRegistrationController::class, 'approve'])->name('admin.registrations.approve');
    Route::delete('admin/registrations/{user}/reject', [\App\Http\Controllers\AdminRegistrationController::class, 'reject'])->name('admin.registrations.reject');
});

Route::middleware(['auth', 'role:branch_manager'])->group(function () {
    Route::get('/manager/dashboard', [\App\Http\Controllers\ManagerController::class, 'index'])->name('manager.dashboard');
    Route::resource('manager/inventory', \App\Http\Controllers\ManagerInventoryController::class, ['as' => 'manager']);
    Route::resource('manager/orders', \App\Http\Controllers\ManagerOrderController::class, ['as' => 'manager']);
    Route::resource('manager/expenses', \App\Http\Controllers\ManagerExpenseController::class, ['as' => 'manager']);
});

Route::middleware(['auth', 'role:cashier'])->group(function () {
    Route::get('/pos', [\App\Http\Controllers\CashierController::class, 'index'])->name('cashier.pos');
    Route::post('/pos/order', [\App\Http\Controllers\CashierController::class, 'store'])->name('cashier.order.store');
    Route::post('/pos/chat', [\App\Http\Controllers\CashierController::class, 'chat'])->name('cashier.chat');
    Route::post('/pos/verify-promo', [\App\Http\Controllers\CashierController::class, 'verifyPromo'])->name('cashier.promo.verify');
    Route::post('/pos/switch-branch', [\App\Http\Controllers\CashierController::class, 'switchBranch'])->name('cashier.branch.switch');
    Route::post('/pos/checkout-table', [\App\Http\Controllers\CashierController::class, 'checkoutTable'])->name('cashier.table.checkout');
    Route::post('/pos/orders/{id}/cancel', [\App\Http\Controllers\CashierController::class, 'cancelOrder'])->name('cashier.order.cancel');
    Route::post('/pos/notifications/{id}/read', [\App\Http\Controllers\CashierController::class, 'markNotificationRead'])->name('cashier.notifications.read');
});

require __DIR__.'/auth.php';
