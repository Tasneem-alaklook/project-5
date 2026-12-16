<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->category_id;

        if (!empty($selectedCategory) && $selectedCategory !== 'all') {
            $products = Product::with('category')
                ->where('category_id', $selectedCategory)
                ->get();
        } else {
            $products = Product::with('category')->get();
        }

        return view('home.index', compact('products', 'categories', 'selectedCategory'));
    }
}
