<footer class="bg-gradient-to-b from-gray-900 to-gray-950 text-gray-300 mt-12">
    <!-- Newsletter Section -->
    <div class="border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-xl font-bold text-white mb-2">Berlangganan Newsletter</h3>
                    <p class="text-gray-400 text-sm">Dapatkan update produk terbaru dan penawaran eksklusif</p>
                </div>
                <form class="flex gap-2">
                    <input type="email" placeholder="Masukkan email Anda" class="flex-1 px-4 py-3 bg-gray-800 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                        Berlangganan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-8 mb-8">
            <!-- Tentang Toko -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">G</div>
                    <div>
                        <div class="text-sm font-bold text-white">Sinar</div>
                        <div class="text-xs text-gray-400">Gifari</div>
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Toko online terpercaya dengan koleksi lengkap buku pelajaran, LKS, dan perlengkapan ATK berkualitas dengan harga terjangkau.
                </p>
                <div class="flex gap-3 mt-4">
                    <a href="#" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center text-blue-400 hover:bg-blue-600 hover:text-white transition">f</a>
                    <a href="#" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center text-blue-400 hover:bg-blue-600 hover:text-white transition">📷</a>
                    <a href="#" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center text-blue-400 hover:bg-blue-600 hover:text-white transition">𝕏</a>
                </div>
            </div>

            <!-- Kategori Produk -->
            <div>
                <h3 class="text-white font-bold mb-4 text-sm uppercase tracking-wide">Kategori</h3>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-blue-400 transition">Buku Paket</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Buku LKS</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Buku Raport</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Peralatan ATK</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Produk Elektronik</a></li>
                </ul>
            </div>

            <!-- Informasi -->
            <div>
                <h3 class="text-white font-bold mb-4 text-sm uppercase tracking-wide">Informasi</h3>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition">Tentang Kami</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-blue-400 transition">Semua Produk</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Cara Berbelanja</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Lacak Pesanan</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Blog</a></li>
                </ul>
            </div>

            <!-- Kebijakan -->
            <div>
                <h3 class="text-white font-bold mb-4 text-sm uppercase tracking-wide">Kebijakan</h3>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-blue-400 transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Kebijakan Pengembalian</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Kebijakan Pengiriman</a></li>
                </ul>
            </div>

            <!-- Hubungi Kami -->
            <div>
                <h3 class="text-white font-bold mb-4 text-sm uppercase tracking-wide">Hubungi Kami</h3>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li class="flex items-start gap-2">
                        <span>📞</span>
                        <span>(021) 1234-5678</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span>📧</span>
                        <span>info@sinargifari.com</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span>📍</span>
                        <span>Jakarta, Indonesia</span>
                    </li>
                </ul>
                <div class="mt-4">
                    <p class="text-xs text-gray-500 mb-2">Aplikasi Seluler:</p>
                    <div class="flex gap-2">
                        <a href="#" class="text-xs px-3 py-2 bg-gray-800 rounded hover:bg-gray-700 transition">App Store</a>
                        <a href="#" class="text-xs px-3 py-2 bg-gray-800 rounded hover:bg-gray-700 transition">Play Store</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <hr class="border-gray-800">

        <!-- Payment Methods & Bottom Info -->
        <div class="py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-xs text-gray-500 mb-3">METODE PEMBAYARAN</p>
                    <div class="flex flex-wrap gap-3">
                        <div class="w-12 h-8 bg-gray-800 rounded flex items-center justify-center text-xs font-bold">BCA</div>
                        <div class="w-12 h-8 bg-gray-800 rounded flex items-center justify-center text-xs font-bold">MANDIRI</div>
                        <div class="w-12 h-8 bg-gray-800 rounded flex items-center justify-center text-xs font-bold">BNI</div>
                        <div class="w-12 h-8 bg-gray-800 rounded flex items-center justify-center text-xs font-bold">OVO</div>
                        <div class="w-12 h-8 bg-gray-800 rounded flex items-center justify-center text-xs font-bold">GCash</div>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-3">KEAMANAN TOKO</p>
                    <div class="flex flex-wrap gap-3">
                        <div class="flex items-center gap-1 text-xs text-gray-400">
                            <span>🔒</span>
                            <span>SSL Encrypted</span>
                        </div>
                        <div class="flex items-center gap-1 text-xs text-gray-400">
                            <span>✓</span>
                            <span>Terverifikasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <hr class="border-gray-800">
        <div class="mt-8 pt-8 text-center text-gray-500 text-sm">
            <p>&copy; 2025 CV. Sinar Gifari. Semua hak dilindungi.</p>
            <p class="mt-2 text-xs">Dengan berbelanja di situs kami, Anda menyetujui Syarat & Ketentuan kami.</p>
        </div>
    </div>
</footer>
