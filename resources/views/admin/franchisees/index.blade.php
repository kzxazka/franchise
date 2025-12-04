@extends('admin.layouts.app')

@section('title', 'Daftar Franchisee')

@section('content')
    <a href="{{ route('admin.franchisees.create') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg mb-6 transition duration-150 shadow-md">
        + Tambah Franchisee Baru
    </a>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Cabang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($franchisees as $franchisee)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $franchisee->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $franchisee->location }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $franchisee->phone ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.franchisees.edit', $franchisee) }}" class="text-indigo-600 hover:text-indigo-900 mr-4 transition duration-150">Edit</a>
                            <form action="{{ route('admin.franchisees.destroy', $franchisee) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus franchisee ini? Semua user dan data terkait mungkin terpengaruh.')" class="text-red-600 hover:text-red-900 transition duration-150">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data franchisee yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection