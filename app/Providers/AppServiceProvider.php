<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.store', function ($view) {
            $categories = collect();
            if (Schema::hasTable('categories')) {
                $categories = Category::active()->orderBy('sort_order')->get();
            }

            $wishlistCount = 0;
            $wishlistIds = [];
            if (Auth::check() && Schema::hasTable('wishlists')) {
                $wishlistIds = Wishlist::where('user_id', Auth::id())->pluck('product_id')->all();
                $wishlistCount = count($wishlistIds);
            }

            $view->with([
                'navCategories' => $categories,
                'wishlistCount' => $wishlistCount,
                'wishlistIds' => $wishlistIds,
            ]);
        });

        View::composer(['store.partials.product-card', 'store.wishlist'], function ($view) {
            $ids = [];
            if (Auth::check() && Schema::hasTable('wishlists')) {
                $ids = Wishlist::where('user_id', Auth::id())->pluck('product_id')->all();
            }
            $view->with('wishlistIds', $ids);
        });
    }
}
