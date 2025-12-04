@extends('admin.layouts.app')

@section('title', 'Persetujuan Order Stok')

@section('content')
    <h3 class="text-xl font-semibold mb-4">Daftar Order Stok Masuk</h3>

    <div class="space-y-6">
        @forelse ($orders as $order)
            <div class="p-4 border rounded-lg shadow-sm {{ $order->status === 'Pending' ? 'bg-yellow-50 border-yellow-300' : ($order->status === 'Approved' ? 'bg-green-50 border-green-300' : 'bg-red-50 border-red-300') }}">
                <div class="flex justify-between items-center mb-2">
                    <p class="font-bold text-lg">Order #{{ $order->id }} - {{ $order->franchisee->name }}</p>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $order->status === 'Pending' ? 'text-yellow-800 bg-yellow-200' : ($order->status === 'Approved' ? 'text-green-800 bg-green-200' : 'text-red-800 bg-red-200') }}">
                        {{ $order->status }}
                    </span>
                </div>
                
                <p class="text-sm text-gray-600">Total Biaya: Rp {{ number_format($order->total_cost, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-600">Tanggal Order: {{ $order->created_at->format('d M Y H:i') }}</p>

                <div class="mt-3 border-t pt-3">
                    <h4 class="font-medium text-gray-700 mb-2">Item yang Dipesan:</h4>
                    <ul class="list-disc list-inside text-sm text-gray-600">
                        @foreach ($order->items as $item)
                            <li>{{ $item->item_name }}: {{ $item->quantity }} pcs (@ Rp {{ number_format($item->price_per_unit, 0, ',', '.') }})</li>
                        @endforeach
                    </ul>
                </div>
                
                @if ($order->status === 'Pending')
                    <div class="mt-4 flex space-x-3">
                        <form action="{{ route('admin.orders.approve', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-1 px-3 rounded-lg text-sm transition">
                                Setujui (Approve)
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.orders.reject', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm('Yakin tolak order ini?')" class="bg-red-600 hover:bg-red-700 text-white py-1 px-3 rounded-lg text-sm transition">
                                Tolak (Reject)
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-gray-500">Tidak ada order stok yang masuk.</p>
        @endforelse
    </div>
@endsection