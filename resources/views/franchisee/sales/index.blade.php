@extends('franchisee.layouts.app')

@section('title', 'Riwayat Penjualan')

@section('content')
    <h3 class="text-xl font-semibold mb-6 text-gray-800">Daftar Semua Transaksi Penjualan</h3>

    <div class="space-y-6">
        @forelse ($sales as $sale)
            <div class="p-4 border rounded-xl shadow-sm bg-white">
                <div class="flex justify-between items-center mb-2 border-b pb-2">
                    <p class="font-bold text-lg text-green-700">Penjualan #{{ $sale->id }}</p>
                    <p class="text-base font-semibold text-gray-800">
                        Total: Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                    </p>
                </div>
                
                <p class="text-sm text-gray-600 mb-3">Tanggal: {{ $sale->sale_date->format('d M Y H:i') }} | Item Terjual: {{ $sale->total_items }}</p>

                <div class="border-t pt-2">
                    <h4 class="font-medium text-gray-700 text-sm mb-1">Rincian Item:</h4>
                    <ul class="list-disc list-inside text-xs text-gray-600">
                        @foreach ($sale->items as $item)
                            <li>{{ $item->product->name ?? 'Produk Dihapus' }} ({{ $item->quantity }}x) @ Rp {{ number_format($item->price, 0, ',', '.') }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Belum ada riwayat penjualan yang tercatat dari POS.</p>
        @endforelse
    </div>
    
    <div class="mt-8">
        {{ $sales->links() }}
    </div>
@endsection