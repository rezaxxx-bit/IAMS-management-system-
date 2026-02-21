<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- 1. IMPORT SEMUA CONTROLLER ---
// Kita gunakan aliasing 'as' agar nama class unik dan tidak bentrok
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\MaintenanceController;

// --- 2. AUTH ROUTES ---
Auth::routes(['register' => true]);

Route::get('/', function () {
    return redirect()->route('login');
});

// --- 3. PROTECTED ROUTES (HARUS LOGIN) ---
Route::middleware(['auth'])->group(function () {
    
    // DASHBOARD UTAMA (Mengarahkan ke Admin Dashboard)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // PROFILE & NOTIFICATIONS
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // --- 4. ADMIN ROUTES (Prefix: /admin/...) ---
    Route::prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Resources Utama
        Route::resource('users', UserController::class);
        Route::resource('assets', AssetController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('locations', LocationController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('maintenance', MaintenanceController::class);

        // DAFTAR CHECKOUT & TRANSAKSI (Gunakan class dari folder Staff/Manager)
        Route::get('/checkouts', [App\Http\Controllers\Staff\CheckoutController::class, 'index'])->name('checkouts.index');
        Route::get('/transactions', [App\Http\Controllers\Manager\TransactionController::class, 'index'])->name('transactions.index');

        // Laporan & Pengaturan
        Route::get('/reports/assets', [ReportController::class, 'assets'])->name('reports.assets');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // --- 5. STAFF & MANAGER TRANSACTIONS ---
    // Memanggil langsung dari folder masing-masing agar tidak terjadi error "Name already in use"
    Route::resource('checkouts', App\Http\Controllers\Staff\CheckoutController::class)->except(['index']);
    Route::resource('transactions', App\Http\Controllers\Manager\TransactionController::class)->except(['index']);
    Route::resource('purchase-orders', App\Http\Controllers\Manager\PurchaseOrderController::class);
});