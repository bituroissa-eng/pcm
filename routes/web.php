<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\HelpDeskController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Health check endpoint for monitoring
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

Route::get('/api/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

Route::get('/run-migrations-secure', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    return "Migrations completed: <br><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre>";
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Help Desk Ticket Submission (accessible by cashier, sales-man, manager)
    Route::get('/helpdesk/create', [HelpDeskController::class, 'create'])->name('helpdesk.create');
    Route::post('/helpdesk', [HelpDeskController::class, 'store'])->name('helpdesk.store');

    // Admin Routes
    Route::middleware(['role:super-admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::post('/category', [AdminController::class, 'storeCategory'])->name('category.store');
        Route::delete('/category/{id}', [AdminController::class, 'destroyCategory'])->name('category.destroy');
        Route::post('/user', [AdminController::class, 'storeUser'])->name('user.store');
        Route::patch('/user/{id}/toggle', [AdminController::class, 'toggleUserStatus'])->name('user.toggle');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/helpdesk/{id}/reply', [AdminController::class, 'replyTicket'])->name('helpdesk.reply');
    });

    // Admin Sidebar Redirects to Dashboard Tabs
    Route::middleware(['role:super-admin'])->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/admin/helpdesk', [AdminController::class, 'helpdesk'])->name('helpdesk.index');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
    });

    // Manager & Admin Shares
    Route::middleware(['role:super-admin|manager'])->group(function () {
        Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
        Route::get('/purchases', [App\Http\Controllers\ManagerController::class, 'purchaseIndex'])->name('purchases.index');
        Route::get('/product-categories', [App\Http\Controllers\ManagerController::class, 'productCategoryIndex'])->name('product-categories.index');
    });

    // Manager Routes
    Route::middleware(['role:super-admin|manager'])->prefix('manager')->name('manager.')->group(function () {
        // Manager product routes using ProductController
        Route::get('/product', [App\Http\Controllers\ProductController::class, 'create'])->name('product.create');
        Route::get('/product/{id}/edit', [App\Http\Controllers\ProductController::class, 'edit'])->name('product.edit');
        Route::post('/product', [App\Http\Controllers\ProductController::class, 'store'])->name('product.store');
        Route::put('/product/{id}', [App\Http\Controllers\ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/{id}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('product.destroy');
        Route::get('/product/template', [App\Http\Controllers\ProductController::class, 'downloadTemplate'])->name('product.template');
        Route::post('/product/import', [App\Http\Controllers\ProductController::class, 'importProducts'])->name('product.import');
        Route::post('/product/check-skus', [App\Http\Controllers\ProductController::class, 'checkImportSkus'])->name('product.check-skus');
        Route::get('/product/search', [App\Http\Controllers\ProductController::class, 'search'])->name('product.search');

        Route::post('/team', [ManagerController::class, 'storeTeamMember'])->name('team.store');
        Route::post('/user-category', [ManagerController::class, 'storeUserCategory'])->name('user-category.store');
        Route::patch('/category/{id}/role', [ManagerController::class, 'updateCategoryRole'])->name('category.role.update');
        Route::patch('/category/{id}/permissions', [ManagerController::class, 'updateCategoryPermissions'])->name('category.permissions.update');

        // Product Category management for managers
        Route::post('/category', [ManagerController::class, 'storeProductCategory'])->name('category.store');
        Route::delete('/category/{id}', [ManagerController::class, 'destroyProductCategory'])->name('category.destroy');

        Route::post('/purchase', [ManagerController::class, 'storePurchase'])->name('purchase.store');
        Route::get('/purchase/{id}/edit', [ManagerController::class, 'editPurchase'])->name('purchase.edit');
        Route::patch('/purchase/{id}', [ManagerController::class, 'updatePurchase'])->name('purchase.update');
        Route::delete('/purchase/{id}', [ManagerController::class, 'destroyPurchase'])->name('purchase.destroy');
    });

    // POS Routes (Accessible by Manager, Cashier, Sales-man)
    Route::middleware(['role:super-admin|manager|cashier|sales-man'])->prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [POSController::class, 'index'])->name('index');
        Route::get('/reports', [POSController::class, 'salesReport'])->name('reports');
        Route::post('/checkout', [POSController::class, 'checkout'])->name('checkout');
        Route::get('/receipt/{id}', [POSController::class, 'receipt'])->name('receipt');
    });
});

require __DIR__.'/auth.php';
