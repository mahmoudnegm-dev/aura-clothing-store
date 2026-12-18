<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesShopData;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use CreatesShopData, RefreshDatabase;

    public function test_product_names_are_escaped_on_the_storefront(): void
    {
        $product = $this->product([
            'name_ar' => '<script>alert(1)</script>تيشيرت',
            'name_en' => '<script>alert(1)</script>Shirt',
            'description_ar' => '<img src=x onerror=alert(1)>',
            'slug' => 'xss-shirt',
        ]);

        $response = $this->get('/product/'.$product->slug);

        $response->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertDontSee('<img src=x onerror=alert(1)>', false);
        $response->assertSee('&lt;script&gt;', false);
    }

    public function test_review_comment_is_escaped(): void
    {
        $product = $this->product();
        \App\Models\Review::create([
            'product_id' => $product->id,
            'customer_name' => '<script>bad()</script>',
            'rating' => 5,
            'comment' => '<script>alert("xss")</script>',
            'is_approved' => true,
        ]);

        $this->get('/product/'.$product->slug)
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_search_term_is_escaped_and_does_not_break_the_query(): void
    {
        $this->product();

        $this->get('/shop?q='.urlencode("' OR 1=1 --"))
            ->assertOk();
    }

    public function test_cart_quantity_cannot_be_negative(): void
    {
        $product = $this->product();

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => -5])
            ->assertSessionHasErrors('qty');
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name_ar' => 'منتج',
            'name_en' => 'Product',
            'price' => 100,
            'images' => [\Illuminate\Http\UploadedFile::fake()->create('evil.php', 10, 'text/x-php')],
        ])->assertSessionHasErrors('images.0');

        $this->assertSame(0, Product::count());
    }

    public function test_tracking_rate_limit_is_applied(): void
    {
        for ($i = 0; $i < 11; $i++) {
            $response = $this->post(route('track.lookup'), [
                'order_number' => 'ORD-000000-0000',
                'phone' => '01000000000',
            ]);
        }

        $response->assertStatus(429);
    }
}
