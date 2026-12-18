<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:60'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $orderId = Order::whereIn('id', session('tracked_orders', []))
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->value('id');

        Review::create([
            'product_id' => $product->id,
            'order_id' => $orderId,
            'customer_name' => $data['customer_name'],
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => false,
        ]);

        return redirect()->route('product.show', $product->slug)
            ->with('status', __('shop.product.review_thanks'));
    }
}
