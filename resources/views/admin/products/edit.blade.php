@extends('admin.layout')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h2 class="text-3xl font-extrabold text-gray-900">Edit Product</h2>
        <p class="text-gray-700 mt-1 font-medium">Update product information</p>
    </div>

    <div class="bg-white rounded-2xl shadow-md border-2 border-gray-300 p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-bold text-gray-800 mb-1.5">Product Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50">
                @error('name')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="price" class="block text-sm font-bold text-gray-800 mb-1.5">Price ($)</label>
                <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" required
                       class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50">
                @error('price')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="stock" class="block text-sm font-bold text-gray-800 mb-1.5">Stock Quantity</label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0"
                       class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50">
                @error('stock')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="category_id" class="block text-sm font-bold text-gray-800 mb-1.5">Category</label>
                <select id="category_id" name="category_id" required
                        class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="image" class="block text-sm font-bold text-gray-800 mb-1.5">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*"
                       class="w-full rounded-xl border-2 border-gray-400 px-4 py-2.5 text-gray-900 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50">
                @if($product->image)
                    <div class="mt-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Current image" class="w-24 h-24 rounded-xl object-cover border-2 border-gray-400">
                    </div>
                @endif
                @error('image')
                    <p class="mt-1.5 text-sm text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors font-bold text-sm shadow-md border-2 border-indigo-700">Update</button>
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 bg-white text-gray-800 rounded-xl hover:bg-gray-100 transition-colors font-bold text-sm border-2 border-gray-400">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
