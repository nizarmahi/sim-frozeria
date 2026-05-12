<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'low_stock' => Product::where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock')->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        $recentProducts = Product::with('category')->latest()->take(5)->get();

        $lowStockProducts = Product::with('category')
            ->where(function ($q) {
                $q->where('stock', 0)
                  ->orWhereColumn('stock', '<=', 'min_stock');
            })
            ->latest()
            ->take(5)
            ->get();

        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('dashboard.index', compact('stats', 'recentProducts', 'lowStockProducts', 'categories'));
    }
}
