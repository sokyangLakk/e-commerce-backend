@extends('admin.layout')

@section('content')
<div class="max-w-xl">
    <div class="mb-6">
        <h2 class="text-3xl font-extrabold text-gray-900">Edit Category</h2>
        <p class="text-gray-700 mt-1 font-medium">Update category information</p>
    </div>

    <div class="bg-white rounded-2xl shadow-md border-2 border-gray-300 p-6">

        @if($category->image)
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-800 mb-1.5">Current Image</label>
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                     class="w-32 h-32 object-cover rounded-xl border-2 border-gray-300">
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-bold text-gray-800 mb-1.5">Category Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50">
                @error('name')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-bold text-gray-800 mb-1.5">
                    {{ $category->image ? 'Replace Image' : 'Category Image' }}
                </label>
                <input type="file" id="image" name="image" accept="image/*"
                       class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer">
                <p class="mt-1.5 text-xs text-gray-500 font-medium">JPG, PNG or WEBP. Max 2MB. Leave empty to keep current image.</p>
                @error('image')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors font-bold text-sm shadow-md border-2 border-indigo-700">Update</button>
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 bg-white text-gray-800 rounded-xl hover:bg-gray-100 transition-colors font-bold text-sm border-2 border-gray-400">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
