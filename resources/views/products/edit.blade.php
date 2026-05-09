@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Edit Produk</h1>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori</label>
                <select name="category_id" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Beli</label>
                <input type="number" step="0.01" name="buy_price" value="{{ old('buy_price', $product->buy_price) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Jual</label>
                <input type="number" step="0.01" name="sell_price" value="{{ old('sell_price', $product->sell_price) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok Minimal</label>
                <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium">Ukuran (Size)</label>
                <input type="text" name="size" value="{{ old('size', $product->size) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>

            <div>
                <label class="block text-sm font-medium">Warna (Color)</label>
                <input type="text" name="color" value="{{ old('color', $product->color) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>

            <div>
                <label class="block text-sm font-medium">Berat (Weight) - kg</label>
                <input type="number" step="0.01" name="weight" value="{{ old('weight', $product->weight) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">{{ old('description', $product->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Gambar Produk</label>

                @if($product->image)
                <div class="mt-2 mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-24 object-cover rounded border">
                    <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                </div>
                @endif

                <input type="file" name="image" accept="image/*" class="w-full rounded-lg border-gray-300">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, JPEG. Maksimal 2MB</p>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('products.index') }}" class="bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection