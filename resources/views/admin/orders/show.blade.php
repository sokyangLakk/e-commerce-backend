@extends('admin.layout')

@section('title', 'Order Details')

@section('content')
<div class="space-y-8">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-brand-dark">Order #{{ $order->id }}</h1>
            <p class="text-slate-400 font-bold text-sm mt-1">Detailed breakdown of customer transaction</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white border border-brand-pink-100 rounded-2xl text-sm font-black text-brand-dark shadow-sm hover:shadow-md transition-all flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Orders
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Order Summary Card -->
        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20">
                <h3 class="text-lg font-black text-brand-dark mb-6 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-brand-pink-50 flex items-center justify-center text-brand-pink-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    Order Info
                </h3>

                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-slate-50">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer</span>
                        <span class="text-sm font-bold text-brand-dark">{{ $order->user ? $order->user->name : 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-50">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</span>
                        <span class="text-sm font-bold text-brand-dark truncate ml-4">{{ $order->user ? $order->user->email : 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-50">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Date</span>
                        <span class="text-sm font-bold text-slate-500">{{ $order->created_at->format('M j, Y • H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-50">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</span>
                        <span class="px-3 py-1 bg-brand-purple-50 text-brand-purple-600 text-[10px] font-black uppercase tracking-wider rounded-lg">
                            {{ $order->status }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <span class="text-xs font-black text-brand-dark uppercase tracking-widest">Grand Total</span>
                        <span class="text-2xl font-black text-brand-pink-500">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                    <h3 class="text-lg font-black text-brand-dark tracking-tight">Order Items</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] bg-slate-50/50">
                                <th class="px-8 py-5 text-left">Product Details</th>
                                <th class="px-8 py-5 text-center">Qty</th>
                                <th class="px-8 py-5 text-right">Unit Price</th>
                                <th class="px-8 py-5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($order->orderItems as $item)
                            <tr class="group hover:bg-brand-pink-50/30 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover rounded-xl">
                                            @else
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            @endif
                                        </div>
                                        <p class="text-sm font-bold text-brand-dark">{{ $item->product ? $item->product->name : 'Deleted Product' }}</p>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="px-3 py-1 bg-slate-100 rounded-lg text-xs font-black text-slate-600">{{ $item->quantity }}</span>
                                </td>
                                <td class="px-8 py-6 text-right text-sm font-bold text-slate-500">
                                    ${{ number_format($item->price, 2) }}
                                </td>
                                <td class="px-8 py-6 text-right text-sm font-black text-brand-dark">
                                    ${{ number_format($item->quantity * $item->price, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50/30">
                                <td colspan="3" class="px-8 py-6 text-right text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Total Amount</td>
                                <td class="px-8 py-6 text-right text-xl font-black text-brand-pink-500">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
