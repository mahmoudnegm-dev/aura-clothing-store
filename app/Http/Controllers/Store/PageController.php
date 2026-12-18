<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function about()
    {
        return view('store.about');
    }

    public function contact()
    {
        return view('store.contact');
    }
}
