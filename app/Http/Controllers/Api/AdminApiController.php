<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminApiController extends Controller
{
    public function stats()
    {
        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalUsers = User::count();
        $products = Product::count();

        $salesOverview = Order::selectRaw("strftime('%Y-%m', created_at) as month, SUM(total_amount) as total")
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

        return response()->json([
            'totalSales' => $totalSales ?? 0,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'totalUsers' => $totalUsers,
            'products' => $products,
            'salesOverview' => $salesOverview,
            'ordersStatus' => $ordersStatus,
        ]);
    }

    public function products(Request $request)
    {
        $products = Product::with('category')->get();
        return response()->json($products);
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $product = Product::create($request->only(['name', 'price', 'category_id', 'stock', 'image', 'description']));

        return response()->json($product->load('category'), 201);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $product->update($request->only(['name', 'price', 'category_id', 'stock', 'image', 'description']));

        return response()->json($product->load('category'));
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function orders(Request $request)
    {
        $orders = Order::with(['items.product', 'user'])->orderBy('created_at', 'desc')->get();
        return response()->json($orders);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json($order);
    }

    public function categories(Request $request)
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($request->only('name'));

        return response()->json($category, 201);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
        ]);

        $category->update($request->only('name'));

        return response()->json($category);
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function users(Request $request)
    {
        $users = User::select('id', 'name', 'email', 'is_admin')->get();
        return response()->json($users);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['is_admin' => $request->role === 'admin']);

        return response()->json($user);
    }

    public function settings(Request $request)
    {
        return response()->json([
            'payment' => [
                'stripe_key' => config('services.stripe.key'),
                'paypal_enabled' => true,
            ],
            'shipping' => [
                'free_threshold' => 50,
                'standard_rate' => 5.99,
            ],
            'site_info' => [
                'name' => config('app.name'),
                'email' => config('mail.from.address'),
            ],
        ]);
    }
}
