@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-4">Edit Kategori</h1>
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 dark:bg-gray-700">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('categories.index') }}" class="bg-gray-300 px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection