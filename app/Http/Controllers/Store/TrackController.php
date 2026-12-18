<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function form()
    {
        return view('store.track');
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'order_number' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $order = Order::where('order_number', strtoupper(trim($data['order_number'])))
            ->where('customer_phone', trim($data['phone']))
            ->first();

        if (! $order) {
            return redirect()->route('track.form')
                ->withInput()
                ->with('error', __('shop.track.not_found'));
        }

        session()->push('tracked_orders', $order->id);

        return redirect()->route('order.show', $order->order_number);
    }

    public function show(string $orderNumber)
    {
        $tracked = session('tracked_orders', []);

        $order = Order::where('order_number', $orderNumber)->with(['items', 'history'])->first();

        if (! $order || ! in_array($order->id, $tracked)) {
            return redirect()->route('track.form')->with('error', __('shop.track.verify_first'));
        }

        return view('store.order', compact('order'));
    }
}
