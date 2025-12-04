<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pisang Tanduk - Investasi Franchise</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .hero {
            background-color: #FEEFAD; /* Warna pisang/kuning muda */
            background-image: linear-gradient(135deg, #FEEFAD 0%, #FFCC80 100%);
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <!-- Header / Navigation -->
        <header class="bg-white shadow-lg sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
                <h1 class="text-3xl font-extrabold text-yellow-700">
                    🍌 Pisang Tanduk Franchise
                </h1>

                <nav class="space-x-4">
                    @auth
                        <a href="{{ route('home') }}" class="text-gray-600 hover:text-green-700 font-semibold">
                            Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-semibold transition duration-150">
                            Login Sistem
                        </a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-full shadow-md transition duration-150">
                            Daftar Cabang
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <!-- Hero Section - Value Proposition -->
        <main class="flex-grow">
            <section class="hero py-20 md:py-32">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-6xl font-black text-yellow-900 mb-4 tracking-tighter">
                        RAIH CUAN DARI KRISPI PISANG TANDUK
                    </h2>
                    <p class="text-xl text-yellow-800 max-w-3xl mx-auto mb-8">
                        Bergabunglah dengan franchise makanan ringan paling diminati. Kami menyediakan sistem manajemen RAD yang efisien untuk melipatgandakan omset Anda!
                    </p>
                    <a href="#investment" class="bg-red-600 hover:bg-red-700 text-white text-xl font-bold py-4 px-10 rounded-xl shadow-2xl transition duration-300 transform hover:scale-105">
                        Lihat Rincian Investasi Sekarang
                    </a>
                </div>
            </section>

            <!-- Investment Summary Section -->
            <section id="investment" class="py-16 md:py-24 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h3 class="text-4xl font-bold text-center text-gray-800 mb-12">
                        Rincian Investasi Awal Franchise
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Card 1: Paket Hemat -->
                        <div class="p-8 bg-gray-50 rounded-2xl shadow-xl border-t-4 border-yellow-500">
                            <h4 class="text-2xl font-bold text-gray-700 mb-3">Paket Hemat (Standard)</h4>
                            <p class="text-lg text-red-500 font-extrabold mb-4">Mulai dari</p>
                            <p class="text-5xl font-black text-red-600 mb-6">
                                Rp 15 Juta
                            </p>
                            <ul class="space-y-2 text-gray-600 mb-8">
                                <li>✓ Booth Lipat Eksklusif</li>
                                <li>✓ Peralatan Masak Dasar Lengkap</li>
                                <li>✓ Stok Bahan Baku Awal</li>
                                <li>✓ Akses Sistem POS & Order Stok</li>
                            </ul>
                            <button class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-3 rounded-xl font-semibold shadow-md">
                                Pelajari Lebih Lanjut
                            </button>
                        </div>

                        <!-- Card 2: Paket Premium (Paling Direkomendasikan) -->
                        <div class="p-8 bg-indigo-50 rounded-2xl shadow-2xl border-t-4 border-indigo-600 transform scale-[1.05]">
                            <p class="text-xs font-bold text-white bg-red-600 px-3 py-1 rounded-full inline-block mb-3">BEST VALUE</p>
                            <h4 class="text-3xl font-bold text-indigo-700 mb-3">Paket Premium (Full Setup)</h4>
                            <p class="text-xl text-red-500 font-extrabold mb-4">Total Investasi</p>
                            <p class="text-6xl font-black text-indigo-800 mb-6">
                                Rp 25 Juta
                            </p>
                            <ul class="space-y-2 text-gray-700 mb-8 font-medium">
                                <li>✓ Booth Semi-Permanen Modern</li>
                                <li>✓ Semua Peralatan & Perlengkapan Lengkap</li>
                                <li>✓ Stok Bahan Baku B (3 Bulan)</li>
                                <li>✓ Pelatihan Karyawan & Marketing Kit Digital</li>
                                <li>✓ Akses Penuh Sistem SIM Franchise</li>
                            </ul>
                            <a href="{{ route('register') }}" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold shadow-lg transition">
                                Daftar & Mulai Sekarang
                            </a>
                        </div>

                        <!-- Card 3: Biaya Bulanan (Operasional) -->
                        <div class="p-8 bg-gray-50 rounded-2xl shadow-xl border-t-4 border-yellow-500">
                            <h4 class="text-2xl font-bold text-gray-700 mb-3">Biaya Operasional</h4>
                            <p class="text-lg text-gray-500 font-extrabold mb-4">Royalti & Manajemen</p>
                            <p class="text-4xl font-black text-gray-800 mb-6">
                                10%
                                <span class="text-lg font-normal text-gray-500">dari Omzet Bulanan</span>
                            </p>
                            <ul class="space-y-2 text-gray-600 mb-8">
                                <li>✓ Dukungan Teknis Penuh</li>
                                <li>✓ Pembaruan Sistem Otomatis</li>
                                <li>✓ Pembelian Stok Bahan Baku Terpusat</li>
                                <li>✓ Akses Analisis Data Global</li>
                            </ul>
                            <button class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-3 rounded-xl font-semibold shadow-md">
                                Konsultasi Gratis
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-16 bg-gray-900">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h3 class="text-4xl font-extrabold text-white mb-4">
                        Siap Membuka Cabang Anda Sendiri?
                    </h3>
                    <p class="text-lg text-gray-300 mb-8">
                        Proses pendaftaran cepat, didukung sistem manajemen modern.
                    </p>
                    <a href="{{ route('register') }}" class="bg-green-500 hover:bg-green-600 text-white text-xl font-bold py-4 px-12 rounded-full shadow-2xl transition duration-300 transform hover:scale-105">
                        DAFTAR SEKARANG
                    </a>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="text-center py-4 text-gray-600 text-sm border-t bg-white">
            &copy; 2025 Pisang Tanduk Franchise Management System. | <a href="{{ route('login') }}" class="text-indigo-500 hover:underline">Login Karyawan</a>
        </footer>
    </div>
</body>
</html>