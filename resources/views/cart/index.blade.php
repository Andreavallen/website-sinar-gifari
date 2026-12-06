@extends('layouts.app')

@section('title', 'Keranjang Belanja - CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Keranjang Belanja</h1>

        @if ($cartItems->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="md:col-span-2">
                    <div class="bg-white rounded shadow overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left">Produk</th>
                                    <th class="px-4 py-2 text-left">Harga</th>
                                    <th class="px-4 py-2 text-left">Jumlah</th>
                                    <th class="px-4 py-2 text-left">Subtotal</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartItems as $item)
                                    <tr class="border-t">
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="bg-gray-200 w-16 h-16 rounded flex items-center justify-center overflow-hidden">
                                                    @if ($item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                                    <p class="text-sm text-gray-600">{{ $item->product->category->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-4">
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" min="1" max="{{ $item->product->stock }}" value="{{ $item->quantity }}" class="w-16 px-2 py-1 border rounded" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="px-4 py-4 font-semibold">Rp {{ number_format($item->getSubtotal(), 0, ',', '.') }}</td>
                                        <td class="px-4 py-4 text-center">
                                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="md:col-span-1">
                    <div class="bg-white p-6 rounded shadow sticky top-4">
                        <h2 class="text-xl font-bold mb-4">Ringkasan Pesanan</h2>

                        <div class="space-y-3 mb-6 pb-6 border-b">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($cart->getTotal(), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkir</span>
                                <span>Rp 0</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Diskon</span>
                                <span>Rp 0</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-lg font-bold">Total</span>
                            <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($cart->getTotal(), 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('orders.checkout') }}" class="block w-full bg-blue-600 text-white text-center py-3 rounded font-semibold hover:bg-blue-700 mb-3">
                            Lanjut ke Checkout
                        </a>

                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')" class="block w-full border border-gray-300 text-gray-700 py-2 rounded font-semibold hover:bg-gray-100">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-gray-100 p-12 rounded text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Keranjang Anda Kosong</h2>
                <p class="text-gray-600 mb-6">Mulai berbelanja untuk menambahkan produk ke keranjang</p>
                <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 inline-block">
                    Lihat Produk
                </a>
            </div>
        @endif
    </div>
@endsection
