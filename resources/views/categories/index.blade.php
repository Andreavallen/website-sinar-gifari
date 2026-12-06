@extends('layouts.app')

@section('title', 'Kategori Produk - CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Kategori Produk</h1>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition transform hover:scale-105">
                    <div class="text-4xl mb-3 text-center">📚</div>
                    <h3 class="font-semibold text-lg text-center mb-2">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-600 text-center line-clamp-2">{{ $category->description ?? 'Produk pilihan berkualitas' }}</p>
                    <p class="text-xs text-gray-500 text-center mt-3">{{ $category->products()->count() }} produk</p>
                </a>
            @endforeach
        </div>
    </div>
@endsection
