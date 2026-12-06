@extends('layouts.app')

@section('title', 'Manajemen Kategori - Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold">Manajemen Kategori</h1>
            <a href="{{ route('admin.categories.create') }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 font-semibold">
                + Tambah Kategori
            </a>
        </div>

        @if ($categories->count() > 0)
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama Kategori</th>
                            <th class="px-4 py-2 text-left">Deskripsi</th>
                            <th class="px-4 py-2 text-left">Jumlah Produk</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr class="border-t">
                                <td class="px-4 py-2 font-semibold">{{ $category->name }}</td>
                                <td class="px-4 py-2">{{ Str::limit($category->description, 50) }}</td>
                                <td class="px-4 py-2">{{ $category->products()->count() }}</td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin?')" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-center mt-8">
                {{ $categories->links() }}
            </div>
        @else
            <div class="bg-gray-100 p-12 rounded text-center">
                <p class="text-gray-600 mb-6">Belum ada kategori</p>
                <a href="{{ route('admin.categories.create') }}" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 inline-block">
                    Tambah Kategori Pertama
                </a>
            </div>
        @endif
    </div>
@endsection
