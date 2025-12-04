<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController; // Import Register Controller
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Franchisee\DashboardFranchiseeController;
use App\Http\Controllers\Admin\FranchiseeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Franchisee\POSController;
use App\Http\Controllers\Franchisee\OrderController;
use App\Http\Controllers\Franchisee\SalesHistoryController;

/*
|--------------------------------------------------------------------------
| Public & Home Routes
|--------------------------------------------------------------------------
| Menentukan halaman landing dan logika redirect awal.
*/

Route::get('/', function () {
    // Arahkan user yang sudah login ke dashboard yang sesuai
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        if ($user->isFranchisee()) return redirect()->route('franchise.dashboard');
    }
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    
    // Register (Hanya untuk Franchisee baru)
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
        
        // Data Master
        Route::resource('franchisees', FranchiseeController::class);
        Route::resource('products', ProductController::class);
        
        // Nanti: Order Approval
        // Route::get('orders/approval', [...]); 
    });

// Group Franchisee (role: franchisee)
Route::middleware(['auth', 'isFranchisee'])
    ->prefix('franchise')
    ->name('franchise.')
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