@extends('franchisee.layouts.app')

@section('title', 'Dashboard Cabang')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Pendapatan Hari Ini -->
        <div class="bg-green-100 p-6 rounded-xl shadow-md border-b-4 border-green-600">
            <p class="text-sm font-medium text-gray-600">Pendapatan Hari Ini</p>
            <p class="text-4xl font-extrabold text-green-800 mt-1">
                Rp {{ number_format($stats['daily_revenue'] ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <!-- Card 2: Stok Utama -->
        <div class="bg-indigo-100 p-6 rounded-xl shadow-md border-b-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-600">Stok Utama (Pisang)</p>
            <p class="text-4xl font-extrabold text-indigo-800 mt-1">
                {{ $stats['stock_pisang'] ?? 0 }} pcs
            </p>
        </div>

        <!-- Card 3: Status Order Terakhir -->
        <div class="bg-yellow-100 p-6 rounded-xl shadow-md border-b-4 border-yellow-500">
            <p class="text-sm font-medium text-gray-600">Status Order Terakhir</p>
            <p class="text-xl font-extrabold text-yellow-800 mt-3">
                {{ $stats['last_order_status'] ?? 'N/A' }}
            </p>
        </div>
    </div>
    
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Operasi Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('franchise.pos.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Mulai POS Baru
            </a>
            <a href="{{ route('franchise.orders.create') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Ajukan Order Stok
            </a>
            <a href="{{ route('franchise.sales.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Riwayat Penjualan
            </a>
        </div>
    </div>
@endsection