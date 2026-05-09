@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Laporan Aktivitas Pengguna</h1>
        <form action="{{ route('activities.clear') }}" method="POST" onsubmit="return confirm('Hapus semua log?')">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg">🗑️ Hapus Semua</button>
        </form>
    </div>

    <!-- Filter -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <select name="user_id" class="rounded-lg border-gray-300 dark:bg-gray-700">
                <option value="">Semua User</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->role }})
                    </option>
                @endforeach
            </select>
            <select name="action" class="rounded-lg border-gray-300 dark:bg-gray-700">
                <option value="">Semua Aksi</option>
                <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Login</option>
                <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Logout</option>
                <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Create</option>
                <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Update</option>
                <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Delete</option>
            </select>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border-gray-300 dark:bg-gray-700">
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border-gray-300 dark:bg-gray-700">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        </form>
    </div>

    <!-- Tabel Aktivitas -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left">Waktu</th>
                        <th class="px-6 py-3 text-left">User</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                        <th class="px-6 py-3 text-left">Deskripsi</th>
                        <th class="px-6 py-3 text-left">IP Address</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td class="px-6 py-4">{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-6 py-4">
                            {{ $activity->user->name }}<br>
                            <span class="text-xs text-gray-500">{{ $activity->user->role }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $badge = match($activity->action) {
                                    'login' => 'bg-green-100 text-green-800',
                                    'logout' => 'bg-gray-100 text-gray-800',
                                    'create' => 'bg-blue-100 text-blue-800',
                                    'update' => 'bg-yellow-100 text-yellow-800',
                                    'delete' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs {{ $badge }}">{{ ucfirst($activity->action) }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $activity->description ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $activity->ip_address ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada aktivitas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $activities->links() }}
    </div>
</div>
@endsection