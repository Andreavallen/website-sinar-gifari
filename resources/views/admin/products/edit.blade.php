@extends('layouts.app')

@section('title', 'Edit Produk - Admin')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Edit Produk</h1>

        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Kategori *</label>
                    <select name="category_id" required class="w-full px-4 py-2 border rounded @error('category_id') border-red-500 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Nama Produk *</label>
                    <input type="text" name="name" value="{{ $product->name }}" required class="w-full px-4 py-2 border rounded @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Deskripsi *</label>
                    <textarea name="description" rows="4" required class="w-full px-4 py-2 border rounded @error('description') border-red-500 @enderror">{{ $product->description }}</textarea>
                    @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Harga (Rp) *</label>
                        <input type="number" name="price" value="{{ $product->price }}" step="0.01" required class="w-full px-4 py-2 border rounded @error('price') border-red-500 @enderror">
                        @error('price') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Stok *</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full px-4 py-2 border rounded @error('stock') border-red-500 @enderror">
                        @error('stock') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Gambar Produk</label>
                    @if ($product->image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-w-xs rounded">
                            <p class="text-sm text-gray-600 mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border rounded @error('image') border-red-500 @enderror">
                    @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    <p class="text-sm text-gray-600 mt-1">Biarkan kosong jika tidak ingin mengubah gambar</p>
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm font-semibold">Produk Aktif</span>
                    </label>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-100 font-semibold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
