<x-admin-layout>
    <x-slot name="header">Dashboard Admin</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-gray-500">Omzet Global (Total Penjualan)</div>
            <div class="text-3xl font-bold text-green-600">
                Rp {{ number_format($globalOmzet, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-gray-500">Royalti (10% Omzet Global)</div>
            <div class="text-3xl font-bold text-blue-600">
                Rp {{ number_format($royalty, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-gray-500">Order Stok Menunggu Persetujuan</div>
            <div class="text-3xl font-bold text-red-600">
                {{ $pendingOrders }}
            </div>
        </div>
    </div>
</x-admin-layout>