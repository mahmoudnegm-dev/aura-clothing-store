<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait CreatesShopData
{
    protected function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@test.local',
            'password' => Hash::make('secret-password'),
            'is_admin' => true,
        ]);
    }

    protected function category(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name_ar' => 'رجالي',
            'name_en' => 'Men',
            'slug' => 'men',
            'is_active' => true,
            'sort_order' => 1,
        ], $overrides));
    }

    protected function product(array $overrides = [], array $variants = []): Product
    {
        $product = Product::create(array_merge([
            'name_ar' => 'تيشيرت قطن',
            'name_en' => 'Cotton T-shirt',
            'slug' => 'cotton-tshirt',
            'price' => 500,
            'compare_price' => null,
            'stock' => 10,
            'is_active' => true,
            'is_featured' => false,
        ], $overrides));

        foreach ($variants as $variant) {
            $product->variants()->create(array_merge([
                'size' => 'M',
                'color_ar' => 'أسود',
                'color_en' => 'Black',
                'color_hex' => '#000000',
                'stock' => 5,
                'price_adjust' => 0,
            ], $variant));
        }

        return $product->fresh();
    }

    protected function setting(string $key, string $value): void
    {
        Setting::put($key, $value);
    }

    protected function order(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'ORD-'.now()->format('ymd').'-0001',
            'customer_name' => 'محمود',
            'customer_phone' => '01005824568',
            'governorate' => 'المنوفية',
            'city' => 'أشمون',
            'address' => 'شارع الجمهورية 12',
            'subtotal' => 500,
            'discount' => 0,
            'shipping' => 0,
            'total' => 500,
            'payment_method' => 'cod',
            'status' => 'pending',
        ], $overrides));
    }
}
