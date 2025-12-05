<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Pendaftaran Franchise</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-lg">
        <div class="bg-white shadow-xl rounded-2xl p-8 space-y-6 border-t-4 border-green-500">
            <h2 class="text-2xl font-bold text-center text-gray-800">Form Pengajuan Franchise Baru</h2>
            
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded-md">
                    <p class="text-sm font-medium">Terdapat kesalahan pada input Anda.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap Pemohon</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email (Kontak Utama)</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon (WA)</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <div>
                    <label for="location_preference" class="block text-sm font-medium text-gray-700">Preferensi Lokasi Cabang</label>
                    <input id="location_preference" type="text" name="location_preference" value="{{ old('location_preference') }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg shadow-md text-sm font-medium text-white bg-green-600 hover:bg-green-700 transition duration-150">
                    Ajukan Pendaftaran
                </button>
            </form>
            
            <p class="text-center text-sm text-gray-600 mt-4">
                Sudah menerima akun dari Admin? 
                <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>