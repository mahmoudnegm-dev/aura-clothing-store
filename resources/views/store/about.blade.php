@extends('layouts.store')

@section('title', __('shop.nav.about').' — '.store_name())

@section('content')
    <div class="page-hero">
        <div class="container">
            <span class="eyebrow">{{ __('shop.nav.about') }}</span>
            <h1 class="page-title" style="margin-top:12px">{{ store_name() }}</h1>
            <p class="lead" style="margin-top:12px">{{ setting('tagline_'.app()->getLocale()) ?: __('shop.home.lead') }}</p>
        </div>
    </div>

    <div class="container two-col">
        <div class="prose">
            @if (setting('about_'.app()->getLocale()))
                <p>{!! nl2br(e(setting('about_'.app()->getLocale()))) !!}</p>
            @else
                <p>{{ __('shop.about.empty') }}</p>
            @endif
        </div>
        <div class="card">
            <h3>{{ __('shop.footer.contact') }}</h3>
            <div class="info-list" style="margin-top:14px">
                @if (setting('phone'))
                    <div class="info-list__item">
                        <span class="info-list__label">{{ __('shop.checkout.phone') }}</span>
                        <a href="tel:{{ setting('phone') }}" dir="ltr">{{ setting('phone') }}</a>
                    </div>
                @endif
                @if (setting('email'))
                    <div class="info-list__item">
                        <span class="info-list__label">{{ __('shop.checkout.email') }}</span>
                        <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a>
                    </div>
                @endif
                @if (setting('address_'.app()->getLocale()))
                    <div class="info-list__item">
                        <span class="info-list__label">{{ __('shop.checkout.address') }}</span>
                        <span>{{ setting('address_'.app()->getLocale()) }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
