@extends('admin.layouts.app')

@section('title', 'Detail Aplikasi: ' . $application->name)

@section('content')
    <h3 class="text-2xl font-bold text-gray-800 mb-6">Aplikasi dari {{ $application->name }}</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="space-y-3 p-4 bg-gray-50 rounded-lg">
            <p><span class="font-semibold">Email:</span> {{ $application->email }}</p>
            <p><span class="font-semibold">Telepon:</span> {{ $application->phone }}</p>
            <p><span class="font-semibold">Lokasi Preferensi:</span> {{ $application->location_preference }}</p>
            <p><span class="font-semibold">Diajukan Pada:</span> {{ $application->created_at->format('d M Y H:i') }}</p>
        </div>

        <div class="space-y-3 p-4 bg-gray-50 rounded-lg">
            <p><span class="font-semibold">Status Saat Ini:</span> 
                <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full 
                    {{ $application->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                       ($application->status === 'approved' ? 'bg-green-100 text-green-800' : 
                       'bg-red-100 text-red-800') }}">
                    {{ ucfirst($application->status) }}
                </span>
            </p>
            @if ($application->notes)
                <p><span class="font-semibold">Catatan Admin:</span> {{ $application->notes }}</p>
            @endif
        </div>
    </div>

    @if ($application->status === 'pending')
        <div class="mt-6 p-4 border-2 border-green-200 rounded-xl bg-green-50">
            <h4 class="font-bold text-lg mb-3 text-green-800">Proses Persetujuan</h4>
            
            <div class="flex space-x-4">
                <!-- FORM PERSETUJUAN -->
                <form action="{{ route('admin.applications.approve', $application) }}" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Apakah Anda yakin menyetujui aplikasi ini dan membuatkan akun? Password sementara akan dibuat otomatis.')"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">
                        ✓ Setujui & Buat Akun
                    </button>
                </form>

                <!-- FORM PENOLAKAN -->
                <button onclick="document.getElementById('reject-form-container').classList.toggle('hidden')" 
                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">
                    ✗ Tolak Aplikasi
                </button>
            </div>

            <!-- Formulir Penolakan (Hidden by default) -->
            <div id="reject-form-container" class="hidden mt-4 p-4 bg-white rounded-lg border">
                <form action="{{ route('admin.applications.reject', $application) }}" method="POST">
                    @csrf
                    <h5 class="font-semibold mb-2">Alasan Penolakan:</h5>
                    <textarea name="notes" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500" rows="3" placeholder="Sebutkan alasan penolakan secara detail..."></textarea>
                    @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    <button type="submit" class="mt-3 bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-lg text-sm">Konfirmasi Tolak</button>
                </form>
            </div>
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('admin.applications.index') }}" class="text-indigo-600 hover:text-indigo-800">&larr; Kembali ke Daftar Aplikasi</a>
    </div>
@endsection