@extends('layouts.app')

@section('title', 'Kategori: ' . $category->name . ' - CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-2">{{ $category->name }}</h1>
        <p class="text-gray-600 mb-8">{{ $category->description }}</p>

        @if ($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="flex justify-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-gray-100 p-12 rounded text-center">
                <p class="text-gray-600">Tidak ada produk di kategori ini</p>
            </div>
        @endif
    </div>
@endsection
