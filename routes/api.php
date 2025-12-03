<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rute API yang membutuhkan autentikasi
Route::middleware('auth:sanctum')->group(function () {
    // API yang hanya bisa diakses oleh Admin
    Route::middleware('isAdmin')->group(function () {
        Route::get('/admin/reports', function (Request $request) {
            return response()->json(['message' => 'Laporan Admin Global']);
        });
    });

    // API yang hanya bisa diakses oleh Franchisee
    Route::middleware('isFranchisee')->group(function () {
        Route::get('/franchisee/sales', function (Request $request) {
            return response()->json(['message' => 'Data Penjualan Cabang']);
        });
    });
});