@extends('layouts.app')

@section('title', 'Pesanan Saya - CV. Sinar Gifari')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Pesanan Saya</h1>

        @if ($orders->count() > 0)
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-center">
                            <div>
                                <p class="text-sm text-gray-600">Nomor Pesanan</p>
                                <p class="font-semibold">{{ $order->order_number }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pesanan</p>
                                <p class="font-semibold">{{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Total</p>
                                <p class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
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
                            </div>
                            <div class="text-right">
                                <a href="{{ route('orders.show', $order) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 inline-block">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-gray-100 p-12 rounded text-center">
                <p class="text-gray-600 mb-6">Anda belum memiliki pesanan</p>
                <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 inline-block">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>
@endsection
