@extends('layouts.app')

@section('title', 'Admin Dashboard - CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Users</h3>
                <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Produk</h3>
                <p class="text-3xl font-bold">{{ $totalProducts }}</p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Pesanan</h3>
                <p class="text-3xl font-bold">{{ $totalOrders }}</p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-gray-600 text-sm font-semibold mb-2">Total Revenue</h3>
                <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Management Links -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-bold mb-3">Manajemen Produk</h2>
                <p class="text-gray-600 mb-4">Kelola semua produk toko Anda</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.products.index') }}" class="block text-blue-600 hover:text-blue-800 font-semibold">Lihat Semua Produk →</a>
                    <a href="{{ route('admin.products.create') }}" class="block text-green-600 hover:text-green-800 font-semibold">+ Tambah Produk Baru</a>
                </div>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-bold mb-3">Manajemen Kategori</h2>
                <p class="text-gray-600 mb-4">Kelola kategori produk</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.categories.index') }}" class="block text-blue-600 hover:text-blue-800 font-semibold">Lihat Semua Kategori →</a>
                    <a href="{{ route('admin.categories.create') }}" class="block text-green-600 hover:text-green-800 font-semibold">+ Tambah Kategori Baru</a>
                </div>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-bold mb-3">Manajemen Pesanan</h2>
                <p class="text-gray-600 mb-4">Kelola semua pesanan pelanggan</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.orders.index') }}" class="block text-blue-600 hover:text-blue-800 font-semibold">Lihat Semua Pesanan →</a>
                </div>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-bold mb-3">Hero Banner</h2>
                <p class="text-gray-600 mb-4">Atur konten slider pada halaman utama</p>
                <div class="space-y-2">
                    <a href="{{ route('admin.hero-slides.index') }}" class="block text-blue-600 hover:text-blue-800 font-semibold">Kelola Slide →</a>
                    <a href="{{ route('admin.hero-slides.create') }}" class="block text-green-600 hover:text-green-800 font-semibold">+ Tambah Slide</a>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">Pesanan Terbaru</h2>
            @if ($recentOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Nomor Pesanan</th>
                                <th class="px-4 py-2 text-left">Pelanggan</th>
                                <th class="px-4 py-2 text-left">Total</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr class="border-t">
                                    <td class="px-4 py-2 font-semibold">{{ $order->order_number }}</td>
                                    <td class="px-4 py-2">{{ $order->user->name }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <span class="inline-block px-3 py-1 rounded text-sm font-semibold
                                            @if ($order->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif ($order->status == 'paid') bg-blue-100 text-blue-800
                                            @elseif ($order->status == 'shipped') bg-purple-100 text-purple-800
                                            @elseif ($order->status == 'delivered') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800
                                            @endif
                                        ">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-600">Belum ada pesanan</p>
            @endif
        </div>
    </div>
@endsection
