<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-yellow-400 text-white p-4 shadow-2xl">
            <h1 class="text-2xl font-bold mb-8 border-b border-yellow-200 pb-4">Pisang Tanduk Admin</h1>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded hover:bg-yellow-200 transition">Dashboard</a>
                <a href="{{ route('admin.franchisees.index') }}" class="block p-2 rounded hover:bg-yellow-200 transition">Manajemen Franchisee</a>
                <a href="{{ route('admin.products.index') }}" class="block p-2 rounded hover:bg-yellow-200 transition">Manajemen Produk</a>
                <a href="{{ route('admin.orders.index') }}" class="block p-2 rounded hover:bg-yellow-200 transition">Persetujuan Order</a>
                <a href="{{ route('admin.applications.index') }}" class="block p-2 rounded hover:bg-yellow-200 transition">Kelola Aplikasi Baru</a>
                <a href="{{ route('admin.users.index') }}" class="block p-2 rounded hover:bg-yellow-200 transition">Manajemen User & Akun</a>
                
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