@extends('admin.layout')

@section('title', 'Product Management')

@section('content')
<div class="space-y-8">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-brand-dark">Products</h1>
            <p class="text-slate-400 font-bold text-sm mt-1">Manage your skincare collection and stock levels</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-brand-gradient text-white rounded-2xl font-black text-sm shadow-xl shadow-brand-pink-100 hover:scale-105 transition-all active:scale-95 gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 4v16m8-8H4"/></svg>
            Add New Product
        </a>
    </div>

    <!-- Product Table Card -->
    <div class="bg-white rounded-[2.5rem] border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 overflow-hidden">
        @if($products->isEmpty())
            <div class="p-24 text-center">
                <div class="w-24 h-24 bg-brand-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-brand-pink-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h3 class="text-xl font-black text-brand-dark">No Products Found</h3>
                <p class="text-slate-400 font-bold text-sm mt-2">Start by adding your first skincare product to the catalog.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] bg-slate-50/50 border-b border-slate-50">
                            <th class="px-10 py-6 text-left">Product</th>
                            <th class="px-10 py-6 text-left">Category</th>
                            <th class="px-10 py-6 text-left">Price</th>
                            <th class="px-10 py-6 text-left">Status</th>
                            <th class="px-10 py-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($products as $product)
                        <tr class="group hover:bg-brand-pink-50/20 transition-all duration-300">
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 overflow-hidden flex-shrink-0 group-hover:scale-110 transition-transform">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-brand-dark group-hover:text-brand-pink-600 transition-colors">{{ $product->name }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 mt-0.5 uppercase tracking-widest">ID: #{{ $product->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 py-6">
                                <span class="px-3 py-1 bg-brand-purple-50 text-brand-purple-600 text-[10px] font-black uppercase tracking-wider rounded-lg">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="px-10 py-6">
                                <p class="text-sm font-black text-brand-dark">${{ number_format($product->price, 2) }}</p>
                            </td>
                            <td class="px-10 py-6">
                                @if(($product->stock ?? 0) > 0)
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
                                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">In Stock ({{ $product->stock }})</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div>
                                        <span class="text-[10px] font-black text-red-500 uppercase tracking-widest">Out of Stock</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-10 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="p-2.5 bg-brand-pink-50 text-brand-pink-600 rounded-xl hover:bg-brand-pink-500 hover:text-white transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-red-50 hover:text-red-500 transition-all shadow-sm">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($products->hasPages())
                <div class="px-10 py-6 bg-slate-50/50 border-t border-slate-50">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
