<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        $products = $query->paginate(12);
        
        // Get categories with product count
        $categories = Category::withCount('products')->get();
        
        return view('shop.index', compact('products', 'categories'));
    }
    
    public function show(Product $product)
    {
        return view('shop.show', compact('product'));
    }
    
    public function category(Category $category)
    {
        $products = $category->products()->paginate(12);
        $categories = Category::withCount('products')->get();
        
        return view('shop.index', compact('products', 'categories'));
    }
}