<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    public function about()
    {
        return view('store.about');
    }

    public function contact()
    {
        return view('store.contact');
    }

    public function faq()
    {
        return view('store.faq');
    }

    public function categories()
    {
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('store.categories', [
            'categories' => $categories,
            'counts' => Product::active()->selectRaw('category_id, count(*) as total')
                ->groupBy('category_id')->pluck('total', 'category_id'),
        ]);
    }
}
