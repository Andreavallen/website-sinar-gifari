<!-- Navbar Gramedia Style -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <!-- Top Section: Logo, Search, Cart -->
    <div class="border-b border-gray-100">
        <div class="max-w-2xl mx-auto px-4 py-3">
            <div class="flex justify-between items-center gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center flex-shrink-0">
                    <div class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">
                        G
                    </div>
                    <div class="text-sm font-bold text-gray-800 ml-1">
                        <div>Sinar</div>
                        <div class="text-xs">Gifari</div>
                    </div>
                </a>

                <!-- Search Bar -->
                <div class="flex-1 hidden sm:block">
                    <form method="GET" action="{{ route('products.index') }}" class="relative">
                        <input type="text" name="search" placeholder="Cari Produk" 
                            class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-300 text-sm"
                            value="{{ request('search') }}">
                        <button type="submit" class="absolute right-3 top-3">
                            <svg class="w-5 h-5 text-gray-400 hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-3">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative flex items-center text-gray-600 hover:text-blue-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        @auth
                            @if (auth()->user()->cart?->items()->count() > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                    {{ auth()->user()->cart->items()->count() }}
                                </span>
                            @endif
                        @endauth
                    </a>

                    <!-- Auth Buttons -->
                    @auth
                        <!-- User Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center gap-2 px-3 py-2 text-gray-700 hover:text-blue-600 transition text-sm font-medium">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                            </button>
                            <div class="absolute right-0 mt-0 w-48 bg-white rounded-lg shadow-xl hidden group-hover:block py-2">
                                <a href="{{ route('users.profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 text-sm">Profil Saya</a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 text-sm">Pesanan Saya</a>
                                @if (auth()->user()->is_admin)
                                    <hr class="my-1">
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 text-sm font-medium text-blue-600">Panel Admin</a>
                                @endif
                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-blue-50 text-sm">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 font-medium hover:text-blue-600 transition text-sm">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition text-sm">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Categories -->
    <div class="bg-gradient-to-r from-gray-50 to-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center gap-6 overflow-x-auto py-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 whitespace-nowrap transition">Beranda</a>
                <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-blue-600 whitespace-nowrap transition">Kategori</a>
                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-blue-600 whitespace-nowrap transition">Semua Produk</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 whitespace-nowrap transition">Tentang Kami</a>
                <div class="text-gray-300">|</div>
                <span class="text-gray-500 whitespace-nowrap">🎁 Dapatkan diskon spesial untuk member baru</span>
            </div>
        </div>
    </div>
</nav>
