@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Riwayat Stock Opname</h1>
        <a href="{{ route('stock.opname') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">+ Opname Baru</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Produk</th>
                        <th class="px-6 py-3 text-left">Stok Sistem</th>
                        <th class="px-6 py-3 text-left">Stok Fisik</th>
                        <th class="px-6 py-3 text-left">Selisih</th>
                        <th class="px-6 py-3 text-left">Catatan</th>
                        <th class="px-6 py-3 text-left">User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($opnames as $opname)
                    <tr>
                        <td class="px-6 py-4">{{ $opname->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">{{ $opname->product->name }}</td>
                        <td class="px-6 py-4">{{ $opname->system_stock }}</td>
                        <td class="px-6 py-4">{{ $opname->physical_stock }}</td>
                        <td class="px-6 py-4 {{ $opname->difference > 0 ? 'text-green-600' : ($opname->difference < 0 ? 'text-red-600' : '') }}">
                            {{ $opname->difference > 0 ? '+' . $opname->difference : $opname->difference }}
                        </td>
                        <td class="px-6 py-4">{{ $opname->note ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $opname->creator->name }}</td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">Belum ada opname</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $opnames->links() }}
    </div>
</div>
@endsection