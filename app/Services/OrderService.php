<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * @param  array<string, array{product: Product, variant: ?ProductVariant, unit: float, qty: int, line_total: float}>  $items
     * @param  array{subtotal: float, discount: float, shipping: float, total: float, coupon: ?Coupon}  $totals
     */
    public static function place(array $customer, array $items, array $totals): Order
    {
        return DB::transaction(function () use ($customer, $items, $totals) {
            $order = Order::create([
                'user_id' => $customer['user_id'] ?? null,
                'order_number' => Order::nextNumber(),
                'customer_name' => $customer['name'],
                'customer_phone' => $customer['phone'],
                'customer_email' => $customer['email'] ?? null,
                'governorate' => $customer['governorate'] ?? null,
                'city' => $customer['city'] ?? null,
                'address' => $customer['address'],
                'notes' => $customer['notes'] ?? null,
                'subtotal' => $totals['subtotal'],
                'discount' => $totals['discount'],
                'shipping' => $totals['shipping'],
                'total' => $totals['total'],
                'coupon_code' => $totals['coupon']?->code,
                'payment_method' => 'cod',
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $product = $item['product'];
                $variant = $item['variant'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name_ar' => $product->name_ar,
                    'product_name_en' => $product->name_en,
                    'variant_label' => $variant?->label,
                    'unit_price' => $item['unit'],
                    'quantity' => $item['qty'],
                    'line_total' => $item['line_total'],
                ]);

                if ($variant) {
                    $variant->decrement('stock', $item['qty']);
                } else {
                    $product->decrement('stock', $item['qty']);
                }
            }

            if ($totals['coupon']) {
                $totals['coupon']->increment('used_count');
            }

            $order->history()->create(['status' => 'pending', 'note' => null]);

            return $order;
        });
    }
}
