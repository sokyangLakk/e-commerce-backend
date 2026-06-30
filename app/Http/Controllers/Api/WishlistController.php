<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->wishlists()->with('product')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $existing = $request->user()->wishlists()
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Product already in wishlist'], 400);
        }

        $wishlist = $request->user()->wishlists()->create([
            'product_id' => $request->product_id,
        ]);

        return response()->json(['message' => 'Added to wishlist', 'wishlist' => $wishlist->load('product')], 201);
    }

    public function destroy(Request $request, $id)
    {
        $wishlist = $request->user()->wishlists()->where('product_id', $id)->first();

        if (!$wishlist) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $wishlist->delete();

        return response()->json(['message' => 'Removed']);
    }
}