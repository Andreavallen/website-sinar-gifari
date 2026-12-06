@extends('layouts.app')

@section('title', 'Katalog Produk - CV. Sinar Gifari')

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800">Beranda</a>
                <span>→</span>
                <span class="text-gray-900 font-medium">Semua Produk</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Semua Produk</h1>
            <p class="text-gray-600">{{ $products->total() }} produk tersedia untuk Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Sidebar Filter -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow sticky top-20 overflow-hidden">
                    <!-- Filter Header -->
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-lg font-bold text-gray-900">Filter & Cari</h2>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Cari Produk</label>
                            <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
                                <input type="text" name="search" placeholder="Ketik nama produk..." value="{{ request('search') }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                                    🔍
                                </button>
                            </form>
                        </div>

                        <!-- Category Filter -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <span>📁</span> Kategori
                            </h3>
                            <div class="space-y-2">
                                <a href="{{ route('products.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-50 transition {{ request('category') == '' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-700' }}">
                                    <span class="text-sm">Semua Kategori</span>
                                </a>
                                @foreach ($categories as $category)
                                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-50 transition {{ request('category') == $category->id ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-700' }}">
                                        <span class="text-sm">{{ $category->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sort -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <span>📊</span> Urutkan Berdasarkan
                            </h3>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="handleSort(this.value)">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <span>💰</span> Rentang Harga
                            </h3>
                            <div class="space-y-2">
                                <label class="flex items-center text-sm cursor-pointer">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                    <span class="ml-2 text-gray-700">Di bawah Rp 50.000</span>
                                </label>
                                <label class="flex items-center text-sm cursor-pointer">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                    <span class="ml-2 text-gray-700">Rp 50.000 - Rp 100.000</span>
                                </label>
                                <label class="flex items-center text-sm cursor-pointer">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                    <span class="ml-2 text-gray-700">Di atas Rp 100.000</span>
                                </label>
                            </div>
                        </div>

                        <!-- Reset Button -->
                        <div class="border-t border-gray-200 pt-6">
                            <a href="{{ route('products.index') }}" class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-center text-sm font-medium">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <!-- Products Count & View Options -->
                <div class="flex items-center justify-between mb-6 bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600">
                        Menampilkan <span class="font-bold text-gray-900">{{ $products->count() }}</span> dari <span class="font-bold text-gray-900">{{ $products->total() }}</span> produk
                    </p>
                    <div class="flex gap-2">
                        <button class="p-2 rounded-lg bg-white border border-gray-300 hover:bg-gray-100 transition">
                            <span>⊞ ⊞</span>
                        </button>
                        <button class="p-2 rounded-lg bg-blue-600 text-white border border-blue-600">
                            <span>⊞ ⊞ ⊞ ⊞</span>
                        </button>
                    </div>
                </div>

                @if ($products->count() > 0)
                    <!-- Products Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center items-center gap-2 py-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white p-12 rounded-lg text-center border border-gray-200">
                        <div class="text-5xl mb-4">📭</div>
                        <p class="text-gray-600 font-medium mb-2">Produk tidak ditemukan</p>
                        <p class="text-gray-500 text-sm mb-6">Coba ubah filter atau kata kunci pencarian Anda</p>
                        <a href="{{ route('products.index') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                            Lihat Semua Produk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function handleSort(sortValue) {
            const params = new URLSearchParams(window.location.search);
            params.set('sort', sortValue);
            window.location.href = window.location.pathname + '?' + params.toString();
        }
    </script>
@endsection
