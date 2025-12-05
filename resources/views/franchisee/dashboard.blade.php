@extends('franchisee.layouts.app')

@section('title', 'Dashboard Cabang')

@section('content')
    
    {{-- Notifikasi Error Jika Cabang Belum Terhubung --}}
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-md">
            {{ session('error') }}
        </div>
    @endif

    {{-- Notifikasi Stok Rendah --}}
    @isset($lowStockItems)
        @if ($lowStockItems->count() > 0)
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-md">
                <p class="font-bold">⚠️ Perhatian Stok Rendah!</p>
                <p class="text-sm">Beberapa bahan baku Anda berada di bawah batas minimum ({{ \App\Models\InventoryBranch::LOW_STOCK_THRESHOLD }} pcs). Segera ajukan <a href="{{ route('franchisee.orders.create') }}" class="font-semibold underline">Order Stok</a>.</p>
                <ul class="list-disc list-inside text-xs mt-1">
                    @foreach ($lowStockItems as $item)
                        <li>{{ $item->item_name }}: Hanya tersisa {{ $item->stock }} {{ $item->unit }}.</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endisset

    <h3 class="text-2xl font-bold text-gray-800 mb-6">Omzet & Stok Cabang</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Pendapatan Hari Ini -->
        <div class="bg-green-100 p-6 rounded-xl shadow-md border-b-4 border-green-600">
            <p class="text-sm font-medium text-gray-600">Pendapatan Hari Ini</p>
            <p class="text-4xl font-extrabold text-green-800 mt-1">
                Rp {{ number_format($stats['daily_revenue'] ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <!-- Card 2: Stok Pisang Utama -->
        <div class="bg-indigo-100 p-6 rounded-xl shadow-md border-b-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-600">Stok Pisang Utama</p>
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
        <h3 class="text-xl font-semibold mb-4 border-t pt-4">Operasi Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('franchisee.pos.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Mulai POS Baru
            </a>
            <a href="{{ route('franchisee.orders.create') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Ajukan Order Stok
            </a>
            <a href="{{ route('franchisee.sales.index') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm border text-center font-medium">
                Riwayat Penjualan
            </a>
        </div>
    </div>

    {{-- Detail Stok Lebih Lanjut --}}
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4 border-t pt-4">Rincian Stok Bahan Baku</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Tersisa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($inventory as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $item->item_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->stock }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->unit }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($item->isLow())
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Rendah
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada data inventori cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection