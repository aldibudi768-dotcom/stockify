@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Import Data Produk (CSV)</h1>
    
    <div class="mb-4 p-3 bg-blue-50 rounded-lg">
        <p class="text-sm text-blue-800">📌 Format file CSV harus memiliki kolom:</p>
        <ul class="text-xs text-blue-700 mt-1 list-disc list-inside">
            <li><strong>ID</strong> (kosongkan untuk produk baru)</li>
            <li><strong>Nama Produk</strong> (wajib)</li>
            <li><strong>SKU</strong> (opsional)</li>
            <li><strong>Kategori</strong> (opsional)</li>
            <li><strong>Stok, Stok Minimal, Harga Beli, Harga Jual, Ukuran, Warna, Berat, Deskripsi</strong></li>
        </ul>
        <a href="{{ route('products.export') }}" class="text-blue-600 text-sm mt-2 inline-block">⬇️ Download contoh format</a>
    </div>

    <form action="{{ route('products.import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium">File CSV</label>
                <input type="file" name="file" required accept=".csv,.txt" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
                <p class="text-xs text-gray-500 mt-1">Maksimal 2MB, format CSV (koma sebagai pemisah)</p>
            </div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('products.index') }}" class="bg-gray-300 px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Import</button>
            </div>
        </div>
    </form>
</div>
@endsection