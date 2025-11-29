<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirebaseFormController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StaffController;
use App\Http\Middleware\EnsureUserIsAdmin;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Firebase Realtime DB test form
Route::get('/firebase-form', [FirebaseFormController::class, 'index']);
Route::post('/firebase-form', [FirebaseFormController::class, 'submit'])->name('firebase.submit');

// Authentication
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login']);

//Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
//Route::post('/register', [AdminAuthController::class, 'register']);

Route::get('/forgot_password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot_password', [AdminAuthController::class, 'sendResetLink'])->name('password.send');

// Logout (GET – optional if you still use this)
Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Default home redirect
Route::redirect('/', '/login');

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Firebase Session)
|--------------------------------------------------------------------------
*/
Route::middleware(['firebase.auth'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/admin/top-sales-pdf', [DashboardController::class, 'exportTopSalesPdf'])
    ->name('admin.top.sales.pdf');


    // Services CRUD
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{id}', [ServiceController::class, 'show']);
    Route::put('/services/{id}', [ServiceController::class, 'update']);
    Route::delete('/services/{id}', [ServiceController::class, 'destroy']);
    Route::delete('/services/{serviceId}/images/{imageId}', [ServiceController::class, 'destroyCasketImage'])->name('services.casket.image.destroy');

    // Packages CRUD
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{id}', [PackageController::class, 'show'])->name('packages.show');
    Route::put('/packages/{id}', [PackageController::class, 'update'])->name('packages.update');
    Route::delete('/packages/{id}', [PackageController::class, 'destroy'])->name('packages.destroy');

    // Transactions
    Route::get('/transactions', [TransactionsController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/update/{id}', [TransactionsController::class, 'updateStatus'])->name('transactions.update');
    Route::post('/transactions/discount/{id}', [TransactionsController::class, 'discountStatus'])->name('transactions.discount');

    // // // Reports
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports');
    Route::get('/reports/pdf', [DashboardController::class, 'exportPdf'])->name('report.pdf');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    // In routes/web.php, inside the 'admin' middleware group is a good place

    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

    // Inventory CRUD
    // existing

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::post('/inventory/{id}/archive', [InventoryController::class, 'archive'])->name('inventory.archive');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::get('/inventory/search', [InventoryController::class, 'search'])->name('inventory.search');
    Route::get('/inventory/{id}/adjustments', [InventoryController::class, 'adjustments'])->name('inventory.adjustments');
// list archived items
    Route::get('/inventory/archived', [InventoryController::class, 'archivedIndex'])->name('inventory.archived');

    // restore an archived item
    Route::post('/inventory/{id}/restore', [InventoryController::class, 'restore'])->name('inventory.restore');


    //InventoryOrder
    Route::put('/orders/{orderId}/status', [OrderController::class, 'updateOrderStatus'])->name('orders.updateStatus');

    // Logout (POST version)
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');


    /*
    |--------------------------------------------------------------------------
    | ADMIN-ONLY ROUTES
    |--------------------------------------------------------------------------
    | All routes in this group are protected by BOTH the 'firebase.auth'
    | middleware and the new 'admin' middleware. Only your admin account
    | can access these pages.
    */
    Route::middleware([EnsureUserIsAdmin::class])->group(function () {

        // Users Management (Admin Only)
        Route::get('/users', [UsersController::class, 'index'])->name('users.index');
        Route::post('/users/{id}/status', [UsersController::class, 'updateStatus'])->name('users.updateStatus');

        // Staff Management (Admin Only)
        Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
        Route::post('/staff/{staff}/update-status', [StaffController::class, 'updateStatus'])->name('staff.updateStatus');

    }); // End of admin-only middleware group

}); // End of firebase.auth middleware group
