@extends('layouts.store')

@section('title', __('shop.nav.contact').' — '.store_name())

@section('content')
    <div class="page-hero">
        <div class="container">
            <span class="eyebrow">{{ __('shop.nav.contact') }}</span>
            <h1 class="page-title" style="margin-top:12px">{{ __('shop.contact.title') }}</h1>
            <p class="lead" style="margin-top:12px">{{ __('shop.contact.lead') }}</p>
        </div>
    </div>

    <div class="container two-col">
        <div class="card">
            <h3>{{ __('shop.contact.channels') }}</h3>
            <div class="info-list" style="margin-top:14px">
                @if (setting('phone'))
                    <div class="info-list__item">
                        <span class="info-list__label">{{ __('shop.checkout.phone') }}</span>
                        <a href="tel:{{ setting('phone') }}" dir="ltr">{{ setting('phone') }}</a>
                    </div>
                @endif
                @if (setting('whatsapp'))
                    <div class="info-list__item">
                        <span class="info-list__label">WhatsApp</span>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" target="_blank" rel="noopener" dir="ltr">{{ setting('whatsapp') }}</a>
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
            @if (! setting('phone') && ! setting('whatsapp') && ! setting('email'))
                <p class="muted" style="margin-top:14px;font-size:14px">{{ __('shop.contact.empty') }}</p>
            @endif
        </div>
        <div class="card">
            <h3>{{ __('shop.contact.hours') }}</h3>
            <p class="muted" style="margin-top:10px;font-size:14px">{{ __('shop.contact.hours_text') }}</p>
            <a href="{{ route('track.form') }}" class="btn btn--ghost" style="margin-top:16px">{{ __('shop.nav.track') }}</a>
        </div>
    </div>
@endsection
