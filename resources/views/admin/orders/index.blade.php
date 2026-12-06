@extends('layouts.app')

@section('title', 'Manajemen Pesanan - Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Manajemen Pesanan</h1>

        @if ($orders->count() > 0)
            <div class="bg-white rounded shadow overflow-x-auto">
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
                        @foreach ($orders as $order)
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

            <div class="flex justify-center mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-gray-100 p-12 rounded text-center">
                <p class="text-gray-600">Belum ada pesanan</p>
            </div>
        @endif
    </div>
@endsection
