@extends('franchisee.layouts.app')

@section('title', 'Riwayat Order Stok Bahan Baku')

@section('content')
    <a href="{{ route('franchisee.orders.create') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg mb-6 shadow-md transition duration-150">
        + Buat Order Stok Baru
    </a>

    <div class="space-y-6">
        @forelse ($orders as $order)
            <div class="p-4 border rounded-xl shadow-sm {{ $order->status === 'Pending' ? 'bg-yellow-50 border-yellow-300' : ($order->status === 'Approved' ? 'bg-green-50 border-green-300' : 'bg-red-50 border-red-300') }}">
                <div class="flex justify-between items-center mb-2">
                    <p class="font-bold text-lg text-gray-800">Order #{{ $order->id }}</p>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $order->status === 'Pending' ? 'text-yellow-800 bg-yellow-200' : ($order->status === 'Approved' ? 'text-green-800 bg-green-200' : 'text-red-800 bg-red-200') }}">
                        {{ $order->status }}
                    </span>
                </div>
                
                <p class="text-sm text-gray-600">Total Biaya: Rp {{ number_format($order->total_cost, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-600">Tanggal Order: {{ $order->created_at->format('d M Y H:i') }}</p>
                
                <div class="mt-3">
                    <a href="{{ route('franchisee.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Lihat Detail Order</a>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Anda belum memiliki riwayat order stok.</p>
        @endforelse
    </div>
@endsection