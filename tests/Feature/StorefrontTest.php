<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesShopData;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use CreatesShopData, RefreshDatabase;

    public function test_home_page_loads_with_store_branding(): void
    {
        $this->setting('store_name_ar', 'أورا');
        $this->category();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('أورا');
        $response->assertSee('dir="rtl"', false);
    }

    public function test_home_page_shows_empty_catalog_state_without_products(): void
    {
        $this->category();

        $this->get('/')
            ->assertOk()
            ->assertSee(__('shop.home.empty_title'));
    }

    public function test_category_page_lists_only_active_products(): void
    {
        $category = $this->category();
        $this->product(['category_id' => $category->id, 'name_ar' => 'تيشيرت ظاهر', 'slug' => 'visible-shirt']);
        $this->product(['category_id' => $category->id, 'name_ar' => 'منتج مخفي', 'slug' => 'hidden-shirt', 'is_active' => false]);

        $this->get('/category/men')
            ->assertOk()
            ->assertSee('تيشيرت ظاهر')
            ->assertDontSee('منتج مخفي');
    }

    public function test_product_page_shows_sizes_colours_and_price(): void
    {
        $product = $this->product([], [
            ['size' => 'S', 'color_ar' => 'أبيض', 'color_en' => 'White', 'stock' => 3],
            ['size' => 'L', 'color_ar' => 'أزرق', 'color_en' => 'Blue', 'stock' => 0],
        ]);

        $this->get('/product/'.$product->slug)
            ->assertOk()
            ->assertSee('S')
            ->assertSee('L')
            ->assertSee('أبيض')
            ->assertSee('500.00', false);
    }

    public function test_size_filter_narrows_results(): void
    {
        $category = $this->category();
        $this->product(['category_id' => $category->id, 'name_ar' => 'قطعة مقاس كبير', 'slug' => 'large-only'], [['size' => 'XL', 'stock' => 4]]);
        $this->product(['category_id' => $category->id, 'name_ar' => 'قطعة مقاس صغير', 'slug' => 'small-only'], [['size' => 'S', 'stock' => 4]]);

        $this->get('/category/men?size=XL')
            ->assertOk()
            ->assertSee('قطعة مقاس كبير')
            ->assertDontSee('قطعة مقاس صغير');
    }

    public function test_colour_filter_narrows_results(): void
    {
        $category = $this->category();
        $this->product(['category_id' => $category->id, 'name_ar' => 'قطعة حمراء', 'slug' => 'red-one'], [['color_ar' => 'أحمر', 'color_en' => 'Red', 'stock' => 2]]);
        $this->product(['category_id' => $category->id, 'name_ar' => 'قطعة خضراء', 'slug' => 'green-one'], [['color_ar' => 'أخضر', 'color_en' => 'Green', 'stock' => 2]]);

        $this->get('/category/men?color=Red')
            ->assertOk()
            ->assertSee('قطعة حمراء')
            ->assertDontSee('قطعة خضراء');
    }

    public function test_approved_reviews_are_visible_and_pending_are_hidden(): void
    {
        $product = $this->product();

        Review::create([
            'product_id' => $product->id, 'customer_name' => 'سارة', 'rating' => 5,
            'comment' => 'جودة ممتازة', 'is_approved' => true,
        ]);
        Review::create([
            'product_id' => $product->id, 'customer_name' => 'كريم', 'rating' => 1,
            'comment' => 'تقييم مستني المراجعة', 'is_approved' => false,
        ]);

        $this->get('/product/'.$product->slug)
            ->assertOk()
            ->assertSee('جودة ممتازة')
            ->assertDontSee('تقييم مستني المراجعة');
    }

    public function test_review_submission_is_stored_unapproved(): void
    {
        $product = $this->product();

        $this->post('/product/'.$product->slug.'/review', [
            'customer_name' => 'هدى',
            'rating' => 4,
            'comment' => 'حلو جدًا',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'customer_name' => 'هدى',
            'is_approved' => false,
        ]);
    }

    public function test_language_switch_changes_direction(): void
    {
        $this->get('/lang/en')->assertRedirect();

        $this->get('/')->assertOk()->assertSee('dir="ltr"', false);
    }
}
