@extends('layouts.store')

@section('title', __('shop.faq.title').' — '.store_name())
@section('body_class', 'faq-page')

@section('content')
    <section class="section section--tight">
        <div class="container">
            <header class="page-head">
                <div>
                    <span class="eyebrow">{{ __('shop.faq.eyebrow') }}</span>
                    <h1>{{ __('shop.faq.title') }}</h1>
                    <p class="lead">{{ __('shop.faq.lead') }}</p>
                </div>
            </header>

            <div class="faq">
                @foreach (__('shop.faq.items') as $item)
                    <details class="faq__item">
                        <summary>{{ $item['q'] }}</summary>
                        <div class="faq__body"><p>{{ $item['a'] }}</p></div>
                    </details>
                @endforeach
            </div>

            <div class="cta-strip">
                <div>
                    <h2>{{ __('shop.faq.cta_title') }}</h2>
                    <p>{{ __('shop.faq.cta_lead') }}</p>
                </div>
                <div class="cta-strip__actions">
                    <a href="{{ route('contact') }}" class="btn btn--accent">{{ __('shop.nav.contact') }}</a>
                    <a href="{{ route('track.form') }}" class="btn btn--ghost">{{ __('shop.nav.track') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
