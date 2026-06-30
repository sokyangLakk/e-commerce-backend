@extends('admin.layout')

@section('title', 'Order Management')

@section('content')
<div class="rounded-[2rem] border border-violet-100 bg-white/40 p-6 md:p-8 space-y-8 max-w-full">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-brand-dark leading-tight">Orders</h1>
            <p class="text-slate-500 font-bold text-sm mt-1">
                Track and manage customer transactions
            </p>
        </div>
    </div>


    <!-- Orders Table Card -->
    <div class="bg-white rounded-[2rem] border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 overflow-hidden">

        @if($orders->isEmpty())

            <div class="p-24 text-center">

                <div class="w-24 h-24 bg-brand-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">

                    <svg class="w-12 h-12 text-brand-pink-200"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.5">

                        <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>

                    </svg>

                </div>


                <h3 class="text-xl font-black text-brand-dark">
                    No orders yet
                </h3>

                <p class="text-slate-400 font-semibold text-sm mt-2">
                    When customers start shopping, their orders will appear here.
                </p>

            </div>


        @else


            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="text-[11px] font-bold text-slate-500 uppercase tracking-[0.15em] bg-slate-50/50 border-b border-slate-100">

                            <th class="px-8 py-5 text-left whitespace-nowrap">
                                Order ID
                            </th>

                            <th class="px-8 py-5 text-left whitespace-nowrap">
                                Customer
                            </th>

                            <th class="px-8 py-5 text-left whitespace-nowrap">
                                Date &amp; time
                            </th>

                            <th class="px-8 py-5 text-left whitespace-nowrap">
                                Total
                            </th>

                            <th class="px-8 py-5 text-left whitespace-nowrap">
                                Status
                            </th>

                            <th class="px-8 py-5 text-right whitespace-nowrap">
                                Actions
                            </th>

                        </tr>

                    </thead>



                    <tbody class="divide-y divide-slate-100">


                        @foreach($orders as $order)


                        <tr class="group hover:bg-brand-pink-50/20 transition-colors duration-200">


                            <td class="px-8 py-5 whitespace-nowrap">

                                <p class="text-[15px] font-bold text-brand-dark">
                                    #{{ $order->id }}
                                </p>

                            </td>



                            <td class="px-8 py-5">

                                <div class="flex items-center gap-3">


                                    <div class="w-9 h-9 rounded-xl bg-brand-purple-100 flex items-center justify-center font-bold text-sm text-brand-purple-600 uppercase shrink-0">

                                        {{ substr($order->user->name ?? '?',0,1) }}

                                    </div>


                                    <div class="min-w-0">

                                        <p class="text-[15px] font-bold text-slate-800 leading-tight whitespace-nowrap">

                                            {{ $order->user->name ?: ($order->user->email ?? 'Guest') }}

                                        </p>


                                        @if($order->user && $order->user->name)
                                        <p class="text-[13px] font-medium text-slate-400 mt-0.5 whitespace-nowrap">

                                            {{ $order->user->email }}

                                        </p>
                                        @endif


                                    </div>


                                </div>


                            </td>




                            <td class="px-8 py-5 text-[15px] font-semibold text-slate-500 whitespace-nowrap">

                                {{ $order->created_at->format('M j, Y') }} &bull; {{ $order->created_at->format('H:i') }}

                            </td>




                            <td class="px-8 py-5 text-[15px] font-bold text-brand-dark whitespace-nowrap">


                                ${{ number_format($order->total_amount ?? $order->total,2) }}


                            </td>




                            <td class="px-8 py-5 whitespace-nowrap">


                                <span class="px-3.5 py-1.5 rounded-full text-[12px] font-bold uppercase tracking-wide inline-block whitespace-nowrap

                                {{
                                $order->status === 'completed'
                                ? 'bg-green-100 text-green-700'
                                : ($order->status === 'processing'
                                ? 'bg-blue-100 text-blue-700'
                                : ($order->status === 'cancelled'
                                ? 'bg-red-100 text-red-700'
                                : ($order->status === 'shipped'
                                ? 'bg-brand-purple-100 text-brand-purple-600'
                                : 'bg-orange-100 text-orange-700')))
                                }}">


                                    {{ $order->status }}


                                </span>


                            </td>




                            <td class="px-8 py-5 text-right whitespace-nowrap">


                                <a href="{{ route('admin.orders.show',$order) }}"

                                class="w-9 h-9 inline-flex items-center justify-center bg-brand-pink-50 text-brand-pink-600 rounded-xl hover:bg-brand-pink-500 hover:text-white transition-colors">


                                    <svg class="w-[18px] h-[18px]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2.5">

                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>

                                    </svg>


                                </a>


                            </td>



                        </tr>


                        @endforeach



                    </tbody>


                </table>


            </div>




            @if($orders->hasPages())

            <div class="px-8 py-5 bg-slate-50/50 border-t border-slate-100">

                {{ $orders->links() }}

            </div>

            @endif



        @endif


    </div>


</div>
@endsection
