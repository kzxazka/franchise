<x-franchisee-layout>
    <x-slot name="header">Buat Order Stok Bahan Baku</x-slot>

    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <form action="{{ route('franchisee.orders.store') }}" method="POST">
            @csrf
            <table class="min-w-full divide-y divide-gray-200 mb-6">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item Bahan Baku</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Satuan (Pusat)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuantitas Order (pcs)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $item['name'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" name="order_items[{{ $loop->index }}][quantity]" value="0" min="0" class="w-24 form-input rounded-md shadow-sm" required>
                                <input type="hidden" name="order_items[{{ $loop->index }}][name]" value="{{ $item['name'] }}">
                                <input type="hidden" name="order_items[{{ $loop->index }}][price]" value="{{ $item['price'] }}">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow-md">
                Ajukan Order Stok
            </button>
        </form>
    </div>
</x-franchisee-layout>