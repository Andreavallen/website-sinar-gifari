@extends('layouts.app')

@section('title', 'Manajemen Produk - Admin')

@section('content')

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold">Manajemen Produk</h1>
            <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 font-semibold">
                + Tambah Produk
            </a>
        </div>

        <!-- Filter Kategori -->
        <div class="mb-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex items-center gap-2">
                <select name="category_id" class="border rounded px-3 py-2">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
            </form>
        </div>

        @if ($products->count() > 0)
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama Produk</th>
                            <th class="px-4 py-2 text-left">Kategori</th>
                            <th class="px-4 py-2 text-left">Harga</th>
                            <th class="px-4 py-2 text-left">Stok</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $product->name }}</td>
                                <td class="px-4 py-2">{{ $product->category->name }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">{{ $product->stock }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-3 py-1 rounded text-sm font-semibold {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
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
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-gray-100 p-12 rounded text-center">
                <p class="text-gray-600 mb-6">Belum ada produk</p>
                <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 inline-block">
                    Tambah Produk Pertama
                </a>
            </div>
        @endif
    </div>
@endsection
