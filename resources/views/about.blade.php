@extends('layouts.app')

@section('title', 'Tentang CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800">Beranda</a>
            <span class="text-gray-600 mx-2">/</span>
            <span class="text-gray-600">Tentang</span>
        </nav>

        <!-- Tentang Toko -->
        <section class="mb-12">
            <h1 class="text-4xl font-bold mb-6">CV. Sinar Gifari</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-2xl font-bold mb-4">Tentang Kami</h2>
                    <p class="text-gray-700 mb-4">
                        CV. Sinar Gifari adalah sebuah usaha yang berkomitmen untuk menyediakan buku pelajaran, LKS, dan peralatan ATK berkualitas tinggi dengan harga yang kompetitif. Kami telah melayani kebutuhan pendidikan masyarakat Indonesia selama bertahun-tahun.
                    </p>
                    <p class="text-gray-700 mb-4">
                        Dengan sistem toko online modern, kami memudahkan pelanggan untuk berbelanja tanpa harus datang ke toko fisik. Kepuasan pelanggan adalah prioritas utama kami.
                    </p>
                </div>
                <div class="bg-gray-200 h-64 rounded flex items-center justify-center">
                    <svg class="w-32 h-32 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 12a6 6 0 11-12 0 6 6 0 0112 0z"></path></svg>
                </div>
            </div>
        </section>

        <!-- Produk yang Dijual -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Produk yang Kami Jual</h2>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="bg-blue-50 p-6 rounded text-center">
                    <div class="text-4xl mb-3">📕</div>
                    <h3 class="font-semibold">Buku Paket SD-SMA</h3>
                    <p class="text-sm text-gray-600 mt-2">Buku pelajaran lengkap dari tingkat SD hingga SMA/SMK</p>
                </div>
                <div class="bg-blue-50 p-6 rounded text-center">
                    <div class="text-4xl mb-3">✏️</div>
                    <h3 class="font-semibold">Buku LKS</h3>
                    <p class="text-sm text-gray-600 mt-2">Lembar Kerja Siswa untuk berbagai mata pelajaran</p>
                </div>
                <div class="bg-blue-50 p-6 rounded text-center">
                    <div class="text-4xl mb-3">📋</div>
                    <h3 class="font-semibold">Buku Raport</h3>
                    <p class="text-sm text-gray-600 mt-2">Buku raport untuk mencatat nilai dan prestasi siswa</p>
                </div>
                <div class="bg-blue-50 p-6 rounded text-center">
                    <div class="text-4xl mb-3">🖊️</div>
                    <h3 class="font-semibold">Peralatan ATK</h3>
                    <p class="text-sm text-gray-600 mt-2">Alat tulis kantor lengkap untuk kebutuhan sekolah dan kantor</p>
                </div>
                <div class="bg-blue-50 p-6 rounded text-center">
                    <div class="text-4xl mb-3">⚡</div>
                    <h3 class="font-semibold">Elektronik</h3>
                    <p class="text-sm text-gray-600 mt-2">Produk elektronik sederhana untuk mendukung belajar</p>
                </div>
            </div>
        </section>

        <!-- Kontak -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Hubungi Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="font-semibold text-lg mb-2">📞 Telepon</h3>
                    <p class="text-gray-700">(021) 1234-5678</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="font-semibold text-lg mb-2">📧 Email</h3>
                    <p class="text-gray-700">info@sinargifari.com</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="font-semibold text-lg mb-2">📍 Alamat</h3>
                    <p class="text-gray-700">Jakarta, Indonesia</p>
                </div>
            </div>
        </section>

        <!-- Visi & Misi -->
        <section>
            <h2 class="text-2xl font-bold mb-6">Visi & Misi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded">
                    <h3 class="text-xl font-bold mb-3">Visi</h3>
                    <p class="text-gray-700">
                        Menjadi toko online terpercaya dan terdepan dalam menyediakan kebutuhan pendidikan dan perlengkapan sekolah berkualitas dengan harga terjangkau bagi seluruh Indonesia.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded">
                    <h3 class="text-xl font-bold mb-3">Misi</h3>
                    <ul class="text-gray-700 space-y-2">
                        <li>✓ Menyediakan produk berkualitas dengan harga kompetitif</li>
                        <li>✓ Memberikan layanan pelanggan terbaik</li>
                        <li>✓ Mempercepat akses masyarakat terhadap kebutuhan pendidikan</li>
                        <li>✓ Terus berinovasi dalam melayani pelanggan</li>
                    </ul>
                </div>
            </div>
        </section>
    </div>
@endsection
