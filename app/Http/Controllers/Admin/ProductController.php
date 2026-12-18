<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $products = Product::with(['images', 'variants', 'category'])
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(fn ($w) => $w->where('name_ar', 'like', $term)
                    ->orWhere('name_en', 'like', $term)
                    ->orWhere('sku', 'like', $term));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'q'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'stock' => 0]),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Product::makeSlug($data['name_en'] ?: $data['name_ar']);

        DB::transaction(function () use ($request, $data) {
            $product = Product::create($data);
            $this->syncVariants($product, $request);
            $this->storeImages($product, $request);
            $this->syncStock($product);
        });

        return redirect()->route('admin.products.index')->with('status', __('admin.saved'));
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'variants']);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        if ($data['name_en'] !== $product->name_en || $data['name_ar'] !== $product->name_ar) {
            $data['slug'] = Product::makeSlug($data['name_en'] ?: $data['name_ar'], $product->id);
        }

        DB::transaction(function () use ($request, $product, $data) {
            $product->update($data);
            $this->syncVariants($product, $request);
            $this->storeImages($product, $request);
            $this->syncStock($product);
        });

        return redirect()->route('admin.products.index')->with('status', __('admin.saved'));
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            ImageService::delete($image->path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', __('admin.deleted'));
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);
        ImageService::delete($image->path);
        $image->delete();

        return back()->with('status', __('admin.deleted'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:60'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'variants' => ['nullable', 'array', 'max:200'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.size' => ['nullable', 'string', 'max:40'],
            'variants.*.color_ar' => ['nullable', 'string', 'max:60'],
            'variants.*.color_en' => ['nullable', 'string', 'max:60'],
            'variants.*.color_hex' => ['nullable', 'string', 'max:9'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'variants.*.price_adjust' => ['nullable', 'numeric', 'min:-99999', 'max:99999'],
        ]);

        unset($data['images'], $data['variants']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['stock'] = (int) ($data['stock'] ?? 0);
        $data['category_id'] = $data['category_id'] ?? null;

        return $data;
    }

    protected function syncVariants(Product $product, Request $request): void
    {
        $rows = $request->input('variants', []);
        $keep = [];

        foreach ($rows as $row) {
            $size = trim((string) ($row['size'] ?? ''));
            $colorAr = trim((string) ($row['color_ar'] ?? ''));
            $colorEn = trim((string) ($row['color_en'] ?? ''));

            if ($size === '' && $colorAr === '' && $colorEn === '') {
                continue;
            }

            $payload = [
                'size' => $size !== '' ? $size : null,
                'color_ar' => $colorAr !== '' ? $colorAr : null,
                'color_en' => $colorEn !== '' ? $colorEn : null,
                'color_hex' => ($row['color_hex'] ?? '') !== '' ? $row['color_hex'] : null,
                'stock' => (int) ($row['stock'] ?? 0),
                'price_adjust' => (float) ($row['price_adjust'] ?? 0),
            ];

            $id = (int) ($row['id'] ?? 0);
            if ($id && ($variant = $product->variants()->find($id))) {
                $variant->update($payload);
                $keep[] = $variant->id;
            } else {
                $keep[] = $product->variants()->create($payload)->id;
            }
        }

        $product->variants()->whereNotIn('id', $keep ?: [0])->delete();
    }

    protected function storeImages(Product $product, Request $request): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $sort = (int) ($product->images()->max('sort_order') ?? 0);

        foreach ($request->file('images') as $file) {
            $product->images()->create([
                'path' => ImageService::store($file, 'products'),
                'sort_order' => ++$sort,
            ]);
        }
    }

    protected function syncStock(Product $product): void
    {
        $product->refresh();
        if ($product->variants()->exists()) {
            $product->update(['stock' => (int) $product->variants()->sum('stock')]);
        }
    }
}
