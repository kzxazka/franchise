<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Franchisee\DashboardFranchiseeController;
use App\Http\Controllers\Admin\FranchiseeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderApprovalController; // Import Controller Order Approval
use App\Http\Controllers\Franchisee\POSController;
use App\Http\Controllers\Franchisee\OrderController;
use App\Http\Controllers\Franchisee\SalesHistoryController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Public & Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'franchisee') return redirect()->route('franchisee.dashboard');
    }
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    // Login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    
    // Register
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});


/*
|--------------------------------------------------------------------------
| Protected Routes (Role-Based Access Control)
|--------------------------------------------------------------------------
*/

// Group Admin (role: admin)
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');
        
        // Data Master (CRUD)
        Route::resource('franchisees', FranchiseeController::class);
        Route::resource('products', ProductController::class);
        Route::resource('users', UserController::class);
        
        // Persetujuan Order Stok (CRUD Modul)
        Route::get('orders', [OrderApprovalController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/approve', [OrderApprovalController::class, 'approve'])->name('orders.approve');
        Route::patch('orders/{order}/reject', [OrderApprovalController::class, 'reject'])->name('orders.reject');

        // Pengelola Aplikasi Franchise (New Flow)
        Route::resource('applications', ApplicationController::class)->only(['index', 'show']); // <-- INI YANG MENDEFINISIKAN admin.applications.show

        Route::post('applications/{application}/approve', [ApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('applications/{application}/reject', [ApplicationController::class, 'reject'])->name('applications.reject');

        
    });

// Group Franchisee (role: franchisee)
Route::middleware(['auth', 'isFranchisee'])
    ->prefix('franchisee')
    ->name('franchisee.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardFranchiseeController::class, 'index'])->name('dashboard');
        
        // POS (Point of Sale)
        Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
        Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');

        // Order Stok Bahan Baku
        Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);

        // Riwayat Penjualan
        Route::get('/sales', [SalesHistoryController::class, 'index'])->name('sales.index');
    });