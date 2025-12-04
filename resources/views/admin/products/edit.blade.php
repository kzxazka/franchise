@extends('admin.layouts.app')

@section('title', 'Edit Produk: ' . $product->name)

@section('content')
    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Harga Jual (Rp)</label>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required min="100" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">{{ old('description', $product->description) }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                Perbarui Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">Batal</a>
        </div>
    </form>
@endsection