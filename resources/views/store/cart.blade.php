@extends('layouts.store')

@section('title', __('shop.cart.title').' — '.store_name())

@section('content')
    <div class="container page-head">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">{{ __('shop.nav.home') }}</a><span>/</span><span>{{ __('shop.cart.title') }}</span>
        </nav>
        <h1 class="page-title">{{ __('shop.cart.title') }}</h1>
    </div>

    @if (count($items) === 0)
        <div class="container section">
            <div class="empty">
                <div class="empty__icon">◌</div>
                <h3>{{ __('shop.cart.empty') }}</h3>
                <p>{{ __('shop.cart.empty_text') }}</p>
                <a href="{{ route('products.index') }}" class="btn btn--accent" style="margin-top:18px">{{ __('shop.home.cta') }}</a>
            </div>
        </div>
    @else
        <div class="container cart-wrap">
            <div>
                <div class="cart-list">
                    @foreach ($items as $item)
                        <div class="cart-row">
                            <a href="{{ route('product.show', $item['product']->slug) }}" class="cart-row__media">
                                @if ($item['product']->cover)
                                    <img src="{{ asset($item['product']->cover) }}" alt="{{ $item['product']->name }}">
                                @else
                                    <span class="cart-row__ph">{{ mb_substr($item['product']->name, 0, 1) }}</span>
                                @endif
                            </a>
                            <div>
                                <a href="{{ route('product.show', $item['product']->slug) }}" class="cart-row__name">{{ $item['product']->name }}</a>
                                @if ($item['variant'])
                                    <div class="cart-row__variant">{{ $item['variant']->label }}</div>
                                @endif
                                <div class="cart-row__price">{{ money($item['unit']) }}</div>
                            </div>
                            <div class="cart-row__actions">
                                <form method="post" action="{{ route('cart.update') }}" class="qty">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $item['key'] }}">
                                    <button type="button" data-step="-1" aria-label="-">−</button>
                                    <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="99" aria-label="{{ __('shop.cart.qty') }}"
                                           onchange="this.form.submit()">
                                    <button type="button" data-step="1" aria-label="+">+</button>
                                </form>
                                <form method="post" action="{{ route('cart.remove') }}">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $item['key'] }}">
                                    <button type="submit" class="link-btn">{{ __('shop.cart.remove') }}</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="margin-top:20px">
                    <a href="{{ route('products.index') }}" class="link-arrow">← {{ __('shop.cart.continue') }}</a>
                </div>
            </div>

            <aside class="summary card">
                <h3>{{ __('shop.cart.summary') }}</h3>

                <div class="summary__row">
                    <span>{{ __('shop.cart.subtotal') }}</span>
                    <span>{{ money($totals['subtotal']) }}</span>
                </div>

                @if ($totals['coupon'])
                    <div class="summary__row">
                        <span>{{ __('shop.cart.discount') }}</span>
                        <span style="color:var(--green)">− {{ money($totals['discount']) }}</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span class="badge-coupon">{{ $totals['coupon']->code }}</span>
                        <form method="post" action="{{ route('cart.coupon.remove') }}">
                            @csrf
                            <button type="submit" class="link-btn">{{ __('shop.cart.remove_coupon') }}</button>
                        </form>
                    </div>
                @else
                    <form method="post" action="{{ route('cart.coupon') }}" class="summary__coupon">
                        @csrf
                        <input type="text" name="code" placeholder="{{ __('shop.cart.coupon_placeholder') }}" maxlength="40">
                        <button type="submit">{{ __('shop.cart.apply') }}</button>
                    </form>
                @endif

                <div class="summary__row">
                    <span>{{ __('shop.cart.shipping') }}</span>
                    <span>{{ $totals['shipping'] > 0 ? money($totals['shipping']) : __('shop.product.shipping_free') }}</span>
                </div>

                <div class="summary__row summary__row--total">
                    <span>{{ __('shop.cart.total') }}</span>
                    <span>{{ money($totals['total']) }}</span>
                </div>

                <a href="{{ route('checkout.show') }}" class="btn btn--accent btn--block">{{ __('shop.cart.checkout') }}</a>
                <p class="summary__note">ⓘ {{ __('shop.cart.cod_note') }}</p>
            </aside>
        </div>
    @endif
@endsection
