@extends('layouts.store')

@section('title', __('shop.checkout.title').' — '.store_name())

@section('content')
    <div class="container page-head">
        @include('store.partials.demo-notice')
        <div class="steps">
            <span class="is-done">1. {{ __('shop.cart.title') }}</span>
            <span>→</span>
            <span class="is-done">2. {{ __('shop.checkout.title') }}</span>
            <span>→</span>
            <span>3. {{ __('shop.checkout.done') }}</span>
        </div>
        <h1 class="page-title">{{ __('shop.checkout.title') }}</h1>
        <p class="lead" style="margin-top:8px">{{ __('shop.checkout.lead') }}</p>
    </div>

    <form method="post" action="{{ route('checkout.place') }}" class="container checkout">
        @csrf
        <div class="card">
            <h3 style="margin-bottom:16px">{{ __('shop.checkout.details') }}</h3>
            <div class="form-grid">
                <div class="field">
                    <label for="customer_name">{{ __('shop.checkout.name') }} *</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required maxlength="80" autocomplete="name">
                    @error('customer_name')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="customer_phone">{{ __('shop.checkout.phone') }} *</label>
                    <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required maxlength="20"
                           inputmode="numeric" placeholder="01xxxxxxxxx" autocomplete="tel" dir="ltr">
                    @error('customer_phone')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="customer_email">{{ __('shop.checkout.email') }}</label>
                    <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" maxlength="120" autocomplete="email" dir="ltr">
                    @error('customer_email')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="governorate">{{ __('shop.checkout.governorate') }} *</label>
                    <input id="governorate" type="text" name="governorate" value="{{ old('governorate') }}" required maxlength="60">
                    @error('governorate')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="city">{{ __('shop.checkout.city') }} *</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" required maxlength="60">
                    @error('city')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--full">
                    <label for="address">{{ __('shop.checkout.address') }} *</label>
                    <textarea id="address" name="address" required maxlength="400">{{ old('address') }}</textarea>
                    <span class="field__hint">{{ __('shop.checkout.address_hint') }}</span>
                    @error('address')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--full">
                    <label for="notes">{{ __('shop.checkout.notes') }}</label>
                    <textarea id="notes" name="notes" maxlength="500" style="min-height:80px">{{ old('notes') }}</textarea>
                </div>
            </div>

            <h3 style="margin:24px 0 12px">{{ __('shop.checkout.payment') }}</h3>
            <label class="pay-option">
                <input type="radio" name="payment_method" value="cod" checked>
                <span>
                    <strong>{{ __('shop.checkout.cod') }}</strong>
                    <span>{{ __('shop.checkout.cod_text') }}</span>
                </span>
            </label>

            <label class="checkbox" style="margin-top:18px">
                <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                <span>{{ __('shop.checkout.terms') }}</span>
            </label>
            @error('terms')<span class="field__error">{{ $message }}</span>@enderror

            <button type="submit" class="btn btn--accent btn--block" style="margin-top:20px">{{ __('shop.checkout.place') }}</button>
        </div>

        <aside class="summary card">
            <h3>{{ __('shop.cart.summary') }}</h3>
            @foreach ($items as $item)
                <div class="mini-item">
                    <div class="mini-item__media">
                        @if ($item['product']->cover)
                            <img src="{{ asset($item['product']->cover) }}" alt="{{ $item['product']->name }}">
                        @endif
                    </div>
                    <div>
                        <div class="mini-item__name">{{ $item['product']->name }}</div>
                        <div class="mini-item__meta">
                            {{ $item['variant']?->label }} · × {{ $item['qty'] }}
                        </div>
                    </div>
                    <div class="mini-item__price">{{ money($item['line_total']) }}</div>
                </div>
            @endforeach

            <div class="summary__row" style="margin-top:14px">
                <span>{{ __('shop.cart.subtotal') }}</span>
                <span>{{ money($totals['subtotal']) }}</span>
            </div>
            @if ($totals['discount'] > 0)
                <div class="summary__row">
                    <span>{{ __('shop.cart.discount') }} @if ($totals['coupon'])({{ $totals['coupon']->code }})@endif</span>
                    <span style="color:var(--green)">− {{ money($totals['discount']) }}</span>
                </div>
            @endif
            <div class="summary__row">
                <span>{{ __('shop.cart.shipping') }}</span>
                <span>{{ $totals['shipping'] > 0 ? money($totals['shipping']) : __('shop.product.shipping_free') }}</span>
            </div>
            <div class="summary__row summary__row--total">
                <span>{{ __('shop.cart.total') }}</span>
                <span>{{ money($totals['total']) }}</span>
            </div>
        </aside>
    </form>
@endsection
