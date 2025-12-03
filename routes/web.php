<?php

use Illuminate\Support\Facades\Route;

// Rute Publik
Route::get('/', function () {
    return view('welcome');
})->name('home'); // Pastikan ada rute 'home' untuk redirect

// Rute yang membutuhkan autentikasi
Route::middleware(['auth'])->group(function () {
    // Dashboard Default
    Route::get('/dashboard', function () {
        return 'Ini adalah dashboard dasar setelah login.';
    })->name('dashboard');

    // Rute untuk ADMIN (Membutuhkan auth DAN isAdmin)
    Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return 'Selamat datang di Dashboard Admin!';
        })->name('dashboard');
        Route::get('/users', function () {
            return 'Halaman manajemen produk dan user.';
        })->name('users');
    });

    // Rute untuk FRANCHISEE (Membutuhkan auth DAN isFranchisee)
    Route::middleware('isFranchisee')->prefix('franchisee')->name('franchisee.')->group(function () {
        Route::get('/dashboard', function () {
            return 'Selamat datang di Dashboard Cabang!';
        })->name('dashboard');
        Route::get('/pos', function () {
            return 'Halaman Point of Sale.';
        })->name('pos');
    });
});