<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ locale_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('js-motion');</script>
    <title>@yield('title', store_name())</title>
    <meta name="description" content="@yield('meta_description', setting('tagline_'.app()->getLocale()) ?? '')">
    <meta name="theme-color" content="#14110e">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Manrope:wght@300;400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=20261219b">
</head>
<body class="page-@yield('body_class', 'default')">
<a class="skip-link" href="#main">{{ __('shop.common.skip') }}</a>

<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__note">{{ setting('tagline_'.app()->getLocale()) ?: __('shop.common.free_shipping_note') }}</span>
        <div class="topbar__links">
            @if (setting('phone'))
                <a href="tel:{{ setting('phone') }}" class="topbar__link" dir="ltr">{{ setting('phone') }}</a>
            @endif
            <a href="{{ route('lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="topbar__link topbar__lang">
                {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
            </a>
        </div>
    </div>
</div>

<header class="header" data-header>
    <div class="container header__inner">
        <button class="icon-btn header__burger" type="button" aria-label="{{ __('shop.common.menu') }}" aria-expanded="false" data-nav-toggle>
            <span></span><span></span><span></span>
        </button>

        <a href="{{ route('home') }}" class="brand">
            <span class="brand__mark">{{ mb_substr(store_name(), 0, 1) }}</span>
            <span class="brand__name">{{ store_name() }}</span>
        </a>

        <nav class="nav" data-nav aria-label="{{ __('shop.common.menu') }}">
            <a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}">{{ __('shop.nav.home') }}</a>
            <a href="{{ route('products.index') }}" class="nav__link {{ request()->routeIs('products.*') && ! request('gender') ? 'is-active' : '' }}">{{ __('shop.nav.shop') }}</a>
            <a href="{{ route('categories.index') }}" class="nav__link {{ request()->routeIs('categories.*') ? 'is-active' : '' }}">{{ __('shop.nav.categories') }}</a>
            <a href="{{ route('products.index', ['gender' => 'men']) }}" class="nav__link {{ request('gender') === 'men' ? 'is-active' : '' }}">{{ __('shop.gender.men') }}</a>
            <a href="{{ route('products.index', ['gender' => 'women']) }}" class="nav__link {{ request('gender') === 'women' ? 'is-active' : '' }}">{{ __('shop.gender.women') }}</a>
            <a href="{{ route('products.index', ['tag' => 'sale']) }}" class="nav__link nav__link--sale {{ request('tag') === 'sale' ? 'is-active' : '' }}">{{ __('shop.nav.sale') }}</a>
            <a href="{{ route('about') }}" class="nav__link {{ request()->routeIs('about') ? 'is-active' : '' }}">{{ __('shop.nav.about') }}</a>
            <a href="{{ route('contact') }}" class="nav__link {{ request()->routeIs('contact') ? 'is-active' : '' }}">{{ __('shop.nav.contact') }}</a>
            <a href="{{ route('faq') }}" class="nav__link {{ request()->routeIs('faq') ? 'is-active' : '' }}">{{ __('shop.nav.faq') }}</a>
        </nav>

        <div class="header__actions">
            <form action="{{ route('products.index') }}" method="get" class="header__search" role="search">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('shop.common.search') }}" aria-label="{{ __('shop.common.search') }}">
                <button type="submit" aria-label="{{ __('shop.common.search') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </button>
            </form>

            <a href="{{ route('wishlist.index') }}" class="icon-btn icon-btn--badge" aria-label="{{ __('shop.nav.wishlist') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 20s-7-4.35-7-9.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 7 3.5C19 15.65 12 20 12 20Z"/></svg>
                @if (! empty($wishlistCount))
                    <span class="icon-btn__count" data-wishlist-count>{{ $wishlistCount }}</span>
                @endif
            </a>

            @auth
                <div class="account-menu" data-account-menu>
                    <button class="icon-btn" type="button" aria-haspopup="true" aria-expanded="false" data-account-toggle aria-label="{{ __('shop.account.title') }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8.5" r="3.5"/><path d="M5 20c1.2-3.6 3.8-5.2 7-5.2s5.8 1.6 7 5.2"/></svg>
                    </button>
                    <div class="account-menu__panel">
                        <span class="account-menu__name">{{ auth()->user()->name }}</span>
                        <a href="{{ route('account.index') }}">{{ __('shop.account.title') }}</a>
                        <a href="{{ route('account.orders') }}">{{ __('shop.account.orders') }}</a>
                        <a href="{{ route('wishlist.index') }}">{{ __('shop.nav.wishlist') }}</a>
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}">{{ __('shop.account.admin') }}</a>
                        @endif
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit">{{ __('shop.nav.logout') }}</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="header__login">{{ __('shop.nav.login') }}</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="icon-btn cart-btn" aria-label="{{ __('shop.nav.cart') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 7h12l-1.2 12H7.2L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                @if ($cartCount = \App\Support\Cart::count())
                    <span class="cart-btn__count">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </div>
</header>

<main id="main">
    <div class="container">
        @include('store.partials.flash')
    </div>
    @yield('content')
</main>

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a href="{{ route('home') }}" class="brand brand--footer">
                <span class="brand__mark">{{ mb_substr(store_name(), 0, 1) }}</span>
                <span class="brand__name">{{ store_name() }}</span>
            </a>
            <p class="footer__text">{{ setting('about_'.app()->getLocale()) ?: __('shop.footer.about_default') }}</p>
            <div class="footer__social">
                @if (setting('facebook'))<a href="{{ setting('facebook') }}" target="_blank" rel="noopener">Facebook</a>@endif
                @if (setting('instagram'))<a href="{{ setting('instagram') }}" target="_blank" rel="noopener">Instagram</a>@endif
                @if (setting('tiktok'))<a href="{{ setting('tiktok') }}" target="_blank" rel="noopener">TikTok</a>@endif
            </div>
        </div>
        <div class="footer__col">
            <h4>{{ __('shop.footer.shop') }}</h4>
            <a href="{{ route('products.index') }}">{{ __('shop.nav.shop') }}</a>
            <a href="{{ route('categories.index') }}">{{ __('shop.nav.categories') }}</a>
            <a href="{{ route('products.index', ['tag' => 'sale']) }}">{{ __('shop.nav.sale') }}</a>
            <a href="{{ route('wishlist.index') }}">{{ __('shop.nav.wishlist') }}</a>
        </div>
        <div class="footer__col">
            <h4>{{ __('shop.footer.help') }}</h4>
            <a href="{{ route('track.form') }}">{{ __('shop.nav.track') }}</a>
            <a href="{{ route('faq') }}">{{ __('shop.nav.faq') }}</a>
            <a href="{{ route('about') }}">{{ __('shop.nav.about') }}</a>
            <a href="{{ route('contact') }}">{{ __('shop.nav.contact') }}</a>
        </div>
        <div class="footer__col">
            <h4>{{ __('shop.footer.contact') }}</h4>
            @if (setting('phone'))<a href="tel:{{ setting('phone') }}" dir="ltr">{{ setting('phone') }}</a>@endif
            @if (setting('whatsapp'))<a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" target="_blank" rel="noopener" dir="ltr">{{ setting('whatsapp') }}</a>@endif
            @if (setting('email'))<a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a>@endif
            @if (setting('address_'.app()->getLocale()))<span class="footer__muted">{{ setting('address_'.app()->getLocale()) }}</span>@endif
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <span>&copy; {{ date('Y') }} {{ store_name() }} — {{ __('shop.footer.rights') }}</span>
            <span class="footer__credit">Designed by Eng. Mahmoud Negm</span>
        </div>
    </div>
</footer>

<script src="{{ asset('vendor/lenis.min.js') }}" defer></script>
<script src="{{ asset('js/app.js') }}?v=20261219b" defer></script>
</body>
</html>
