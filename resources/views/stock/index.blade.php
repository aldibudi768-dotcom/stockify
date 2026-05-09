@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Manajemen Stok</h1>
        <div class="space-x-2">
            <a href="{{ route('stock.in') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg">Barang Masuk</a>
            <a href="{{ route('stock.out') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg">Barang Keluar</a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">Produk</th>
                        <th class="px-6 py-3 text-left">Jenis</th>
                        <th class="px-6 py-3 text-left">Jumlah</th>
                        <th class="px-6 py-3 text-left">Catatan</th>
                        <th class="px-6 py-3 text-left">User</th>
                        <th class="px-6 py-3 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="px-6 py-4">{{ $trx->product->name }}</td>
                        <td class="px-6 py-4">{{ $trx->type == 'in' ? 'Masuk' : 'Keluar' }}</td>
                        <td class="px-6 py-4">{{ $trx->quantity }}</td>
                        <td class="px-6 py-4">{{ $trx->note }}</td>
                        <td class="px-6 py-4">{{ $trx->creator->name }}</td>
                        <td class="px-6 py-4">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection