<x-franchisee-layout>
    <x-slot name="header">Dashboard Cabang {{ Auth::user()->franchisee->name ?? '' }}</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-gray-500">Pendapatan Hari Ini</div>
            <div class="text-3xl font-bold text-green-600">
                Rp {{ number_format($dailyRevenue, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-gray-500">Pendapatan Bulan Ini</div>
            <div class="text-3xl font-bold text-blue-600">
                Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">Stok Bahan Baku</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($inventory as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->item_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold">{{ $item->stock }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->unit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($inventory->isEmpty())
            <p class="mt-4 text-gray-500">Belum ada stok bahan baku terdaftar.</p>
        @endif
    </div>
</x-franchisee-layout>