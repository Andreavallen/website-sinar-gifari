@extends('layouts.app')

@section('title', 'Tambah Kategori - Admin')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Tambah Kategori Baru</h1>

        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Nama Kategori *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border rounded @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Gambar Kategori</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border rounded @error('image') border-red-500 @enderror">
                    @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                        Tambah Kategori
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-100 font-semibold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
