<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::active()
            ->whereIn('id', $request->user()->wishlist()->pluck('product_id'))
            ->with(['images', 'variants', 'category'])
            ->get();

        return view('store.wishlist', compact('products'));
    }

    public function toggle(Request $request, Product $product)
    {
        $existing = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            Wishlist::create(['user_id' => $request->user()->id, 'product_id' => $product->id]);
            $added = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
                'count' => $request->user()->wishlist()->count(),
                'message' => $added ? __('shop.wishlist.added') : __('shop.wishlist.removed'),
            ]);
        }

        return back()->with('status', $added ? __('shop.wishlist.added') : __('shop.wishlist.removed'));
    }

    public function destroy(Request $request, Product $product)
    {
        Wishlist::where('user_id', $request->user()->id)->where('product_id', $product->id)->delete();

        return back()->with('status', __('shop.wishlist.removed'));
    }
}
