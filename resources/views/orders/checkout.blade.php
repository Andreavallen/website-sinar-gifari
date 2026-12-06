@extends('layouts.app')

@section('title', 'Checkout - CV. Sinar Gifari')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Checkout</h1>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Form Pengiriman -->
                <div class="md:col-span-2">
                    <div class="bg-white p-6 rounded shadow mb-6">
                        <h2 class="text-xl font-bold mb-4">Data Pengiriman</h2>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                            <input type="text" value="{{ auth()->user()->name }}" readonly class="w-full px-4 py-2 border rounded bg-gray-100">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold mb-2">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" readonly class="w-full px-4 py-2 border rounded bg-gray-100">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold mb-2">Nomor Telepon *</label>
                            <input type="text" name="phone_number" value="{{ auth()->user()->phone }}" required class="w-full px-4 py-2 border rounded @error('phone_number') border-red-500 @enderror">
                            @error('phone_number') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold mb-2">Alamat Pengiriman *</label>
                            <textarea name="shipping_address" rows="3" required class="w-full px-4 py-2 border rounded @error('shipping_address') border-red-500 @enderror">{{ auth()->user()->address }}</textarea>
                            @error('shipping_address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Catatan atau instruksi khusus..." class="w-full px-4 py-2 border rounded"></textarea>
                        </div>
                    </div>

                    <!-- Produk yang Dibeli -->
                    <div class="bg-white p-6 rounded shadow">
                        <h2 class="text-xl font-bold mb-4">Ringkasan Produk</h2>
                        <div class="space-y-4">
                            @foreach ($cartItems as $item)
                                <div class="flex items-center justify-between pb-4 border-b">
                                    <div class="flex items-center gap-4 flex-1">
                                        <div class="bg-gray-200 w-16 h-16 rounded flex items-center justify-center overflow-hidden flex-shrink-0">
                                            @if ($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                            <p class="text-sm text-gray-600">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold">Rp {{ number_format($item->getSubtotal(), 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="md:col-span-1">
                    <div class="bg-white p-6 rounded shadow sticky top-4">
                        <h2 class="text-xl font-bold mb-6">Ringkasan Pesanan</h2>

                        <div class="space-y-3 mb-6 pb-6 border-b">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Ongkir</span>
                                <span class="font-semibold">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Diskon</span>
                                <span class="font-semibold">Rp 0</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-6">
                            <span class="font-bold">Total</span>
                            <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded font-semibold hover:bg-blue-700">
                            Buat Pesanan
                        </button>

                        <a href="{{ route('cart.index') }}" class="block w-full text-center mt-3 border border-gray-300 text-gray-700 py-2 rounded font-semibold hover:bg-gray-100">
                            Kembali ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
