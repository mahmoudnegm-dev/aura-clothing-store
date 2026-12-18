<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('money')) {
    function money($amount): string
    {
        $currency = app()->getLocale() === 'ar'
            ? setting('currency_ar', 'ج.م')
            : setting('currency_en', 'EGP');

        return number_format((float) $amount, 2).' '.$currency;
    }
}

if (! function_exists('locale_dir')) {
    function locale_dir(): string
    {
        return app()->getLocale() === 'ar' ? 'rtl' : 'ltr';
    }
}

if (! function_exists('store_name')) {
    function store_name(): string
    {
        return app()->getLocale() === 'ar'
            ? (setting('store_name_ar') ?: config('app.name'))
            : (setting('store_name_en') ?: config('app.name'));
    }
}
