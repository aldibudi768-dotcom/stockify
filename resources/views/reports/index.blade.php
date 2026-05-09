@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Laporan</h1>

    <!-- Filter Periode -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <form action="{{ route('reports.filter') }}" method="GET" class="flex items-end space-x-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" required class="rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" required class="rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
            </div>
        </form>
    </div>

    <!-- Tab Navigasi -->
    <div class="border-b border-gray-200 dark:border-gray-700">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="reportTab" data-tabs-toggle="#reportTabContent" role="tablist">
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="stock-tab" data-tabs-target="#stock" type="button" role="tab" aria-controls="stock" aria-selected="false">Laporan Stok</button>
            </li>
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="transaction-tab" data-tabs-target="#transaction" type="button" role="tab" aria-controls="transaction" aria-selected="false">Laporan Transaksi</button>
            </li>
        </ul>
    </div>

    <!-- Tab Content -->
    <div id="reportTabContent">
        
        <!-- TAB LAPORAN STOK -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="stock" role="tabpanel" aria-labelledby="stock-tab">
            <!-- TOMBOL PDF STOK -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('reports.stock.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                    📄 Export PDF
                </a>
            </div>
            <!-- END TOMBOL PDF -->

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">Nama Produk</th>
                            <th class="px-6 py-3 text-left">Kategori</th>
                            <th class="px-6 py-3 text-left">Stok Saat Ini</th>
                            <th class="px-6 py-3 text-left">Stok Minimal</th>
                            <th class="px-6 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="px-6 py-4">{{ $product->name }}<br><small class="text-gray-500">SKU: {{ $product->sku }}</small></td>
                            <td class="px-6 py-4">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $product->stock }}</td>
                            <td class="px-6 py-4">{{ $product->min_stock }}</td>
                            <td class="px-6 py-4">
                                @if($product->stock <= $product->min_stock)
                                    <span class="text-red-600 font-semibold">Menipis</span>
                                @else
                                    <span class="text-green-600 font-semibold">Aman</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4">Belum ada produk</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB LAPORAN TRANSAKSI -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="transaction" role="tabpanel" aria-labelledby="transaction-tab">
            <!-- TOMBOL PDF TRANSAKSI – LETAK DI SINI -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('reports.transaction.pdf', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" 
                   class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                    📄 Export PDF
                </a>
            </div>
            <!-- END TOMBOL PDF -->

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-green-100 p-4 rounded-lg text-center">
                    <div class="text-sm text-gray-600">Total Barang Masuk ({{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }})</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format($transactionsIn) }}</div>
                </div>
                <div class="bg-red-100 p-4 rounded-lg text-center">
                    <div class="text-sm text-gray-600">Total Barang Keluar</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format($transactionsOut) }}</div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-left">Produk</th>
                            <th class="px-6 py-3 text-left">Jenis</th>
                            <th class="px-6 py-3 text-left">Jumlah</th>
                            <th class="px-6 py-3 text-left">User</th>
                            <th class="px-6 py-3 text-left">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactionsDetail as $trx)
                        <tr>
                            <td class="px-6 py-4">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">{{ $trx->product->name }}</td>
                            <td class="px-6 py-4">{{ $trx->type == 'in' ? 'Masuk' : 'Keluar' }}</td>
                            <td class="px-6 py-4">{{ $trx->quantity }}</td>
                            <td class="px-6 py-4">{{ $trx->creator->name }}</td>
                            <td class="px-6 py-4">{{ $trx->note ?? '-' }}</td>
                        </tr>
                        @empty
                            <td><td colspan="6" class="text-center py-4">Tidak ada transaksi pada periode ini</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let firstTab = document.querySelector('[data-tabs-target="#stock"]');
        if(firstTab) firstTab.click();
    });
</script>
@endpush