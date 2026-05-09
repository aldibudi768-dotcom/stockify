@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Dashboard</h1>

    <!-- Card Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <div class="text-sm text-gray-500">Total Produk</div>
            <div class="text-2xl font-bold">{{ number_format($totalProducts) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <div class="text-sm text-gray-500">Barang Masuk (Bulan Ini)</div>
            <div class="text-2xl font-bold text-green-600">{{ number_format($stockInThisMonth) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <div class="text-sm text-gray-500">Barang Keluar (Bulan Ini)</div>
            <div class="text-2xl font-bold text-red-600">{{ number_format($stockOutThisMonth) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <div class="text-sm text-gray-500">Stok Menipis</div>
            <div class="text-2xl font-bold text-yellow-600">{{ number_format($lowStockCount) }}</div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Bar Chart: Stok per Kategori -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-4">Stok per Kategori</h2>
            <canvas id="stockChart" height="250"></canvas>
        </div>

        <!-- Line Chart: Transaksi per Bulan -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-4">Barang Masuk vs Keluar (6 Bulan)</h2>
            <canvas id="transactionChart" height="250"></canvas>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-4 py-3 border-b dark:border-gray-700 font-semibold">Aktivitas Terbaru</div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Aktivitas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentActivities as $activity)
                    <tr>
                        <td class="px-6 py-4">{{ $activity->created_at->format('H:i d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            {{ $activity->type == 'in' ? 'Barang masuk:' : 'Barang keluar:' }}
                            {{ $activity->product->name }} ({{ $activity->quantity }} unit)
                        </td>
                        <td class="px-6 py-4">{{ $activity->creator->name }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada aktivitas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart: Stok per Kategori
    const ctx1 = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($categoryNames),
            datasets: [{
                label: 'Jumlah Stok',
                data: @json($categoryStocks),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Stok' }
                },
                x: {
                    title: { display: true, text: 'Kategori' }
                }
            }
        }
    });

    // Line Chart: Transaksi per Bulan
    const ctx2 = document.getElementById('transactionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: @json($inData),
                    borderColor: 'rgba(34, 197, 94, 1)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Barang Keluar',
                    data: @json($outData),
                    borderColor: 'rgba(239, 68, 68, 1)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah' }
                },
                x: {
                    title: { display: true, text: 'Bulan' }
                }
            }
        }
    });
</script>
@endpush