@props(['product'])

<div class="bg-white rounded-lg shadow-sm hover:shadow-xl transition-all duration-300 group overflow-hidden">
    <!-- Product Image Container -->
    <div class="relative bg-gray-200 h-56 rounded-t-lg overflow-hidden">
        <!-- Image -->
        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                <svg class="w-20 h-20 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
            </div>
        @endif

        <!-- Discount Badge -->
        @if ($product->price > 0)
            <div class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                -25%
            </div>
        @endif

        <!-- Stock Status Badge -->
        <div class="absolute top-3 left-3">
            @if ($product->stock > 10)
                <span class="inline-block bg-green-500 text-white px-2 py-1 rounded text-xs font-semibold">STOK</span>
            @elseif ($product->stock > 0)
                <span class="inline-block bg-yellow-500 text-white px-2 py-1 rounded text-xs font-semibold">TERBATAS</span>
            @else
                <span class="inline-block bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">HABIS</span>
            @endif
        </div>

        <!-- Wishlist Button -->
        <button class="absolute bottom-3 right-3 w-10 h-10 bg-white rounded-full shadow-md hover:bg-red-500 hover:text-white transition-all flex items-center justify-center text-gray-400 hover:shadow-lg" title="Tambah ke Wishlist">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    </div>

    <!-- Product Info -->
    <div class="p-4">
        <!-- Category -->
        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">
            {{ $product->category->name }}
        </p>

        <!-- Product Name -->
        <h3 class="font-bold text-gray-900 text-sm line-clamp-2 mb-2 h-9">
            {{ $product->name }}
        </h3>

        <!-- Rating -->
        <div class="flex items-center gap-2 mb-3">
            <div class="flex text-yellow-400">
                <span>★</span><span>★</span><span>★</span><span>★</span><span class="text-gray-300">★</span>
            </div>
            <span class="text-xs text-gray-500">(48)</span>
        </div>

        <!-- Description -->
        <p class="text-gray-600 text-xs line-clamp-1 mb-3">{{ $product->description }}</p>

        <!-- Price Section -->
        <div class="mb-3 border-t pt-3">
            <div class="flex items-baseline gap-2 mb-1">
                <span class="text-2xl font-bold text-red-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="text-xs line-through text-gray-500">Rp {{ number_format($product->price * 1.33, 0, ',', '.') }}</span>
            </div>
            <p class="text-xs text-gray-500">{{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Produk Habis' }}</p>
        </div>

        <!-- Button -->
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white text-center py-2.5 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition shadow-sm text-sm">
            Lihat Detail
        </a>
    </div>
</div>
