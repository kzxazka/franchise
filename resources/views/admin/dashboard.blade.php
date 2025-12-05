@extends('admin.layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    <h3 class="text-2xl font-bold text-gray-800 mb-6">Overview Franchise</h3>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Omzet Bulan Ini -->
        <div class="bg-indigo-100 p-6 rounded-xl shadow-md border-b-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-600">Omzet Bulan Ini</p>
            <p class="text-3xl font-extrabold text-indigo-800 mt-1">
                Rp {{ number_format($stats['monthly_omzet'] ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <!-- Card 2: Total Franchisee -->
        <div class="bg-green-100 p-6 rounded-xl shadow-md border-b-4 border-green-500">
            <p class="text-sm font-medium text-gray-600">Total Franchisee</p>
            <p class="text-3xl font-extrabold text-green-800 mt-1">
                {{ $stats['total_franchisee'] ?? 0 }} Cabang
            </p>
        </div>

        <!-- Card 3: Order Pending -->
        <div class="bg-yellow-100 p-6 rounded-xl shadow-md border-b-4 border-yellow-500">
            <p class="text-sm font-medium text-gray-600">Order Stok Pending</p>
            <p class="text-3xl font-extrabold text-yellow-800 mt-1">
                {{ $stats['pending_orders'] ?? 0 }} Pesanan
            </p>
        </div>

        <!-- Card 4: Aplikasi Baru -->
        <div class="bg-red-100 p-6 rounded-xl shadow-md border-b-4 border-red-500">
            <p class="text-sm font-medium text-gray-600">Aplikasi Franchise Baru</p>
            <p class="text-3xl font-extrabold text-red-800 mt-1">
                {{ $stats['new_applications'] ?? 0 }} Aplikasi
            </p>
        </div>
    </div>
    
    <!-- NOTIFIKASI DAN AKSES CEPAT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Notifikasi Stok Rendah (Semua Cabang) -->
        <div>
            <h3 class="text-xl font-semibold mb-4 text-red-600">⚠️ Notifikasi Stok Rendah</h3>
            <div class="bg-white p-4 rounded-xl shadow-lg border border-red-200 h-72 overflow-y-auto">
                @forelse ($lowStockBranches as $inventory)
                    <div class="flex justify-between items-center p-3 border-b last:border-b-0">
                        <div>
                            <p class="font-medium text-gray-800">{{ $inventory->franchisee->name }}</p>
                            <p class="text-sm text-red-500">{{ $inventory->item_name }} (Batas Min: {{ \App\Models\InventoryBranch::LOW_STOCK_THRESHOLD }})</p>
                        </div>
                        <span class="font-bold text-red-600">{{ $inventory->stock }} {{ $inventory->unit }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 p-3 text-center">Semua cabang memiliki stok aman.</p>
                @endforelse
            </div>
        </div>

        <!-- Daftar Aplikasi Pending -->
        <div>
            <h3 class="text-xl font-semibold mb-4 text-indigo-600">Pendaftaran Franchise Baru</h3>
            <div class="bg-white p-4 rounded-xl shadow-lg border border-indigo-200 h-72 overflow-y-auto">
                @forelse ($pendingApplications as $app)
                    <div class="p-3 border-b last:border-b-0 flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-800">{{ $app->name }} ({{ $app->location_preference }})</p>
                            <p class="text-sm text-gray-500">Email: {{ $app->email }}</p>
                        </div>
                        <a href="{{ route('admin.applications.show', $app) }}" class="text-xs text-white bg-indigo-500 hover:bg-indigo-700 py-1 px-3 rounded-lg">Proses</a>
                    </div>
                @empty
                    <p class="text-gray-500 p-3 text-center">Tidak ada aplikasi baru yang menunggu.</p>
                @endforelse
            </div>
        </div>
        
    </div>
    
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4 border-t pt-4">Akses Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.franchisees.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Manajemen Franchisee
            </a>
            <a href="{{ route('admin.products.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Manajemen Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Persetujuan Order
            </a>
            <a href="{{ route('admin.applications.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Kelola Aplikasi Baru
            </a>
        </div>
    </div>
@endsection