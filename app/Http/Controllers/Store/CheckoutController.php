<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use App\Support\Cart;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show()
    {
        $items = Cart::items();
        if (count($items) === 0) {
            return redirect()->route('cart.index')->with('error', __('shop.cart.empty'));
        }

        $totals = Cart::totals();

        return view('store.checkout', compact('items', 'totals'));
    }

    public function place(Request $request)
    {
        $items = Cart::items();
        if (count($items) === 0) {
            return redirect()->route('cart.index')->with('error', __('shop.cart.empty'));
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'min:3', 'max:80'],
            'customer_phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'governorate' => ['required', 'string', 'max:60'],
            'city' => ['required', 'string', 'max:60'],
            'address' => ['required', 'string', 'min:8', 'max:400'],
            'notes' => ['nullable', 'string', 'max:500'],
            'terms' => ['accepted'],
        ], [
            'customer_phone.regex' => __('shop.checkout.phone_invalid'),
            'terms.accepted' => __('shop.checkout.terms_required'),
        ]);

        $totals = Cart::totals();
        $order = OrderService::place([
            'name' => $data['customer_name'],
            'phone' => $data['customer_phone'],
            'email' => $data['customer_email'] ?? null,
            'governorate' => $data['governorate'],
            'city' => $data['city'],
            'address' => $data['address'],
            'notes' => $data['notes'] ?? null,
            'user_id' => $request->user()?->id,
        ], $items, $totals);

        Cart::clear();
        session()->push('tracked_orders', $order->id);

        return redirect()->route('order.show', $order->order_number)
            ->with('status', __('shop.checkout.placed', ['number' => $order->order_number]));
    }
}
