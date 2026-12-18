<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesShopData;
use Tests\TestCase;

class CartTest extends TestCase
{
    use CreatesShopData, RefreshDatabase;

    public function test_adding_a_product_stores_it_in_the_session_cart(): void
    {
        $product = $this->product();

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 2])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertEquals(2, Cart::count());
        $this->assertEquals(1000.0, Cart::subtotal());
    }

    public function test_cart_never_exceeds_variant_stock(): void
    {
        $product = $this->product([], [['size' => 'M', 'stock' => 2]]);
        $variant = $product->variants()->first();

        $this->post(route('cart.add'), ['product_id' => $product->id, 'variant_id' => $variant->id, 'qty' => 5]);

        $this->assertEquals(2, Cart::count());
    }

    public function test_out_of_stock_product_cannot_be_added(): void
    {
        $product = $this->product(['stock' => 0]);

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1])
            ->assertSessionHas('error');

        $this->assertEquals(0, Cart::count());
    }

    public function test_percentage_coupon_reduces_the_total(): void
    {
        $product = $this->product(['price' => 1000]);
        $this->setting('shipping_flat', '0');

        Coupon::create(['code' => 'SAVE10', 'type' => 'percent', 'value' => 10, 'is_active' => true]);

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1]);
        $this->post(route('cart.coupon'), ['code' => 'save10'])->assertSessionHas('status');

        $totals = Cart::totals();
        $this->assertEquals(100.0, $totals['discount']);
        $this->assertEquals(900.0, $totals['total']);
    }

    public function test_coupon_below_minimum_order_is_rejected(): void
    {
        $product = $this->product(['price' => 200]);
        Coupon::create(['code' => 'BIG', 'type' => 'fixed', 'value' => 50, 'min_order' => 500, 'is_active' => true]);

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1]);
        $this->post(route('cart.coupon'), ['code' => 'BIG'])->assertSessionHas('error');

        $this->assertEquals(0.0, Cart::totals()['discount']);
    }

    public function test_expired_coupon_is_rejected(): void
    {
        $product = $this->product();
        Coupon::create([
            'code' => 'OLD', 'type' => 'percent', 'value' => 20,
            'is_active' => true, 'expires_at' => now()->subDay(),
        ]);

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1]);
        $this->post(route('cart.coupon'), ['code' => 'OLD'])->assertSessionHas('error');
    }

    public function test_shipping_is_added_to_totals(): void
    {
        $product = $this->product(['price' => 300]);
        $this->setting('shipping_flat', '45');

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1]);

        $totals = Cart::totals();
        $this->assertEquals(45.0, $totals['shipping']);
        $this->assertEquals(345.0, $totals['total']);
    }

    public function test_free_shipping_threshold_removes_shipping(): void
    {
        $product = $this->product(['price' => 900]);
        $this->setting('shipping_flat', '45');
        $this->setting('free_shipping_threshold', '800');

        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1]);

        $this->assertEquals(0.0, Cart::totals()['shipping']);
    }

    public function test_updating_and_removing_cart_items(): void
    {
        $product = $this->product();
        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 2]);

        $key = $product->id.':0';
        $this->post(route('cart.update'), ['key' => $key, 'qty' => 4]);
        $this->assertEquals(4, Cart::count());

        $this->post(route('cart.remove'), ['key' => $key]);
        $this->assertEquals(0, Cart::count());
    }
}
