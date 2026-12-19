<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the store catalogue from database/data/catalog.json.
 *
 * Idempotent: products are matched by slug, so running it twice updates the
 * existing rows instead of duplicating them. Pass --fresh to wipe catalogue
 * rows first (products, variants, images, reviews, categories).
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/catalog.json');
        if (! is_file($path)) {
            $this->command?->error('catalog.json is missing at '.$path);

            return;
        }

        $data = json_decode(file_get_contents($path), true);
        if (! is_array($data) || empty($data['products'])) {
            $this->command?->error('catalog.json is not valid JSON.');

            return;
        }

        if (in_array('--fresh', $_SERVER['argv'] ?? [], true)) {
            DB::table('order_items')->update(['product_id' => null, 'variant_id' => null]);
            Review::query()->delete();
            ProductVariant::query()->delete();
            ProductImage::query()->delete();
            Product::query()->delete();
            Category::query()->delete();
            $this->command?->info('catalogue tables cleared');
        }

        $categoryIds = [];
        foreach ($data['categories'] as $index => $row) {
            $category = Category::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name_ar' => $row['name_ar'],
                    'name_en' => $row['name_en'],
                    'description_ar' => $row['description_ar'] ?? null,
                    'description_en' => $row['description_en'] ?? null,
                    'image' => $row['image'] ?? null,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
            $categoryIds[$row['slug']] = $category->id;
        }

        $made = 0;
        foreach ($data['products'] as $row) {
            $product = Product::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'category_id' => $categoryIds[$row['category']] ?? null,
                    'gender' => $row['gender'] ?? 'unisex',
                    'name_ar' => $row['name_ar'],
                    'name_en' => $row['name_en'],
                    'sku' => strtoupper(str_replace('-', '', substr($row['slug'], 0, 10))).'-'.$row['price'],
                    'description_ar' => $row['description_ar'] ?? null,
                    'description_en' => $row['description_en'] ?? null,
                    'material_ar' => $row['material_ar'] ?? null,
                    'material_en' => $row['material_en'] ?? null,
                    'price' => $row['price'],
                    'compare_price' => $row['compare_price'] ?? null,
                    'stock' => $row['stock'] ?? 0,
                    'is_active' => true,
                    'is_featured' => (bool) ($row['featured'] ?? false),
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'path' => $row['image']],
                ['sort_order' => 0]
            );

            if ($product->variants()->count() === 0) {
                $sizes = $row['sizes'] ?? ['One size'];
                $per = max(1, (int) floor(($row['stock'] ?? 1) / max(1, count($sizes))));
                foreach ($sizes as $size) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'color_ar' => $row['colour_ar'] ?? null,
                        'color_en' => $row['colour_en'] ?? null,
                        'color_hex' => $row['colour_hex'] ?? null,
                        'price_adjust' => 0,
                        'stock' => $per,
                    ]);
                }
            }

            // No seeded reviews: real customer reviews only (no invented testimonials).

            $made++;
        }

        $this->command?->info("catalogue ready: {$made} products, ".count($categoryIds).' categories');
    }
}
