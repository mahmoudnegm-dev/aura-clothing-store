<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public const KEYS = [
        'store_name_ar', 'store_name_en', 'tagline_ar', 'tagline_en',
        'phone', 'whatsapp', 'email', 'address_ar', 'address_en',
        'currency_ar', 'currency_en', 'shipping_flat', 'free_shipping_threshold',
        'facebook', 'instagram', 'tiktok', 'about_ar', 'about_en',
    ];

    public function edit()
    {
        $values = [];
        foreach (self::KEYS as $key) {
            $values[$key] = setting($key, '');
        }

        return view('admin.settings', compact('values'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name_ar' => ['required', 'string', 'max:80'],
            'store_name_en' => ['required', 'string', 'max:80'],
            'tagline_ar' => ['nullable', 'string', 'max:160'],
            'tagline_en' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address_ar' => ['nullable', 'string', 'max:200'],
            'address_en' => ['nullable', 'string', 'max:200'],
            'currency_ar' => ['nullable', 'string', 'max:12'],
            'currency_en' => ['nullable', 'string', 'max:12'],
            'shipping_flat' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'facebook' => ['nullable', 'url', 'max:200'],
            'instagram' => ['nullable', 'url', 'max:200'],
            'tiktok' => ['nullable', 'url', 'max:200'],
            'about_ar' => ['nullable', 'string', 'max:3000'],
            'about_en' => ['nullable', 'string', 'max:3000'],
        ]);

        foreach (self::KEYS as $key) {
            Setting::put($key, isset($data[$key]) && $data[$key] !== '' ? (string) $data[$key] : null);
        }

        return redirect()->route('admin.settings.edit')->with('status', __('admin.saved'));
    }
}
