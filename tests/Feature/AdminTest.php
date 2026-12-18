<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\Concerns\CreatesShopData;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use CreatesShopData, RefreshDatabase;

    public function test_admin_area_requires_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_is_forbidden(): void
    {
        $user = User::create([
            'name' => 'Customer',
            'email' => 'customer@test.local',
            'password' => bcrypt('secret-password'),
            'is_admin' => false,
        ]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_log_in_and_see_dashboard(): void
    {
        $admin = $this->admin();

        $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $admin = $this->admin();

        $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.attempt'), [
                'email' => $admin->email,
                'password' => 'wrong-'.$i,
            ]);
        }

        $response = $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => 'secret-password',
        ]);

        $this->assertContains($response->getStatusCode(), [429, 302]);
        $this->assertGuest();
    }

    public function test_admin_can_create_a_product_with_variants_and_image(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name_ar' => 'جاكيت شتوي',
            'name_en' => 'Winter Jacket',
            'category_id' => $category->id,
            'price' => 1250,
            'compare_price' => 1500,
            'stock' => 0,
            'is_active' => '1',
            'is_featured' => '1',
            'description_ar' => 'جاكيت ثقيل',
            'description_en' => 'Heavy jacket',
            'images' => [UploadedFile::fake()->createWithContent('jacket.png', $this->pngFixture())],
            'variants' => [
                ['size' => 'M', 'color_ar' => 'أسود', 'color_en' => 'Black', 'color_hex' => '#000000', 'stock' => 4, 'price_adjust' => 0],
                ['size' => 'L', 'color_ar' => 'أسود', 'color_en' => 'Black', 'color_hex' => '#000000', 'stock' => 6, 'price_adjust' => 50],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name_en', 'Winter Jacket')->first();
        $this->assertNotNull($product);
        $this->assertSame(2, $product->variants()->count());
        $this->assertSame(10, $product->stock, 'product stock should be the sum of variants');
        $this->assertSame(1, $product->images()->count());
        $this->assertTrue($product->is_featured);

        $image = $product->images()->first();
        $this->assertStringStartsWith('uploads/products/', $image->path);
        $this->assertFileExists(public_path($image->path));
        $this->assertMatchesRegularExpression('/\.(jpg|webp|png)$/', $image->path, 'images must be re-encoded');

        // cleanup generated file
        File::delete(public_path($image->path));
    }

    protected function pngFixture(): string
    {
        $image = imagecreatetruecolor(60, 80);
        imagefill($image, 0, 0, imagecolorallocate($image, 190, 40, 30));
        ob_start();
        imagepng($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);

        return $bytes;
    }

    public function test_product_validation_requires_both_names_and_price(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name_ar' => '',
            'name_en' => '',
            'price' => '',
        ])->assertSessionHasErrors(['name_ar', 'name_en', 'price']);
    }

    public function test_admin_can_update_a_product_and_remove_variants(): void
    {
        $admin = $this->admin();
        $product = $this->product([], [
            ['size' => 'S', 'stock' => 2],
            ['size' => 'M', 'stock' => 3],
        ]);
        $first = $product->variants()->first();

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name_ar' => 'تيشيرت جديد',
            'name_en' => 'New T-shirt',
            'price' => 600,
            'stock' => 0,
            'is_active' => '1',
            'variants' => [
                ['id' => $first->id, 'size' => 'S', 'stock' => 7],
            ],
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('New T-shirt', $product->name_en);
        $this->assertSame(1, $product->variants()->count());
        $this->assertSame(7, $product->variants()->first()->stock);
        $this->assertSame(7, $product->stock);
    }

    public function test_admin_can_change_order_status_and_cancelling_restocks(): void
    {
        $admin = $this->admin();
        $product = $this->product([], [['size' => 'M', 'stock' => 5]]);
        $variant = $product->variants()->first();
        $order = $this->order(['order_number' => 'ORD-261218-0009', 'status' => 'pending']);
        $order->items()->create([
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'product_name_ar' => $product->name_ar,
            'product_name_en' => $product->name_en,
            'variant_label' => 'M',
            'unit_price' => 500,
            'quantity' => 2,
            'line_total' => 1000,
        ]);
        $variant->update(['stock' => 3]);

        $this->actingAs($admin)->post(route('admin.orders.status', $order), [
            'status' => 'confirmed',
            'note' => 'اتأكد بالتليفون',
        ])->assertRedirect();

        $this->assertSame('confirmed', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_history', ['order_id' => $order->id, 'status' => 'confirmed']);

        $this->actingAs($admin)->post(route('admin.orders.status', $order), [
            'status' => 'cancelled',
        ])->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $variant->fresh()->stock, 'cancelling must return items to stock');
    }

    public function test_cancelled_order_cannot_be_reopened(): void
    {
        $admin = $this->admin();
        $order = $this->order(['order_number' => 'ORD-261218-0010', 'status' => 'cancelled']);

        $this->actingAs($admin)->post(route('admin.orders.status', $order), ['status' => 'pending'])
            ->assertSessionHas('error');

        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_admin_can_approve_a_review(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        $review = Review::create([
            'product_id' => $product->id, 'customer_name' => 'منى', 'rating' => 5,
            'comment' => 'ممتاز', 'is_approved' => false,
        ]);

        $this->actingAs($admin)->post(route('admin.reviews.approve', $review))->assertRedirect();

        $this->assertTrue($review->fresh()->is_approved);
        $this->get('/product/'.$product->slug)->assertSee('ممتاز');
    }

    public function test_admin_can_update_store_settings(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.settings.update'), [
            'store_name_ar' => 'متجر النخبة',
            'store_name_en' => 'Elite Store',
            'shipping_flat' => '35',
            'currency_ar' => 'ج.م',
            'currency_en' => 'EGP',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('متجر النخبة', setting('store_name_ar'));
        $this->assertSame('35', setting('shipping_flat'));

        $this->get('/')->assertSee('متجر النخبة');
    }

    public function test_admin_can_create_a_coupon(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'welcome15',
            'type' => 'percent',
            'value' => 15,
            'min_order' => 0,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', ['code' => 'WELCOME15', 'value' => 15]);
    }

    public function test_percentage_coupon_cannot_exceed_one_hundred(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'TOOMUCH',
            'type' => 'percent',
            'value' => 150,
            'is_active' => '1',
        ])->assertSessionHasErrors('value');
    }

    public function test_admin_can_delete_a_product(): void
    {
        $admin = $this->admin();
        $product = $this->product();

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_logout_ends_the_session(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
