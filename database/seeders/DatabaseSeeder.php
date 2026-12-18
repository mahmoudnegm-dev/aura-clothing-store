<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SHOP_ADMIN_EMAIL', 'admin@example.com');
        $password = env('SHOP_ADMIN_PASSWORD');

        if (! $password) {
            $this->command?->warn('SHOP_ADMIN_PASSWORD not set — admin user not created.');
        } else {
            $admin = User::firstOrNew(['email' => $email]);
            $admin->name = env('SHOP_ADMIN_NAME', 'Store Admin');
            $admin->password = Hash::make($password);
            $admin->is_admin = true;
            $admin->save();

            $this->command?->info("Admin ready: {$email}");
        }

        $defaults = [
            'store_name_ar' => env('SHOP_NAME_AR', 'أورا'),
            'store_name_en' => env('SHOP_NAME_EN', 'AURA'),
            'tagline_ar' => 'ملابس مختارة بعناية، مقاسات وألوان واضحة، ودفع عند الاستلام.',
            'tagline_en' => 'Hand-picked clothing, clear sizes and colours, cash on delivery.',
            'currency_ar' => 'ج.م',
            'currency_en' => 'EGP',
            'shipping_flat' => '0',
        ];

        foreach ($defaults as $key => $value) {
            if (Setting::query()->where('key', $key)->doesntExist()) {
                Setting::put($key, $value);
            }
        }

        $categories = [
            ['name_ar' => 'رجالي', 'name_en' => 'Men', 'slug' => 'men', 'sort_order' => 1],
            ['name_ar' => 'حريمي', 'name_en' => 'Women', 'slug' => 'women', 'sort_order' => 2],
            ['name_ar' => 'أطفال', 'name_en' => 'Kids', 'slug' => 'kids', 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }
    }
}
