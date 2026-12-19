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
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name,rating'],
            'gender' => ['nullable', 'in:men,women,kids,unisex'],
            'tag' => ['nullable', 'in:new,featured,sale'],
        ]);

        $query = Product::active()->with(['images', 'variants', 'category']);

        if ($category) {
            $query->where('category_id', $category->id);
        }

        if (! empty($filters['gender'])) {
            $query->forGender($filters['gender']);
        }

        if (($filters['tag'] ?? null) === 'sale') {
            $query->whereNotNull('compare_price')->whereColumn('compare_price', '>', 'price');
        } elseif (($filters['tag'] ?? null) === 'new') {
            $query->where('created_at', '>=', now()->subDays(30));
        } elseif (($filters['tag'] ?? null) === 'featured') {
            $query->where('is_featured', true);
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
            'rating' => $query->withAvg(['approvedReviews as rating_avg'], 'rating')->orderByDesc('rating_avg'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $base = Product::active()->with('variants');
        if ($category) {
            $base->where('category_id', $category->id);
        }
        if (! empty($filters['gender'])) {
            $base->forGender($filters['gender']);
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

        $inWishlist = auth()->check()
            && $product->wishlists()->where('user_id', auth()->id())->exists();

        return view('store.product', compact('product', 'related', 'reviews', 'inWishlist'));
    }
}
