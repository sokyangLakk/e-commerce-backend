@extends('admin.layout')

@section('title', 'Overview')

@section('content')
<div class="space-y-10">

    <!-- Welcome Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-brand-dark">Dashboard Overview</h1>
            <p class="text-slate-600 font-bold text-sm mt-1">
                {{ now()->format('l, F j, Y') }} — <span class="text-brand-pink-500">Welcome back, Administrator</span>
            </p>
        </div>
    </div>

    <!-- Stat Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Total Sales -->
        <div class="bg-white p-8 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 relative overflow-hidden group hover:border-brand-pink-200 transition-all">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-pink-50 rounded-full blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-brand-pink-50 flex items-center justify-center text-brand-pink-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3 1.343 3 3-1.343 3-3 3m0-12c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3m0 12V4m0 18v-4"/></svg>
                </div>
                <div class="px-2.5 py-1 rounded-full bg-green-50 text-[10px] font-black text-green-600 flex items-center gap-1 uppercase tracking-wider">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 15l7-7 7 7"/></svg>
                    12.4%
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.15em] mb-1">Total Sales</p>
            <h3 class="text-3xl font-black text-brand-dark">${{ number_format($totalSales ?? 0, 2) }}</h3>
        </div>

        <!-- Total Orders -->
        <div class="bg-white p-8 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 relative overflow-hidden group hover:border-brand-purple-200 transition-all">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-brand-purple-50 flex items-center justify-center text-brand-purple-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
                <div class="px-2.5 py-1 rounded-full bg-green-50 text-[10px] font-black text-green-600 flex items-center gap-1 uppercase tracking-wider">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 15l7-7 7 7"/></svg>
                    8.1%
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.15em] mb-1">Total Orders</p>
            <h3 class="text-3xl font-black text-brand-dark">{{ number_format($totalOrders ?? 0) }}</h3>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white p-8 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 relative overflow-hidden group hover:border-orange-200 transition-all">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="px-2.5 py-1 rounded-full bg-red-50 text-[10px] font-black text-red-600 flex items-center gap-1 uppercase tracking-wider">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M19 9l-7 7-7-7"/></svg>
                    3.2%
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.15em] mb-1">Pending Orders</p>
            <h3 class="text-3xl font-black text-brand-dark">{{ number_format($pendingOrders ?? 0) }}</h3>
        </div>

        <!-- Total Users -->
        <div class="bg-white p-8 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 relative overflow-hidden group hover:border-blue-200 transition-all">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <div class="px-2.5 py-1 rounded-full bg-green-50 text-[10px] font-black text-green-600 flex items-center gap-1 uppercase tracking-wider">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 15l7-7 7 7"/></svg>
                    5.7%
                </div>
            </div>
            <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.15em] mb-1">Total Users</p>
            <h3 class="text-3xl font-black text-brand-dark">{{ number_format($totalUsers ?? 0) }}</h3>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Main Chart -->
        <div class="lg:col-span-2 bg-white p-10 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-black text-brand-dark">Sales Analytics</h3>
                    <p class="text-slate-600 text-xs font-bold uppercase tracking-wider mt-1">Revenue performance over time</p>
                </div>
            </div>
            <div class="h-80 w-full">
                <canvas id="mainSalesChart"></canvas>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="bg-white p-10 rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20">
            <h3 class="text-lg font-black text-brand-dark mb-2">Order Status</h3>
            <p class="text-slate-600 text-xs font-bold uppercase tracking-wider mb-10">Current order distribution</p>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusDonutChart"></canvas>
                <div class="absolute text-center pointer-events-none">
                    <p class="text-3xl font-black text-brand-dark">{{ $totalOrders ?? 0 }}</p>
                    <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest">Total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="bg-white rounded-3xl border border-brand-pink-50 shadow-xl shadow-brand-pink-100/20 overflow-hidden">
        <div class="p-10 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
            <div>
                <h3 class="text-lg font-black text-brand-dark tracking-tight">Recent Orders</h3>
                <p class="text-slate-600 text-xs font-bold uppercase tracking-wider mt-1">Live transaction monitoring</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-brand-pink-50 text-brand-pink-600 text-xs font-black rounded-xl hover:bg-brand-pink-100 transition-colors uppercase tracking-widest">
                Explore All
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] bg-slate-50/50">
                        <th class="px-10 py-5 text-left">ID</th>
                        <th class="px-10 py-5 text-left">Customer</th>
                        <th class="px-10 py-5 text-left">Amount</th>
                        <th class="px-10 py-5 text-left">Status</th>
                        <th class="px-10 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentOrders ?? [] as $order)
                    <tr class="group hover:bg-brand-pink-50/30 transition-colors">
                        <td class="px-10 py-6 text-sm font-black text-brand-dark">#{{ $order->id }}</td>
                        <td class="px-10 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center font-black text-xs text-slate-600 uppercase">{{ substr($order->user->name ?? '?', 0, 1) }}</div>
                                <span class="text-sm font-bold text-slate-700">{{ $order->user->name ?? 'Guest' }}</span>
                            </div>
                        </td>
                        <td class="px-10 py-6 text-sm font-black text-brand-dark">${{ number_format($order->total_amount ?? $order->total, 2) }}</td>
                        <td class="px-10 py-6">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider shadow-sm
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-600' :
                                   ($order->status === 'pending' ? 'bg-orange-100 text-orange-600' :
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600')) }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-10 py-6 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="p-2 text-slate-500 hover:text-brand-pink-500 transition-colors inline-block">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <p class="text-slate-600 font-black uppercase tracking-widest text-xs">No Recent Data Available</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const salesData = @json($salesOverview ?? []);

    const ctx = document.getElementById('mainSalesChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(236, 72, 153, 0.2)');
    gradient.addColorStop(1, 'rgba(236, 72, 153, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesData.map(i => i.month),
            datasets: [{
                label: 'Revenue',
                data: salesData.map(i => i.total),
                borderColor: '#ec4899',
                backgroundColor: gradient,
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#ec4899',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: '#f8fafc' }, border: { display: false }, ticks: { font: { weight: '800', size: 11 }, color: '#475569' } },
                x: { grid: { display: false }, border: { display: false }, ticks: { font: { weight: '800', size: 11 }, color: '#475569' } }
            }
        }
    });

    const statusData = @json($ordersStatus ?? []);
    new Chart(document.getElementById('statusDonutChart'), {
        type: 'doughnut',
        data: {
            labels: statusData.map(i => i.status),
            datasets: [{
                data: statusData.map(i => i.count),
                backgroundColor: ['#ec4899', '#8b5cf6', '#f59e0b', '#3b82f6'],
                hoverOffset: 10,
                borderWidth: 0,
                borderRadius: 10,
                spacing: 5
            }]
        },
        options: {
            cutout: '80%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endsection
