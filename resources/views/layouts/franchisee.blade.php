<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Franchisee Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    @include('layouts.navigation')

    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen fixed">
            <nav class="p-4">
                <a href="{{ route('franchisee.dashboard') }}" class="block p-2 hover:bg-gray-100 rounded">Dashboard</a>
                <a href="{{ route('franchisee.pos.index') }}" class="block p-2 hover:bg-gray-100 rounded">POS</a>
                <a href="{{ route('franchisee.orders.index') }}" class="block p-2 hover:bg-gray-100 rounded">Order Stok</a>
                <a href="{{ route('franchisee.sales.index') }}" class="block p-2 hover:bg-gray-100 rounded">Riwayat Penjualan</a>
            </nav>
        </aside>

        <div class="ml-64 flex-1 p-6">
            <header class="bg-white shadow-sm p-4 rounded-lg mb-6">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $header ?? 'Franchisee Panel' }}
                </h2>
            </header>

            <main>
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>