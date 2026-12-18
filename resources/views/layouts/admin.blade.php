<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ locale_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('admin.nav.dashboard')) · {{ store_name() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin">
<aside class="side" data-side>
    <div class="side__brand">
        <span class="side__mark">{{ mb_substr(store_name(), 0, 1) }}</span>
        <div>
            <strong>{{ store_name() }}</strong>
            <small>{{ __('admin.panel') }}</small>
        </div>
    </div>
    <nav class="side__nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">{{ __('admin.nav.dashboard') }}</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">{{ __('admin.nav.products') }}</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">{{ __('admin.nav.categories') }}</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">{{ __('admin.nav.orders') }}</a>
        <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'is-active' : '' }}">{{ __('admin.nav.coupons') }}</a>
        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}">{{ __('admin.nav.customers') }}</a>
        <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'is-active' : '' }}">{{ __('admin.nav.reviews') }}</a>
        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">{{ __('admin.nav.reports') }}</a>
        <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">{{ __('admin.nav.settings') }}</a>
    </nav>
    <div class="side__foot">
        <a href="{{ route('home') }}" target="_blank" rel="noopener">{{ __('admin.view_store') }}</a>
        <a href="{{ route('lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">{{ __('admin.logout') }}</button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="main__top">
        <button class="side-toggle" type="button" data-side-toggle aria-label="{{ __('admin.menu') }}">☰</button>
        <h1>@yield('heading')</h1>
        <div class="main__user">{{ auth()->user()->name }}</div>
    </header>

    <div class="main__body">
        @if (session('status'))
            <div class="alert alert--ok">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert--err">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert--err">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>
<script src="{{ asset('js/admin.js') }}" defer></script>
</body>
</html>
