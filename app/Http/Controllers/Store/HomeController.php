<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $featured = Product::active()->with(['images', 'variants'])
            ->where('is_featured', true)
            ->latest()
            ->limit(8)
            ->get();

        $latest = Product::active()->with(['images', 'variants'])
            ->latest()
            ->limit(8)
            ->get();

        $reviews = Review::with('product')->where('is_approved', true)->latest()->limit(3)->get();

        return view('store.home', compact('categories', 'featured', 'latest', 'reviews'));
    }
}
