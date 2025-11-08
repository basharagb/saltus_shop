<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->take(10)
            ->get();

        $featuredProducts = Product::where('is_featured', true)
            ->where('status', 'published')
            ->with(['vendor', 'category'])
            ->take(8)
            ->get();

        return view('home', compact('categories', 'featuredProducts'));
    }
}
