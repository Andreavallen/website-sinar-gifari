@extends('layouts.app')

@section('title', 'Detail Pesanan - Admin')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold">{{ $order->order_number }}</h1>
            <span class="inline-block px-4 py-2 rounded text-sm font-semibold
                @if ($order->status == 'pending') bg-yellow-100 text-yellow-800
                @elseif ($order->status == 'paid') bg-blue-100 text-blue-800
                @elseif ($order->status == 'shipped') bg-purple-100 text-purple-800
                @elseif ($order->status == 'delivered') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif
            ">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <!-- Order Details -->
            <div class="md:col-span-2">
                <!-- Informasi Pelanggan -->
                <div class="bg-white p-6 rounded shadow mb-6">
                    <h2 class="text-xl font-bold mb-4">Informasi Pelanggan</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nama</p>
                            <p class="font-semibold">{{ $order->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold">{{ $order->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Telepon Pesanan</p>
                            <p class="font-semibold">{{ $order->phone_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Pesanan</p>
                            <p class="font-semibold">{{ $order->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="bg-white p-6 rounded shadow mb-6">
                    <h2 class="text-xl font-bold mb-4">Alamat Pengiriman</h2>
                    <p class="text-gray-700 mb-4">{{ $order->shipping_address }}</p>
                    @if ($order->notes)
                        <p class="text-gray-700"><strong>Catatan:</strong> {{ $order->notes }}</p>
                    @endif
                </div>

                <!-- Items -->
                <div class="bg-white p-6 rounded shadow mb-6">
                    <h2 class="text-xl font-bold mb-4">Produk yang Dipesan</h2>
                    <div class="space-y-4">
                        @foreach ($orderItems as $item)
                            <div class="flex items-center justify-between pb-4 border-b">
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="bg-gray-200 w-16 h-16 rounded flex items-center justify-center overflow-hidden">
                                        @if ($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div>
                                    <p class="font-semibold">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="md:col-span-1">
                <!-- Update Status -->
                <div class="bg-white p-6 rounded shadow mb-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-4">Update Status</h2>

                    <div class="space-y-2 mb-6">
                        @foreach (['pending', 'paid', 'shipped', 'delivered', 'cancelled'] as $status)
                            @if ($status !== $order->status)
                                <form action="{{ route('admin.orders.updateStatus', [$order, $status]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded text-sm font-semibold
                                        @if ($status == 'pending') bg-yellow-100 text-yellow-800 hover:bg-yellow-200
                                        @elseif ($status == 'paid') bg-blue-100 text-blue-800 hover:bg-blue-200
                                        @elseif ($status == 'shipped') bg-purple-100 text-purple-800 hover:bg-purple-200
                                        @elseif ($status == 'delivered') bg-green-100 text-green-800 hover:bg-green-200
                                        @else bg-red-100 text-red-800 hover:bg-red-200
                                        @endif
                                    ">
                                        Ubah ke {{ ucfirst($status) }}
                                    </button>
                                </form>
                            @endif
                        @endforeach
                    </div>

                    <hr class="my-6">

                    <!-- Ringkasan Pesanan -->
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Subtotal</p>
                            <p class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Ongkir</p>
                            <p class="font-semibold">Rp 0</p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div>
                        <p class="text-sm text-gray-600">Total</p>
                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>

                    @if ($payment)
                        <div class="bg-gray-100 p-3 rounded mt-4">
                            <p class="text-sm text-gray-600">Status Pembayaran</p>
                            <p class="font-semibold
                                @if ($payment->status == 'completed') text-green-600
                                @elseif ($payment->status == 'pending') text-yellow-600
                                @else text-red-600
                                @endif
                            ">
                                {{ ucfirst($payment->status) }}
                            </p>
                            @if ($payment->reference_number)
                                <p class="text-xs text-gray-600 mt-2">Ref: {{ $payment->reference_number }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <a href="{{ route('admin.orders.index') }}" class="block w-full text-center border border-gray-300 text-gray-700 py-2 rounded font-semibold hover:bg-gray-100">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
@endsection
