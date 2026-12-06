@extends('layouts.app')

@section('title', $product->name . ' - CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm text-gray-600">
            <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800">Produk</a>
            <span class="mx-2">/</span>
            <a href="{{ route('categories.show', $product->category->slug) }}" class="text-blue-600 hover:text-blue-800">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $product->name }}</span>
        </nav>

        <!-- Product Detail Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Product Image Section -->
            <div class="md:col-span-1">
                <div class="bg-gray-100 rounded-lg overflow-hidden sticky top-24 shadow-lg">
                    <div class="h-80 flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-32 h-32 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                        @endif
                    </div>
                    <!-- Wishlist -->
                    <div class="p-4 border-t border-gray-200 flex gap-2">
                        <button class="flex-1 py-2 border border-red-500 text-red-600 rounded-lg hover:bg-red-50 transition font-medium flex items-center justify-center gap-2">
                            <span>♥</span> Wishlist
                        </button>
                        <button class="flex-1 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                            🔗 Share
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Info Section -->
            <div class="md:col-span-2">
                <!-- Category & Rating -->
                <div class="mb-4">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="text-xs font-bold px-3 py-1 bg-blue-100 text-blue-700 rounded-full">{{ $product->category->name }}</span>
                        <span class="text-xs text-gray-500">⭐ (48 Rating)</span>
                    </div>
                </div>

                <!-- Product Name -->
                <h1 class="text-3xl font-bold text-gray-900 mb-4 leading-tight">{{ $product->name }}</h1>

                <!-- Rating & Reviews -->
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                    <div class="flex text-yellow-400 text-xl">★★★★☆</div>
                    <span class="text-gray-600 text-sm">4.5 dari 5 (48 ulasan)</span>
                </div>

                <!-- Price Section -->
                <div class="mb-6 bg-blue-50 p-6 rounded-lg border border-blue-100">
                    <p class="text-gray-600 text-sm mb-2">Harga Spesial</p>
                    <div class="flex items-baseline gap-3">
                        <span class="text-4xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-lg line-through text-gray-500">Rp {{ number_format($product->price * 1.33, 0, ',', '.') }}</span>
                        <span class="text-sm font-bold text-red-600">-25% Hemat</span>
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="mb-6 p-4 rounded-lg border-2 @if($product->stock > 10) border-green-200 bg-green-50 @elseif($product->stock > 0) border-yellow-200 bg-yellow-50 @else border-red-200 bg-red-50 @endif">
                    @if ($product->stock > 10)
                        <p class="text-green-800 font-semibold">✓ Stok Tersedia ({{ $product->stock }} unit)</p>
                        <p class="text-green-700 text-sm">Gratis ongkos kirim untuk pembelian hari ini</p>
                    @elseif ($product->stock > 0)
                        <p class="text-yellow-800 font-semibold">⚠ Stok Terbatas ({{ $product->stock }} unit tersisa)</p>
                        <p class="text-yellow-700 text-sm">Pesan segera sebelum kehabisan!</p>
                    @else
                        <p class="text-red-800 font-semibold">✗ Produk Habis</p>
                        <p class="text-red-700 text-sm">Notifikasi ketersediaan dapat diaktifkan</p>
                    @endif
                </div>

                <!-- Add to Cart -->
                @auth
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-6">
                        @csrf
                        <div class="flex gap-4 items-end mb-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-900 mb-2">Jumlah Pembelian</label>
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button type="button" onclick="decreaseQty()" class="px-4 py-2 text-gray-600 hover:bg-gray-100">−</button>
                                    <input type="number" id="quantity" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="w-16 text-center border-0 focus:outline-none" readonly>
                                    <button type="button" onclick="increaseQty({{ $product->stock }})" class="px-4 py-2 text-gray-600 hover:bg-gray-100">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="submit" @disabled($product->stock <= 0) class="py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition font-bold text-lg disabled:from-gray-400 disabled:to-gray-500">
                                🛒 Tambah ke Keranjang
                            </button>
                            <button type="button" class="py-3 border-2 border-red-600 text-red-600 rounded-lg hover:bg-red-50 transition font-bold">
                                ♥ Beli Sekarang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg mb-6">
                        <p class="text-blue-900 font-medium mb-4">Silakan login untuk membeli produk ini</p>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('login') }}" class="py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-medium">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition text-center font-medium">
                                Daftar
                            </a>
                        </div>
                    </div>
                @endauth

                <!-- Description -->
                <div class="mb-6 p-6 bg-gray-50 rounded-lg">
                    <h3 class="font-bold text-gray-900 mb-3 text-lg">Deskripsi Produk</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">{{ $product->description }}</p>
                    
                    <!-- Specifications -->
                    @if ($product->specifications)
                        <h4 class="font-bold text-gray-900 mt-6 mb-3">Spesifikasi:</h4>
                        <pre class="bg-white p-4 rounded text-sm text-gray-600 overflow-auto border border-gray-200">{{ json_encode($product->specifications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    @endif
                </div>

                <!-- Shipping & Info -->
                <div class="grid grid-cols-3 gap-4">
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <div class="text-2xl mb-2">🚚</div>
                        <p class="text-sm font-medium text-gray-900">Pengiriman Cepat</p>
                        <p class="text-xs text-gray-600">1-3 hari kerja</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <div class="text-2xl mb-2">🛡️</div>
                        <p class="text-sm font-medium text-gray-900">Asli Terjamin</p>
                        <p class="text-xs text-gray-600">100% original</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <div class="text-2xl mb-2">↩️</div>
                        <p class="text-sm font-medium text-gray-900">Garansi Uang</p>
                        <p class="text-xs text-gray-600">Kembali 30 hari</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if ($relatedProducts->count() > 0)
            <section class="mt-16 pt-8 border-t border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Produk Terkait</h2>
                    <a href="{{ route('categories.show', $product->category->slug) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                        Lihat Semua →
                    </a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
        function increaseQty(max) {
            const qty = document.getElementById('quantity');
            if (parseInt(qty.value) < max) {
                qty.value = parseInt(qty.value) + 1;
            }
        }

        function decreaseQty() {
            const qty = document.getElementById('quantity');
            if (parseInt(qty.value) > 1) {
                qty.value = parseInt(qty.value) - 1;
            }
        }
    </script>
@endsection
