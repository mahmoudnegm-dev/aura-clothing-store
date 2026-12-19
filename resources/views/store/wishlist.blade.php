@extends('layouts.store')

@section('title', __('shop.wishlist.title').' — '.store_name())
@section('body_class', 'wishlist-page')

@section('content')
    <section class="section section--tight">
        <div class="container">
            <header class="page-head">
                <div>
                    <span class="eyebrow">{{ __('shop.wishlist.eyebrow') }}</span>
                    <h1>{{ __('shop.wishlist.title') }}</h1>
                    <p class="lead">{{ __('shop.wishlist.lead') }}</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn--ghost">{{ __('shop.account.keep_shopping') }}</a>
            </header>

            @if ($products->isEmpty())
                <div class="empty empty--lg">
                    <h2>{{ __('shop.wishlist.empty') }}</h2>
                    <p>{{ __('shop.wishlist.empty_lead') }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn--accent">{{ __('shop.account.start_shopping') }}</a>
                </div>
            @else
                <div class="grid grid--products">
                    @foreach ($products as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
