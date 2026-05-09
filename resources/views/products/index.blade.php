@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Manajemen Produk</h1>
        <div class="space-x-2">
            <a href="{{ route('products.import.form') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">📥 Import Excel</a>
            <a href="{{ route('products.export') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg">📤 Export Excel</a>
            <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">+ Tambah Produk</a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Atribut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barcode</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $product->name }}<br>
                            <small class="text-gray-500">SKU: {{ $product->sku }}</small>
                        </td>
                        <td class="px-6 py-4">{{ $product->category->name ?? '-' }}</td>
                        
                        <!-- KOLOM GAMBAR -->
                        <td class="px-6 py-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded">
                            @else
                                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-xs">No img</div>
                            @endif
                        </td>
                        
                        <!-- KOLOM ATRIBUT -->
                        <td class="px-6 py-4">
                            @if($product->size || $product->color || $product->weight)
                                {{ $product->size ?? '' }} {{ $product->color ?? '' }} {{ $product->weight ? $product->weight.'kg' : '' }}
                            @else
                                -
                            @endif
                        </td>
                        
                        <td class="px-6 py-4">{{ $product->stock }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                        
                        <td class="px-6 py-4">
                            <div class="w-16">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(50)->generate($product->sku) !!}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $product->sku }}</div>
                        </td>
                        
                        <td class="px-6 py-4 text-center space-x-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">Belum ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection