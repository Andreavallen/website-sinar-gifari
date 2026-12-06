@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' - CV. Sinar Gifari')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-12">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <h1 class="text-3xl font-bold">Pesanan {{ $order->order_number }}</h1>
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
            <!-- Order Info -->
            <div class="md:col-span-2">
                <div class="bg-white p-6 rounded shadow mb-6">
                    <h2 class="text-xl font-bold mb-4">Informasi Pesanan</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Pesanan</p>
                            <p class="font-semibold">{{ $order->created_at->format('d F Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="font-semibold">{{ ucfirst($order->status) }}</p>
                        </div>
                        @if ($order->paid_at)
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pembayaran</p>
                                <p class="font-semibold">{{ $order->paid_at->format('d F Y H:i') }}</p>
                            </div>
                        @endif
                        @if ($order->shipped_at)
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pengiriman</p>
                                <p class="font-semibold">{{ $order->shipped_at->format('d F Y H:i') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="bg-white p-6 rounded shadow mb-6">
                    <h2 class="text-xl font-bold mb-4">Alamat Pengiriman</h2>
                    <p class="text-gray-700 mb-2"><strong>{{ auth()->user()->name }}</strong></p>
                    <p class="text-gray-700 mb-2">📞 {{ $order->phone_number }}</p>
                    <p class="text-gray-700">{{ $order->shipping_address }}</p>
                    @if ($order->notes)
                        <p class="text-gray-700 mt-4"><strong>Catatan:</strong> {{ $order->notes }}</p>
                    @endif
                </div>

                <!-- Items -->
                <div class="bg-white p-6 rounded shadow">
                    <h2 class="text-xl font-bold mb-4">Detail Produk</h2>
                    <div class="space-y-4">
                        @foreach ($orderItems as $item)
                            <div class="flex items-center justify-between pb-4 border-b">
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
                <div class="bg-white p-6 rounded shadow mb-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-4">Ringkasan Pembayaran</h2>
                    <div class="space-y-3 pb-4 border-b">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Ongkir</span>
                            <span class="font-semibold">Rp 0</span>
                        </div>
                    </div>
                    <div class="flex justify-between mt-4 text-lg">
                        <span class="font-bold">Total</span>
                        <span class="font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>

                    @if ($order->status == 'pending' && (!$payment || $payment->status == 'pending'))
                        <a href="{{ route('orders.payment', $order) }}" class="block w-full bg-blue-600 text-white text-center py-3 rounded font-semibold hover:bg-blue-700 mt-4">
                            Lanjut ke Pembayaran
                        </a>
                    @endif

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

                <a href="{{ route('orders.index') }}" class="block w-full border border-gray-300 text-gray-700 text-center py-2 rounded font-semibold hover:bg-gray-100">
                    Kembali ke Pesanan
                </a>
            </div>
        </div>
    </div>
@endsection
