@extends('layouts.app')

@section('title', 'Hero Banner - Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500 font-semibold uppercase tracking-wide">Halaman Home</p>
                <h1 class="text-3xl font-bold">Hero Banner</h1>
                <p class="text-gray-600">Kelola slide banner yang tampil di halaman utama.</p>
            </div>
            <a href="{{ route('admin.hero-slides.create') }}"
                class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                + Tambah Slide
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 text-left text-sm font-semibold text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Urutan</th>
                        <th class="px-4 py-3">Preview</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">CTA</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($slides as $slide)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-gray-700">{{ $slide->position }}</td>
                            <td class="px-4 py-3">
                                <div class="w-28 h-16 rounded overflow-hidden bg-gray-100 border">
                                    @if ($slide->image_url)
                                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                            Tidak ada gambar
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $slide->title }}</div>
                                <div class="text-sm text-gray-600">{{ $slide->subtitle }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                @if ($slide->cta_label)
                                    <div class="font-semibold">{{ $slide->cta_label }}</div>
                                    <div class="text-gray-500 truncate max-w-xs">{{ $slide->cta_url }}</div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($slide->is_active)
                                    <span class="inline-flex px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-full bg-gray-200 text-gray-700 text-xs font-semibold">Arsip</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Edit</a>
                                    <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Hapus slide ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada slide. Tambahkan slide pertama Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $slides->links() }}
        </div>
    </div>
@endsection


