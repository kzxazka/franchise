<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Franchise - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-green-700 text-white p-4 shadow-2xl">
            <h1 class="text-2xl font-bold mb-8 border-b border-green-600 pb-4">Cabang Pisang Tanduk</h1>
            <nav class="space-y-2">
                <a href="{{ route('franchisee.dashboard') }}" class="block p-2 rounded hover:bg-green-600 transition">Dashboard</a>
                <a href="{{ route('franchisee.pos.index') }}" class="block p-2 rounded hover:bg-green-600 transition">Point of Sale (POS)</a>
                <a href="{{ route('franchisee.orders.index') }}" class="block p-2 rounded hover:bg-green-600 transition">Order Stok Bahan Baku</a>
                <a href="{{ route('franchisee.sales.index') }}" class="block p-2 rounded hover:bg-green-600 transition">Riwayat Penjualan</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST" class="mt-8">
                @csrf
                <button type="submit" class="w-full p-2 bg-red-600 hover:bg-red-700 rounded transition font-semibold">Logout</button>
            </form>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8">
            <header class="mb-6 bg-white p-4 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold text-gray-800">@yield('title')</h2>
            </header>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-md" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-xl shadow-md">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>