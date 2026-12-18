<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        return $this->listing($request, null);
    }

    public function category(Request $request, string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        return $this->listing($request, $category);
    }

    protected function listing(Request $request, ?Category $category)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:40'],
            'color' => ['nullable', 'string', 'max:60'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name'],
        ]);

        $query = Product::active()->with(['images', 'variants', 'category']);

        if ($category) {
            $query->where('category_id', $category->id);
        }

        if (! empty($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(function ($q) use ($term) {
                $q->where('name_ar', 'like', $term)
                    ->orWhere('name_en', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('description_ar', 'like', $term)
                    ->orWhere('description_en', 'like', $term);
            });
        }

        if (! empty($filters['size'])) {
            $size = $filters['size'];
            $query->whereHas('variants', fn ($q) => $q->where('size', $size)->where('stock', '>', 0));
        }

        if (! empty($filters['color'])) {
            $color = $filters['color'];
            $query->whereHas('variants', fn ($q) => $q->where('stock', '>', 0)
                ->where(fn ($c) => $c->where('color_en', $color)->orWhere('color_ar', $color)));
        }

        if (isset($filters['min']) && $filters['min'] !== null) {
            $query->where('price', '>=', $filters['min']);
        }
        if (isset($filters['max']) && $filters['max'] !== null) {
            $query->where('price', '<=', $filters['max']);
        }

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name_'.(app()->getLocale() === 'ar' ? 'ar' : 'en')),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $base = Product::active()->with('variants');
        if ($category) {
            $base->where('category_id', $category->id);
        }
        $all = $base->get();
        $sizes = $all->flatMap(fn ($p) => $p->variants->where('stock', '>', 0)->pluck('size'))
            ->filter()->unique()->values()->all();
        usort($sizes, fn ($a, $b) => Product::sizeRank($a) <=> Product::sizeRank($b) ?: strcmp($a, $b));
        $colors = $all->flatMap(fn ($p) => collect($p->colors())->where('in_stock', true))
            ->unique(fn ($c) => $c['name'])->values()->all();

        return view('store.products', [
            'products' => $products,
            'category' => $category,
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'sizes' => $sizes,
            'colors' => $colors,
            'filters' => $filters,
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::active()->with(['images', 'variants', 'category'])->where('slug', $slug)->firstOrFail();

        $related = Product::active()->with(['images', 'variants'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->limit(4)
            ->get();

        $reviews = $product->approvedReviews()->get();

        return view('store.product', compact('product', 'related', 'reviews'));
    }
}
