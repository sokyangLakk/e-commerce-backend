<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    public function index() {
        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalUsers = User::count();

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        $salesOverview = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as total")
            ->where('status', '!=', 'cancelled')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $date = \DateTime::createFromFormat('Y-m', $item->month);
                $item->month = $date ? $date->format('M Y') : $item->month;
                return $item;
            });

        $ordersStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact('totalSales', 'totalOrders', 'pendingOrders', 'totalUsers', 'salesOverview', 'ordersStatus', 'recentOrders'));
    }
}
