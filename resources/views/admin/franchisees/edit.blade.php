@extends('admin.layouts.app')

@section('title', 'Edit Franchisee: ' . $franchisee->name)

@section('content')
    <form action="{{ route('admin.franchisees.update', $franchisee) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Edit Informasi Cabang</h3>

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Cabang</label>
            <input type="text" name="name" id="name" value="{{ old('name', $franchisee->name) }}" required 
                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div>
            <label for="location" class="block text-sm font-medium text-gray-700">Lokasi / Alamat</label>
            <input type="text" name="location" id="location" value="{{ old('location', $franchisee->location) }}" required 
                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $franchisee->phone) }}" 
                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('admin.franchisees.index') }}" class="py-2 px-4 text-gray-600 hover:text-gray-900 border rounded-lg transition duration-150">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                Perbarui Franchisee
            </button>
        </div>
    </form>
@endsection