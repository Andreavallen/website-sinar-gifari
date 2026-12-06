@extends('layouts.app')

@section('title', 'Pembayaran - CV. Sinar Gifari')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Pembayaran Pesanan {{ $order->order_number }}</h1>

        <div class="bg-white p-6 rounded shadow mb-6">
            <h2 class="text-xl font-bold mb-4">Detail Pesanan</h2>
            <div class="grid grid-cols-2 gap-4 pb-4 border-b">
                <div>
                    <p class="text-sm text-gray-600">Nomor Pesanan</p>
                    <p class="font-semibold">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Pembayaran</p>
                    <p class="font-semibold text-2xl text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('orders.processPayment', $order) }}" method="POST" class="bg-white p-6 rounded shadow">
            @csrf

            <h2 class="text-xl font-bold mb-4">Pilih Metode Pembayaran</h2>

            <div class="space-y-4 mb-6">
                <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-blue-50
                    @if (old('payment_method') == 'bank_transfer') border-blue-600 bg-blue-50 @endif
                ">
                    <input type="radio" name="payment_method" value="bank_transfer"
                        @if (old('payment_method') == 'bank_transfer') checked @endif
                        class="mr-3">
                    <div>
                        <p class="font-semibold">Bank Transfer</p>
                        <p class="text-sm text-gray-600">Transfer langsung ke rekening kami</p>
                    </div>
                </label>

                <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-blue-50
                    @if (old('payment_method') == 'e_wallet') border-blue-600 bg-blue-50 @endif
                ">
                    <input type="radio" name="payment_method" value="e_wallet"
                        @if (old('payment_method') == 'e_wallet') checked @endif
                        class="mr-3">
                    <div>
                        <p class="font-semibold">E-Wallet (OVO, DANA, GoPay, LinkAja)</p>
                        <p class="text-sm text-gray-600">Pembayaran melalui e-wallet</p>
                    </div>
                </label>

                <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-blue-50
                    @if (old('payment_method') == 'credit_card') border-blue-600 bg-blue-50 @endif
                ">
                    <input type="radio" name="payment_method" value="credit_card"
                        @if (old('payment_method') == 'credit_card') checked @endif
                        class="mr-3">
                    <div>
                        <p class="font-semibold">Kartu Kredit</p>
                        <p class="text-sm text-gray-600">Pembayaran menggunakan kartu kredit</p>
                    </div>
                </label>
            </div>

            @error('payment_method')
                <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
            @enderror

            <div class="bg-blue-50 p-4 rounded mb-6">
                <h3 class="font-semibold mb-2">Informasi Pembayaran</h3>
                <ul class="text-sm text-gray-700 space-y-1">
                    <li>✓ Pembayaran adalah simulasi (tidak benar-benar memproses uang)</li>
                    <li>✓ Pesanan akan langsung diperbarui statusnya setelah konfirmasi</li>
                    <li>✓ Anda akan menerima konfirmasi via email</li>
                </ul>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded font-semibold hover:bg-blue-700 mb-3">
                Lanjutkan Pembayaran
            </button>

            <a href="{{ route('orders.show', $order) }}" class="block w-full text-center border border-gray-300 text-gray-700 py-2 rounded font-semibold hover:bg-gray-100">
                Kembali
            </a>
        </form>

        <div class="mt-6 bg-yellow-50 p-4 rounded border border-yellow-200">
            <p class="text-sm text-yellow-800">
                <strong>Catatan:</strong> Sistem pembayaran ini adalah simulasi. Untuk integrasi pembayaran real, gunakan payment gateway seperti Midtrans, Xendit, atau DOKU.
            </p>
        </div>
    </div>
@endsection
