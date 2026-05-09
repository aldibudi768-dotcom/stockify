@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Pengaturan Aplikasi</h1>

    <!-- Info Aplikasi -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Informasi Aplikasi</h2>
        <div class="space-y-2">
            <p><strong>Nama Aplikasi:</strong> Stockify</p>
            <p><strong>Versi:</strong> 1.0.0</p>
            <p><strong>Developer:</strong> Tim Stockify</p>
            <p><strong>Deskripsi:</strong> Aplikasi manajemen stok barang untuk bisnis.</p>
        </div>
    </div>

    <!-- Ganti Password -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Ganti Password</h2>
        <form action="{{ route('settings.updatePassword') }}" method="POST" class="max-w-md space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password Saat Ini</label>
                <input type="password" name="current_password" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
                @error('current_password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password Baru</label>
                <input type="password" name="new_password" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
                @error('new_password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update Password</button>
        </form>
    </div>
</div>
@endsection