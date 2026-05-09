@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Edit Supplier</h1>
    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div><label class="block text-sm font-medium">Nama Supplier *</label><input type="text" name="name" value="{{ old('name', $supplier->name) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label class="block text-sm font-medium">Kontak Person</label><input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label class="block text-sm font-medium">Telepon</label><input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label class="block text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700"></div>
            <div><label class="block text-sm font-medium">Alamat</label><textarea name="address" rows="3" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">{{ old('address', $supplier->address) }}</textarea></div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('suppliers.index') }}" class="bg-gray-300 px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection