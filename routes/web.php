<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SelfOrderController;

Route::get('/', function () {
    $categories = \App\Models\Category::has('products')
        ->with(['products' => function($query) {
        }])->get();

    return view('welcome', compact('categories'));
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Self Order Routes (Customer)
Route::name('self-order.')->prefix('order')->group(function () {
    Route::get('/', [SelfOrderController::class, 'index'])->name('index');
    Route::post('/info', [SelfOrderController::class, 'storeCustomerInfo'])->name('info.store');
    Route::get('/menu', [SelfOrderController::class, 'menu'])->name('menu');
    Route::post('/checkout', [SelfOrderController::class, 'checkout'])->name('checkout');
    Route::get('/payment/{order}', [SelfOrderController::class, 'payment'])->name('payment');
    Route::post('/payment/{order}/process', [SelfOrderController::class, 'processPayment'])->name('payment.process');
    Route::get('/success/{order}', [SelfOrderController::class, 'success'])->name('success');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Cafe Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\CafeProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [\App\Http\Controllers\Admin\CafeProfileController::class, 'update'])->name('profile.update');
    
    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['create', 'edit', 'show']);
    
    // Products
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['create', 'edit', 'show']);
    Route::patch('products/{product}/toggle', [\App\Http\Controllers\Admin\ProductController::class, 'toggleAvailability'])->name('products.toggle');
    
    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['create', 'edit', 'show']);
    
    // Expenses
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)->except(['create', 'show', 'edit']);
    
    // Orders
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');

    // Suppliers Management (Moved from Owner to Admin)
    Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class)->except(['show']);

    // Purchase Orders & Procurement (Moved from Owner to Admin)
    Route::resource('purchase-orders', \App\Http\Controllers\Admin\PurchaseOrderController::class);
    Route::patch('purchase-orders/{purchase_order}/status', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'updateStatus'])->name('purchase-orders.status');
});

// Cashier Routes
Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Cashier\DashboardController::class, 'index'])->name('dashboard');
    // Orders
    Route::get('/orders', [\App\Http\Controllers\Cashier\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [\App\Http\Controllers\Cashier\OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [\App\Http\Controllers\Cashier\OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [\App\Http\Controllers\Cashier\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\Cashier\OrderController::class, 'updateStatus'])->name('orders.status');
    // Products availability
    Route::get('/products', [\App\Http\Controllers\Cashier\ProductController::class, 'index'])->name('products.index');
    Route::patch('/products/{product}/toggle', [\App\Http\Controllers\Cashier\ProductController::class, 'toggle'])->name('products.toggle');
    // Sales Recap
    Route::get('/rekap', [\App\Http\Controllers\Cashier\SalesController::class, 'index'])->name('rekap.index');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');
    // Products & Pricing
    Route::get('/products', [\App\Http\Controllers\Owner\ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [\App\Http\Controllers\Owner\ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [\App\Http\Controllers\Owner\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [\App\Http\Controllers\Owner\ProductController::class, 'destroy'])->name('products.destroy');
    // Promos
    Route::get('/promos', [\App\Http\Controllers\Owner\PromoController::class, 'index'])->name('promos.index');
    Route::patch('/promos/{product}', [\App\Http\Controllers\Owner\PromoController::class, 'update'])->name('promos.update');
    // Reports
    Route::get('/reports', [\App\Http\Controllers\Owner\ReportController::class, 'index'])->name('reports.index');

    // Purchase Orders (Monitoring & Approval Only)
    Route::resource('purchase-orders', \App\Http\Controllers\Owner\PurchaseOrderController::class)->only(['index', 'show']);
    Route::patch('purchase-orders/{purchase_order}/status', [\App\Http\Controllers\Owner\PurchaseOrderController::class, 'updateStatus'])->name('purchase-orders.status');

    // Purchase Recap
    Route::get('purchase-recap', [\App\Http\Controllers\Owner\PurchaseRecapController::class, 'index'])->name('purchase-recap.index');

    // Financial Prints
    Route::get('financial/expenses', [\App\Http\Controllers\Owner\FinancialPrintController::class, 'expenses'])->name('financial.expenses');
    Route::get('financial/income', [\App\Http\Controllers\Owner\FinancialPrintController::class, 'income'])->name('financial.income');
    Route::get('financial/cashflow', [\App\Http\Controllers\Owner\FinancialPrintController::class, 'cashflow'])->name('financial.cashflow');

    // Financial Exports (Excel)
    Route::get('financial/expenses/export', [\App\Http\Controllers\Owner\FinancialPrintController::class, 'exportExpenses'])->name('financial.expenses.export');
    Route::get('financial/income/export', [\App\Http\Controllers\Owner\FinancialPrintController::class, 'exportIncome'])->name('financial.income.export');
    Route::get('financial/cashflow/export', [\App\Http\Controllers\Owner\FinancialPrintController::class, 'exportCashflow'])->name('financial.cashflow.export');
});