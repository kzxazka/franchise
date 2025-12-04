<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Franchise</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8; /* Background lebih cerah */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md">
        <div class="bg-white shadow-2xl rounded-2xl p-8 space-y-6 border-t-8 border-yellow-600">
            <h2 class="text-3xl font-bold text-center text-gray-800">Masuk ke Sistem</h2>
            
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded-lg shadow-sm">
                    <p class="text-sm font-medium">Gagal login. Mohon periksa email dan password.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-yellow-500 focus:border-yellow-500 transition duration-150">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" type="password" name="password" required
                           class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-yellow-500 focus:border-yellow-500 transition duration-150">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" type="checkbox" name="remember" class="h-4 w-4 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">Ingat Saya</label>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl shadow-lg text-base font-semibold text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 transform hover:scale-[1.01]">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-4">
                Belum punya akun cabang? 
                <a href="{{ route('register') }}" class="font-medium text-green-600 hover:text-green-700 transition duration-150">Daftar di sini</a>
            </p>

            
        </div>
    </div>
</body>
</html>