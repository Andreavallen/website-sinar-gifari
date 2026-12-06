@extends('layouts.app')

@section('title', 'Profil Saya - CV. Sinar Gifari')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Profil Saya</h1>

        <div class="grid grid-cols-1 gap-6">
            <!-- Edit Profile -->
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-bold mb-4">Informasi Pribadi</h2>

                <form action="{{ route('users.updateProfile') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full px-4 py-2 border rounded @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required class="w-full px-4 py-2 border rounded @error('email') border-red-500 @enderror">
                        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ auth()->user()->phone }}" class="w-full px-4 py-2 border rounded @error('phone') border-red-500 @enderror">
                        @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Alamat</label>
                        <textarea name="address" rows="3" class="w-full px-4 py-2 border rounded @error('address') border-red-500 @enderror">{{ auth()->user()->address }}</textarea>
                        @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-xl font-bold mb-4">Ubah Password</h2>

                <form action="{{ route('users.updatePassword') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2 border rounded @error('current_password') border-red-500 @enderror">
                        @error('current_password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Password Baru</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border rounded @error('password') border-red-500 @enderror">
                        @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border rounded">
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                        Ubah Password
                    </button>
                </form>
            </div>

            <!-- Links -->
            <div class="bg-gray-100 p-6 rounded">
                <h2 class="text-lg font-bold mb-4">Akses Cepat</h2>
                <div class="space-y-2">
                    <a href="{{ route('orders.index') }}" class="block text-blue-600 hover:text-blue-800">📋 Lihat Pesanan Saya</a>
                    <a href="{{ route('cart.index') }}" class="block text-blue-600 hover:text-blue-800">🛒 Lihat Keranjang</a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block text-blue-600 hover:text-blue-800">⚙️ Admin Dashboard</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
