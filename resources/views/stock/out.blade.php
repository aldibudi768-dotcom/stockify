@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Barang Keluar</h1>
    <form action="{{ route('stock.storeOut') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <select name="product_id" required class="w-full rounded-lg border-gray-300">
                <option value="">Pilih Produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} (Stok: {{ $product->stock }})</option>
                @endforeach
            </select>
            <input type="number" name="quantity" placeholder="Jumlah" required class="w-full rounded-lg border-gray-300">
            <textarea name="note" placeholder="Catatan (opsional)" class="w-full rounded-lg border-gray-300"></textarea>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg">Simpan</button>
        </div>
    </form>
</div>
@endsection