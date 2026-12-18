<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if (in_array($locale, ['ar', 'en'], true)) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
        }

        return redirect()->back(fallback: route('home'));
    }
}
