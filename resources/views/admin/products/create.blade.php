@extends('admin.layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Informasi Produk Baru</h3>
        
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Harga Jual (Rp)</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" required min="100" 
                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="3" 
                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('admin.products.index') }}" class="py-2 px-4 text-gray-600 hover:text-gray-900 border rounded-lg transition duration-150">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                Simpan Produk
            </button>
        </div>
    </form>
@endsection