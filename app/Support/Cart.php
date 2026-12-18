<?php

namespace App\Support;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;

class Cart
{
    protected const KEY = 'cart';

    public static function raw(): array
    {
        return session()->get(self::KEY, ['items' => [], 'coupon' => null]);
    }

    protected static function save(array $data): void
    {
        session()->put(self::KEY, $data);
        session()->save();
    }

    /** @return array{0: bool, 1: string} */
    public static function add(int $productId, ?int $variantId = null, int $qty = 1): array
    {
        $product = Product::active()->find($productId);
        if (! $product) {
            return [false, __('shop.cart.unavailable')];
        }

        $qty = max(1, min($qty, 99));
        $variant = null;

        if ($variantId) {
            $variant = $product->variants()->find($variantId);
            if (! $variant) {
                return [false, __('shop.cart.unavailable')];
            }
            $available = (int) $variant->stock;
        } else {
            $available = (int) $product->stock;
        }

        if ($available < 1) {
            return [false, __('shop.cart.out_of_stock')];
        }

        $data = static::raw();
        $key = $product->id.':'.($variantId ?? 0);
        $current = (int) ($data['items'][$key]['qty'] ?? 0);
        $new = min($current + $qty, $available);

        $data['items'][$key] = [
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
            'qty' => $new,
        ];
        static::save($data);

        return [true, $new < $current + $qty ? __('shop.cart.clamped', ['count' => $new]) : __('shop.cart.added')];
    }

    public static function update(string $key, int $qty): void
    {
        $data = static::raw();
        if (! isset($data['items'][$key])) {
            return;
        }
        if ($qty < 1) {
            unset($data['items'][$key]);
        } else {
            $data['items'][$key]['qty'] = min($qty, 99);
        }
        static::save($data);
    }

    public static function remove(string $key): void
    {
        $data = static::raw();
        unset($data['items'][$key]);
        static::save($data);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return (int) array_sum(array_map(fn ($row) => (int) $row['qty'], static::raw()['items']));
    }

    /** @return array<string, array{key: string, product: Product, variant: ?ProductVariant, unit: float, qty: int, line_total: float}> */
    public static function items(): array
    {
        $data = static::raw();
        $items = [];
        $changed = false;

        foreach ($data['items'] as $key => $row) {
            $product = Product::with('images')->find($row['product_id']);
            if (! $product || ! $product->is_active) {
                unset($data['items'][$key]);
                $changed = true;
                continue;
            }

            $variant = ! empty($row['variant_id']) ? $product->variants()->find($row['variant_id']) : null;
            $available = $variant ? (int) $variant->stock : (int) $product->stock;
            $qty = (int) $row['qty'];

            if ($qty > $available) {
                $qty = max(0, $available);
                if ($qty === 0) {
                    unset($data['items'][$key]);
                } else {
                    $data['items'][$key]['qty'] = $qty;
                }
                $changed = true;
                if ($qty === 0) {
                    continue;
                }
            }

            $unit = (float) $product->price + ($variant ? (float) $variant->price_adjust : 0);
            $items[$key] = [
                'key' => (string) $key,
                'product' => $product,
                'variant' => $variant,
                'unit' => round($unit, 2),
                'qty' => $qty,
                'line_total' => round($unit * $qty, 2),
            ];
        }

        if ($changed) {
            static::save($data);
        }

        return $items;
    }

    public static function subtotal(): float
    {
        return round((float) array_sum(array_column(static::items(), 'line_total')), 2);
    }

    public static function coupon(): ?Coupon
    {
        $code = static::raw()['coupon'] ?? null;
        if (! $code) {
            return null;
        }

        return Coupon::where('code', $code)->first();
    }

    /** @return array{0: bool, 1: string} */
    public static function applyCoupon(string $code): array
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();
        if (! $coupon) {
            return [false, __('shop.cart.coupon_invalid')];
        }
        if (! $coupon->isUsableAt(static::subtotal())) {
            return [false, __('shop.cart.coupon_not_applicable')];
        }

        $data = static::raw();
        $data['coupon'] = $coupon->code;
        static::save($data);

        return [true, __('shop.cart.coupon_applied')];
    }

    public static function removeCoupon(): void
    {
        $data = static::raw();
        $data['coupon'] = null;
        static::save($data);
    }

    /** @return array{subtotal: float, discount: float, shipping: float, total: float, coupon: ?Coupon} */
    public static function totals(): array
    {
        $subtotal = static::subtotal();
        $coupon = static::coupon();
        $discount = 0.0;

        if ($coupon && $coupon->isUsableAt($subtotal)) {
            $discount = $coupon->discountFor($subtotal);
        } elseif ($coupon) {
            static::removeCoupon();
            $coupon = null;
        }

        $flat = (float) setting('shipping_flat', '0');
        $freeOver = setting('free_shipping_threshold');
        $shipping = $subtotal > 0 ? $flat : 0.0;
        if ($freeOver !== null && $freeOver !== '' && $subtotal >= (float) $freeOver) {
            $shipping = 0.0;
        }

        return [
            'subtotal' => $subtotal,
            'discount' => round($discount, 2),
            'shipping' => round($shipping, 2),
            'total' => round($subtotal - $discount + $shipping, 2),
            'coupon' => $coupon,
        ];
    }
}
