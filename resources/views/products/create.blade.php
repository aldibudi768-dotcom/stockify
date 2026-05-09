@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Tambah Produk Baru</h1>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Produk</label>
                <input type="text" name="name" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori</label>
                <select name="category_id" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Beli</label>
                <input type="number" step="0.01" name="buy_price" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Jual</label>
                <input type="number" step="0.01" name="sell_price" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok Awal</label>
                <input type="number" name="stock" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok Minimal</label>
                <input type="number" name="min_stock" required value="5" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium">Ukuran (Size)</label>
                <input type="text" name="size" value="{{ old('size') }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium">Warna (Color)</label>
                <input type="text" name="color" value="{{ old('color') }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>

            <div>
                <label class="block text-sm font-medium">Berat (Weight) - kg</label>
                <input type="number" step="0.01" name="weight" value="{{ old('weight') }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('products.index') }}" class="bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection