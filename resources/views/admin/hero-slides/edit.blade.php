@extends('layouts.app')

@section('title', 'Edit Hero Slide - Admin')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-6">Edit Hero Slide</h1>

        <div class="bg-white p-6 rounded-lg shadow">
            <form action="{{ route('admin.hero-slides.update', $slide) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold mb-1">Judul *</label>
                    <input type="text" name="title" value="{{ old('title', $slide->title) }}" required
                        class="w-full px-4 py-2 border rounded @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Subjudul</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $slide->subtitle) }}"
                            class="w-full px-4 py-2 border rounded @error('subtitle') border-red-500 @enderror">
                        @error('subtitle')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Urutan Tampil</label>
                        <input type="number" name="position" value="{{ old('position', $slide->position) }}"
                            class="w-full px-4 py-2 border rounded @error('position') border-red-500 @enderror">
                        @error('position')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded @error('description') border-red-500 @enderror">{{ old('description', $slide->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Label Tombol</label>
                        <input type="text" name="cta_label" value="{{ old('cta_label', $slide->cta_label) }}"
                            class="w-full px-4 py-2 border rounded @error('cta_label') border-red-500 @enderror">
                        @error('cta_label')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Link Tombol</label>
                        <input type="url" name="cta_url" value="{{ old('cta_url', $slide->cta_url) }}"
                            class="w-full px-4 py-2 border rounded @error('cta_url') border-red-500 @enderror">
                        @error('cta_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Gunakan URL penuh, contoh: https://domain.com/produk</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Gambar Banner</label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full px-4 py-2 border rounded @error('image') border-red-500 @enderror mb-2">
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Maks 4MB. Format: JPG, PNG, GIF, WEBP.</p>
                    <div class="my-2 text-center text-gray-500">atau</div>
                    <input type="url" name="image_url" value="{{ old('image_url', $slide->image_url) }}" placeholder="Link gambar online (opsional)"
                        class="w-full px-4 py-2 border rounded @error('image_url') border-red-500 @enderror">
                    @error('image_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Isi salah satu: upload file <b>atau</b> link gambar online.</p>

                    @if ($slide->image_url)
                        <div class="mt-3">
                            <p class="text-sm text-gray-600 mb-2">Preview saat ini:</p>
                            <div class="w-full h-40 rounded overflow-hidden border bg-gray-50">
                                <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded"
                        {{ old('is_active', $slide->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm text-gray-700">Aktifkan slide ini</label>
                </div>

                <div class="flex gap-4 pt-2">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.hero-slides.index') }}"
                        class="border border-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-100 font-semibold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection


