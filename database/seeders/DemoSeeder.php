<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * TEMPORARY demo data — used only for local screenshots and manual QA.
 * Never run this on the live store.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $men = Category::where('slug', 'men')->first();
        $women = Category::where('slug', 'women')->first();
        $kids = Category::where('slug', 'kids')->first();

        $items = [
            ['تيشيرت قطن أوفرسايز', 'Oversized Cotton Tee', $men, 450, 600, ['#2b2b2b', '#efe9df', '#5b6b4a'], ['S', 'M', 'L', 'XL'], true],
            ['قميص كتان صيفي', 'Linen Summer Shirt', $men, 890, null, ['#dfd6c4', '#3b4a5a'], ['M', 'L', 'XL'], false],
            ['بنطلون واسع بيج', 'Wide Leg Trousers', $men, 1150, 1400, ['#c9b79c', '#2b2b2b'], ['30', '32', '34', '36'], false],
            ['جاكيت شتوي مبطن', 'Padded Winter Jacket', $men, 2400, 2900, ['#1f2a30', '#5b4a3a'], ['M', 'L', 'XL'], true],
            ['فستان ميدي ساتان', 'Satin Midi Dress', $women, 1650, 2100, ['#7a2f3a', '#1d1d22'], ['S', 'M', 'L'], true],
            ['بلوزة كتف مكشوف', 'Off-shoulder Blouse', $women, 720, null, ['#efe9df', '#9c7a5b'], ['S', 'M', 'L'], false],
            ['طقم رياضي نسائي', 'Women Tracksuit Set', $women, 1350, 1600, ['#3a3f47', '#8d6a7a'], ['S', 'M', 'L'], false],
            ['هودي أطفال قطن', 'Kids Cotton Hoodie', $kids, 480, 620, ['#c85b3a', '#2f4f6b', '#e2d9c8'], ['2-3Y', '4-5Y', '6-7Y'], true],
            ['طقم بناتي كاروهات', 'Girls Checkered Set', $kids, 590, null, ['#8a6f9c', '#c96f5a'], ['4-5Y', '6-7Y'], false],
        ];

        foreach ($items as $index => [$nameAr, $nameEn, $category, $price, $compare, $colors, $sizes, $featured]) {
            $product = Product::create([
                'category_id' => $category?->id,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'slug' => Product::makeSlug($nameEn),
                'sku' => 'SKU-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'description_ar' => 'قطعة من تشكيلة الموسم، قماش مريح وخياطة نظيفة. المقاسات المتاحة ظاهرة تحت، ولو محتاج مساعدة في اختيار مقاسك كلمنا.',
                'description_en' => 'A season piece with a comfortable fabric and clean stitching. Available sizes are listed below.',
                'price' => $price,
                'compare_price' => $compare,
                'stock' => 0,
                'is_active' => true,
                'is_featured' => $featured,
            ]);

            foreach ($sizes as $size) {
                foreach ($colors as $hex) {
                    $product->variants()->create([
                        'size' => $size,
                        'color_ar' => $this->colorAr($hex),
                        'color_en' => $this->colorEn($hex),
                        'color_hex' => $hex,
                        'stock' => random_int(2, 9),
                        'price_adjust' => 0,
                    ]);
                }
            }

            $product->update(['stock' => (int) $product->variants()->sum('stock')]);

            foreach ($colors as $i => $hex) {
                $path = $this->image($hex, $nameEn, $i);
                $product->images()->create(['path' => $path, 'sort_order' => $i]);
            }
        }
    }

    protected function colorAr(string $hex): string
    {
        return match ($hex) {
            '#2b2b2b', '#1d1d22', '#3a3f47' => 'أسود',
            '#efe9df', '#dfd6c4', '#e2d9c8' => 'بيج',
            '#5b6b4a' => 'زيتي',
            '#3b4a5a', '#2f4f6b', '#1f2a30' => 'كحلي',
            '#c9b79c', '#9c7a5b' => 'بني فاتح',
            '#7a2f3a' => 'نبيتي',
            '#8d6a7a', '#8a6f9c' => 'موف',
            '#c85b3a', '#c96f5a' => 'طوبي',
            default => 'متعدد',
        };
    }

    protected function colorEn(string $hex): string
    {
        return match ($this->colorAr($hex)) {
            'أسود' => 'Black',
            'بيج' => 'Beige',
            'زيتي' => 'Olive',
            'كحلي' => 'Navy',
            'بني فاتح' => 'Tan',
            'نبيتي' => 'Burgundy',
            'موف' => 'Mauve',
            'طوبي' => 'Terracotta',
            default => 'Mixed',
        };
    }

    protected function image(string $hex, string $label, int $index): string
    {
        $w = 900;
        $h = 1200;
        $img = imagecreatetruecolor($w, $h);

        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
        $base = imagecolorallocate($img, $r, $g, $b);
        imagefill($img, 0, 0, $base);

        // soft light wash
        for ($y = 0; $y < $h; $y++) {
            $alpha = (int) (110 * ($y / $h));
            $shade = imagecolorallocatealpha($img, 255, 255, 255, 127 - (int) ($alpha / 2));
            imageline($img, 0, $y, $w, $y, $shade);
        }

        // garment silhouette
        $silhouette = imagecolorallocatealpha($img, 20, 18, 16, 95);
        imagefilledrectangle($img, (int) ($w * 0.28), (int) ($h * 0.28), (int) ($w * 0.72), (int) ($h * 0.86), $silhouette);
        imagefilledellipse($img, (int) ($w * 0.5), (int) ($h * 0.28), (int) ($w * 0.22), (int) ($h * 0.10), $silhouette);

        $dir = public_path('uploads/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = 'demo-'.md5($label.$index).'.png';
        imagepng($img, $dir.'/'.$name, 9);
        imagedestroy($img);

        return 'uploads/products/'.$name;
    }
}
