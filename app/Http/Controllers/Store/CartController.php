<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::items();
        $totals = Cart::totals();

        return view('store.cart', compact('items', 'totals'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'variant_id' => ['nullable', 'integer'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        [$ok, $message] = Cart::add((int) $data['product_id'], $data['variant_id'] ?? null, (int) ($data['qty'] ?? 1));

        return redirect()->back()->with($ok ? 'status' : 'error', $message);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:40'],
            'qty' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        Cart::update($data['key'], (int) $data['qty']);

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['key' => ['required', 'string', 'max:40']]);
        Cart::remove($data['key']);

        return redirect()->route('cart.index')->with('status', __('shop.cart.removed'));
    }

    public function coupon(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        [$ok, $message] = Cart::applyCoupon($data['code']);

        return redirect()->route('cart.index')->with($ok ? 'status' : 'error', $message);
    }

    public function removeCoupon()
    {
        Cart::removeCoupon();

        return redirect()->route('cart.index')->with('status', __('shop.cart.coupon_removed'));
    }
}
