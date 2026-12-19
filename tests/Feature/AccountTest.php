<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function product(): Product
    {
        $category = Category::create([
            'name_ar' => 'تيشيرتات', 'name_en' => 'T-Shirts', 'slug' => 'tshirts',
            'is_active' => true, 'sort_order' => 1,
        ]);

        $product = Product::create([
            'category_id' => $category->id, 'gender' => 'men',
            'name_ar' => 'تيشيرت قطن', 'name_en' => 'Cotton Tee', 'slug' => 'cotton-tee',
            'price' => 349, 'stock' => 5, 'is_active' => true,
        ]);

        $product->variants()->create([
            'size' => 'M', 'color_ar' => 'أسود', 'color_en' => 'Black',
            'color_hex' => '#000000', 'stock' => 5, 'price_adjust' => 0,
        ]);

        return $product;
    }

    public function test_guest_cannot_open_account_pages(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $this->get('/account/orders')->assertRedirect('/login');
        $this->get('/wishlist')->assertRedirect('/login');
    }

    public function test_customer_can_register_and_lands_on_account(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahmoud Tester',
            'email' => 'customer@example.com',
            'phone' => '01012345678',
            'password' => 'secret-pass-1',
            'password_confirmation' => 'secret-pass-1',
            'terms' => '1',
        ]);

        $response->assertRedirect('/account');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'customer@example.com', 'is_admin' => false]);
    }

    public function test_registration_requires_accepted_terms(): void
    {
        $this->post('/register', [
            'name' => 'No Terms',
            'email' => 'noterms@example.com',
            'password' => 'secret-pass-1',
            'password_confirmation' => 'secret-pass-1',
        ])->assertSessionHasErrors('terms');

        $this->assertGuest();
    }

    public function test_customer_can_sign_in_and_out(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret-pass-1'), 'is_admin' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-1'])
            ->assertRedirect('/account');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret-pass-1')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'nope'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_customer_cannot_reach_admin_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/products')->assertForbidden();
    }

    public function test_wishlist_toggle_adds_and_removes(): void
    {
        $product = $this->product();
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->post('/wishlist/'.$product->id)
            ->assertRedirect();
        $this->assertDatabaseHas('wishlists', ['user_id' => $user->id, 'product_id' => $product->id]);

        $this->actingAs($user)->postJson('/wishlist/'.$product->id)
            ->assertOk()
            ->assertJson(['added' => false, 'count' => 0]);
        $this->assertDatabaseMissing('wishlists', ['user_id' => $user->id, 'product_id' => $product->id]);
    }

    public function test_wishlist_page_lists_saved_products(): void
    {
        $product = $this->product();
        $user = User::factory()->create(['is_admin' => false]);
        $user->wishlist()->create(['product_id' => $product->id]);

        $this->actingAs($user)->get('/wishlist')
            ->assertOk()
            ->assertSee('تيشيرت قطن');
    }

    public function test_account_orders_only_shows_own_orders(): void
    {
        $product = $this->product();
        $me = User::factory()->create(['is_admin' => false]);
        $other = User::factory()->create(['is_admin' => false]);

        $mine = \App\Models\Order::create([
            'user_id' => $me->id, 'order_number' => 'ORD-1', 'customer_name' => 'Me',
            'customer_phone' => '01012345678', 'address' => 'Cairo', 'total' => 349,
            'subtotal' => 349, 'status' => 'pending',
        ]);
        $theirs = \App\Models\Order::create([
            'user_id' => $other->id, 'order_number' => 'ORD-2', 'customer_name' => 'Them',
            'customer_phone' => '01098765432', 'address' => 'Giza', 'total' => 500,
            'subtotal' => 500, 'status' => 'pending',
        ]);

        $this->actingAs($me)->get('/account/orders')
            ->assertOk()
            ->assertSee($mine->order_number)
            ->assertDontSee($theirs->order_number);

        $this->actingAs($me)->get('/account/orders/'.$theirs->order_number)->assertNotFound();
    }

    public function test_profile_update_changes_name_and_phone(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'name' => 'Old Name']);

        $this->actingAs($user)->post('/account', [
            'name' => 'New Name',
            'phone' => '01011112222',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('01011112222', $user->phone);
    }

    public function test_contact_form_stores_message_and_validates(): void
    {
        $this->post('/contact', [
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'subject' => 'مقاس',
            'message' => 'عايزة أعرف المقاس المناسب ليا.',
        ])->assertRedirect();

        $this->assertDatabaseCount('contact_messages', 1);
        $this->assertSame(1, ContactMessage::query()->count());

        $this->post('/contact', ['name' => 'x'])->assertSessionHasErrors(['email', 'subject', 'message']);
    }

    public function test_categories_and_faq_pages_render(): void
    {
        $this->product();

        $this->get('/categories')->assertOk()->assertSee('تيشيرتات');
        $this->get('/faq')->assertOk()->assertSee('الشحن بياخد قد إيه');
    }

    public function test_gender_filter_returns_matching_products_only(): void
    {
        $product = $this->product();

        $this->get('/shop?gender=men')->assertOk()->assertSee('تيشيرت قطن');
        $this->get('/shop?gender=women')->assertOk()->assertDontSee('تيشيرت قطن');
    }

    public function test_catalog_seeder_is_idempotent(): void
    {
        $this->seed(\Database\Seeders\CatalogSeeder::class);
        $first = Product::query()->count();
        $this->seed(\Database\Seeders\CatalogSeeder::class);

        $this->assertSame($first, Product::query()->count());
        $this->assertGreaterThan(30, $first);
        $this->assertDatabaseHas('products', ['slug' => 'essential-cotton-tee', 'gender' => 'unisex']);
    }
}
