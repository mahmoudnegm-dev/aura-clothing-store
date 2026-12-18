@extends('layouts.store')

@section('title', __('shop.track.title').' — '.store_name())

@section('content')
    <div class="container page-head">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">{{ __('shop.nav.home') }}</a><span>/</span><span>{{ __('shop.track.title') }}</span>
        </nav>
        <h1 class="page-title">{{ __('shop.track.title') }}</h1>
        <p class="lead" style="margin-top:8px">{{ __('shop.track.lead') }}</p>
    </div>

    <div class="container two-col">
        <div class="card">
            <form method="post" action="{{ route('track.lookup') }}" style="display:flex;flex-direction:column;gap:14px">
                @csrf
                <div class="field">
                    <label for="order_number">{{ __('shop.track.order_number') }}</label>
                    <input id="order_number" type="text" name="order_number" value="{{ old('order_number') }}" required
                           placeholder="ORD-000000-0000" dir="ltr" autocomplete="off">
                    @error('order_number')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="phone">{{ __('shop.track.phone') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required dir="ltr" placeholder="01xxxxxxxxx">
                    @error('phone')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--accent btn--block">{{ __('shop.track.submit') }}</button>
            </form>
        </div>

        <div class="card">
            <h3>{{ __('shop.track.help_title') }}</h3>
            <p class="muted" style="margin-top:10px;font-size:14px">{{ __('shop.track.help_text') }}</p>
            <div class="info-list" style="margin-top:16px">
                @if (setting('phone'))
                    <div class="info-list__item">
                        <span class="info-list__label">{{ __('shop.footer.contact') }}</span>
                        <a href="tel:{{ setting('phone') }}" dir="ltr">{{ setting('phone') }}</a>
                    </div>
                @endif
                @if (setting('whatsapp'))
                    <div class="info-list__item">
                        <span class="info-list__label">WhatsApp</span>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" target="_blank" rel="noopener" dir="ltr">{{ setting('whatsapp') }}</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
