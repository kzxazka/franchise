@extends('franchisee.layouts.app')

@section('title', 'Detail Order #' . $order->id)

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-start border-b pb-4">
            <h3 class="text-2xl font-bold text-gray-800">Detail Order Stok</h3>
            <span class="px-4 py-1 text-base font-semibold rounded-full {{ $order->status === 'Pending' ? 'text-yellow-800 bg-yellow-200' : ($order->status === 'Approved' ? 'text-green-800 bg-green-200' : 'text-red-800 bg-red-200') }}">
                {{ $order->status }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
            <div>
                <p class="font-medium">Tanggal Order:</p>
                <p>{{ $order->created_at->format('d F Y H:i') }}</p>
            </div>
            <div>
                <p class="font-medium">Total Biaya:</p>
                <p class="font-bold text-lg text-green-700">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="border rounded-xl p-4 shadow-sm">
            <h4 class="font-bold text-lg mb-3">Item Order</h4>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuantitas (pcs)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Satuan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->item_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($item->quantity * $item->price_per_unit, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t">
            <a href="{{ route('franchisee.orders.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
                &larr; Kembali ke Riwayat Order
            </a>
        </div>
    </div>
@endsection