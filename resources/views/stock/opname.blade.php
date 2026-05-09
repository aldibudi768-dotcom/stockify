@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Stock Opname</h1>
    <form action="{{ route('stock.storeOpname') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium">Pilih Produk</label>
                <select name="product_id" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (SKU: {{ $product->sku }}) - Stok sistem: {{ $product->stock }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Stok Fisik (hasil hitung manual)</label>
                <input type="number" name="physical_stock" required min="0" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
                <p class="text-xs text-gray-500 mt-1">Isi jumlah barang yang ada secara fisik di gudang.</p>
            </div>
            <div>
                <label class="block text-sm font-medium">Catatan (opsional)</label>
                <textarea name="note" rows="3" class="w-full rounded-lg border-gray-300 dark:bg-gray-700" placeholder="Misal: hasil opname bulan Maret 2025"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('stock.opname.history') }}" class="bg-gray-300 dark:bg-gray-600 px-4 py-2 rounded-lg">Lihat Riwayat</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan Opname</button>
            </div>
        </div>
    </form>
</div>
@endsection