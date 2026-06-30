<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function show($id)
    {
        $category = Category::with(['products' => function ($query) {
            $query->select('id', 'name', 'price', 'image', 'description', 'stock', 'category_id');
        }])->findOrFail($id);

        return response()->json($category);
    }
}