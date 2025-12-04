@extends('admin.layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Total Omzet Global -->
        <div class="bg-indigo-100 p-6 rounded-xl shadow-md border-b-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-600">Total Omzet (YTD)</p>
            <p class="text-4xl font-extrabold text-indigo-800 mt-1">Rp 500 Juta</p>
        </div>

        <!-- Card 2: Jumlah Franchisee Aktif -->
        <div class="bg-green-100 p-6 rounded-xl shadow-md border-b-4 border-green-500">
            <p class="text-sm font-medium text-gray-600">Franchisee Aktif</p>
            <p class="text-4xl font-extrabold text-green-800 mt-1">15 Cabang</p>
        </div>

        <!-- Card 3: Order Stok Pending -->
        <div class="bg-yellow-100 p-6 rounded-xl shadow-md border-b-4 border-yellow-500">
            <p class="text-sm font-medium text-gray-600">Order Pending</p>
            <p class="text-4xl font-extrabold text-yellow-800 mt-1">5 Pesanan</p>
        </div>
    </div>
    
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Akses Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.franchisees.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Manajemen Franchisee
            </a>
            <a href="{{ route('admin.products.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Manajemen Produk
            </a>
            <a href="#" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Persetujuan Order
            </a>
        </div>
    </div>
@endsection