@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Edit Pengguna</h1>
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div><label>Nama Lengkap</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label>Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label>Role</label>
                <select name="role" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
                    <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="manager" {{ $user->role == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('users.index') }}" class="bg-gray-300 px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection