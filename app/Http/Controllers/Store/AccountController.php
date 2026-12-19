<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with('items')->limit(5)->get();
        $stats = [
            'orders' => $user->orders()->count(),
            'wishlist' => $user->wishlist()->count(),
            'spent' => (float) $user->orders()->where('status', '!=', 'cancelled')->sum('total'),
        ];

        return view('store.account.index', compact('user', 'orders', 'stats'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'phone' => ['nullable', 'string', 'regex:/^01[0-9]{9}$/'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'phone.regex' => __('shop.checkout.phone_invalid'),
        ]);

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? null;
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return back()->with('status', __('shop.account.saved'));
    }

    public function orders(Request $request)
    {
        $orders = $request->user()->orders()->with('items')->paginate(10);

        return view('store.account.orders', compact('orders'));
    }

    public function order(Request $request, string $orderNumber)
    {
        $order = $request->user()->orders()
            ->where('order_number', $orderNumber)
            ->with(['items', 'history'])
            ->firstOrFail();

        return view('store.order', ['order' => $order, 'fromAccount' => true]);
    }
}
