@extends('admin.layouts.app')

@section('title', 'Edit Franchisee: ' . $franchisee->name)

@section('content')
    <form action="{{ route('admin.franchisees.update', $franchisee) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Cabang</label>
            <input type="text" name="name" id="name" value="{{ old('name', $franchisee->name) }}" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div>
            <label for="location" class="block text-sm font-medium text-gray-700">Lokasi / Alamat</label>
            <input type="text" name="location" id="location" value="{{ old('location', $franchisee->location) }}" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
            @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $franchisee->phone) }}" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                Perbarui Franchisee
            </button>
            <a href="{{ route('admin.franchisees.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">Batal</a>
        </div>
    </form>
@endsection