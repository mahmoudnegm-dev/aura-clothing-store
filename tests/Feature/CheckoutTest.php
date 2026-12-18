<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesShopData;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use CreatesShopData, RefreshDatabase;

    protected function addToCart($product, int $qty = 1, ?int $variantId = null): void
    {
        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'variant_id' => $variantId,
            'qty' => $qty,
        ]);
    }

    protected function customerPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'محمود نجم',
            'customer_phone' => '01005824568',
            'customer_email' => 'mahmoud@example.com',
            'governorate' => 'المنوفية',
            'city' => 'أشمون',
            'address' => 'شارع الجمهورية، عمارة 12، الدور الثالث',
            'notes' => 'كلمني قبل التسليم',
            'terms' => '1',
        ], $overrides);
    }

    public function test_placing_an_order_creates_order_items_and_clears_the_cart(): void
    {
        $this->setting('shipping_flat', '30');
        $product = $this->product(['price' => 400], [['size' => 'M', 'stock' => 5]]);
        $variant = $product->variants()->first();

        $this->addToCart($product, 2, $variant->id);

        $response = $this->post(route('checkout.place'), $this->customerPayload());

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('order.show', $order->order_number));

        $this->assertSame('pending', $order->status);
        $this->assertSame('cod', $order->payment_method);
        $this->assertEquals(800.0, (float) $order->subtotal);
        $this->assertEquals(30.0, (float) $order->shipping);
        $this->assertEquals(830.0, (float) $order->total);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertEquals(0, Cart::count());

        // stock decremented on the variant
        $this->assertSame(3, $variant->fresh()->stock);
    }

    public function test_order_number_follows_the_expected_format(): void
    {
        $product = $this->product();
        $this->addToCart($product);

        $this->post(route('checkout.place'), $this->customerPayload());

        $order = Order::first();
        $this->assertMatchesRegularExpression('/^ORD-\d{6}-\d{4}$/', $order->order_number);
    }

    public function test_checkout_rejects_invalid_phone_number(): void
    {
        $product = $this->product();
        $this->addToCart($product);

        $this->post(route('checkout.place'), $this->customerPayload(['customer_phone' => '12345']))
            ->assertSessionHasErrors('customer_phone');

        $this->assertSame(0, Order::count());
    }

    public function test_checkout_requires_terms_acceptance(): void
    {
        $product = $this->product();
        $this->addToCart($product);

        $payload = $this->customerPayload();
        unset($payload['terms']);

        $this->post(route('checkout.place'), $payload)->assertSessionHasErrors('terms');
        $this->assertSame(0, Order::count());
    }

    public function test_empty_cart_cannot_checkout(): void
    {
        $this->get(route('checkout.show'))->assertRedirect(route('cart.index'));
        $this->post(route('checkout.place'), $this->customerPayload())->assertRedirect(route('cart.index'));
        $this->assertSame(0, Order::count());
    }

    public function test_order_can_be_tracked_with_order_number_and_phone(): void
    {
        $order = $this->order(['order_number' => 'ORD-261218-0001']);

        $this->post(route('track.lookup'), [
            'order_number' => $order->order_number,
            'phone' => $order->customer_phone,
        ])->assertRedirect(route('order.show', $order->order_number));

        $this->get(route('order.show', $order->order_number))
            ->assertOk()
            ->assertSee($order->order_number);
    }

    public function test_tracking_fails_with_wrong_phone(): void
    {
        $order = $this->order(['order_number' => 'ORD-261218-0002']);

        $this->post(route('track.lookup'), [
            'order_number' => $order->order_number,
            'phone' => '01000000000',
        ])->assertRedirect(route('track.form'))->assertSessionHas('error');
    }

    public function test_order_page_is_not_publicly_accessible(): void
    {
        $order = $this->order(['order_number' => 'ORD-261218-0003']);

        $this->get(route('order.show', $order->order_number))->assertRedirect(route('track.form'));
    }

    public function test_coupon_discount_is_stored_on_the_order(): void
    {
        \App\Models\Coupon::create(['code' => 'TEN', 'type' => 'percent', 'value' => 10, 'is_active' => true]);
        $product = $this->product(['price' => 1000]);

        $this->addToCart($product);
        $this->post(route('cart.coupon'), ['code' => 'TEN']);
        $this->post(route('checkout.place'), $this->customerPayload());

        $order = Order::first();
        $this->assertEquals(100.0, (float) $order->discount);
        $this->assertEquals(900.0, (float) $order->total);
        $this->assertSame('TEN', $order->coupon_code);
        $this->assertSame(1, \App\Models\Coupon::first()->used_count);
    }
}
