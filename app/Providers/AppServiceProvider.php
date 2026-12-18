<?php

namespace App\Providers;

use App\Models\Category;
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
                $categories = Category::active()->orderBy('sort_order')->limit(6)->get();
            }
            $view->with('navCategories', $categories);
        });
    }
}
