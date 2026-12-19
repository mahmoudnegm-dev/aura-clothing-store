@extends('layouts.store')

@section('title', store_name().' — '.(setting('tagline_'.app()->getLocale()) ?: __('shop.home.title_suffix')))
@section('body_class', 'home')

@section('content')
    @php
        $heroProduct = $featured->first();
        $heroImage = $heroProduct?->cover;
    @endphp
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__copy">
                <span class="eyebrow">{{ __('shop.home.eyebrow') }}</span>
                <h1 class="hero__title">{!! __('shop.home.title', ['store' => e(store_name())]) !!}</h1>
                <p class="lead">{{ setting('tagline_'.app()->getLocale()) ?: __('shop.home.lead') }}</p>
                <div class="hero__actions">
                    <a href="{{ route('products.index') }}" class="btn btn--accent">{{ __('shop.home.cta') }}</a>
                    <a href="{{ route('about') }}" class="btn btn--ghost">{{ __('shop.home.cta_secondary') }}</a>
                </div>
                <div class="hero__stats">
                    <div class="hero__stat">
                        <strong>{{ $categories->count() }}</strong>
                        <span>{{ __('shop.home.stat_categories') }}</span>
                    </div>
                    <div class="hero__stat">
                        <strong>{{ $latest->count() ? $latest->count() : 0 }}</strong>
                        <span>{{ __('shop.home.stat_products') }}</span>
                    </div>
                    <div class="hero__stat">
                        <strong>{{ __('shop.home.stat_cod') }}</strong>
                        <span>{{ __('shop.home.stat_cod_label') }}</span>
                    </div>
                </div>
            </div>
            <div class="hero__media">
                <div class="hero__frame">
                    @if ($heroImage)
                        <img src="{{ asset($heroImage) }}" alt="{{ $heroProduct->name }}" width="800" height="1000">
                    @else
                        <div class="hero__art"><span>{{ mb_substr(store_name(), 0, 1) }}</span></div>
                    @endif
                </div>
                @if ($heroProduct)
                    <a href="{{ route('product.show', $heroProduct->slug) }}" class="hero__badge">
                        <strong>{{ $heroProduct->name }}</strong>
                        <span>{{ money($heroProduct->price) }}</span>
                    </a>
                @else
                    <div class="hero__badge">
                        <strong>{{ __('shop.home.badge_title') }}</strong>
                        <span>{{ __('shop.home.badge_sub') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="marquee" aria-hidden="true">
        <div class="marquee__track">
            <span>{{ __('shop.home.marquee') }}</span>
            <span>{{ __('shop.home.marquee') }}</span>
        </div>
    </div>

    @if ($categories->count())
        <section class="section">
            <div class="container">
                <div class="section__head">
                    <div>
                        <span class="eyebrow">{{ __('shop.home.categories_eyebrow') }}</span>
                        <h2 class="section__title">{{ __('shop.home.categories_title') }}</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="link-arrow">{{ __('shop.common.view_all') }}</a>
                </div>
                <div class="cat-grid">
                    @foreach ($categories as $category)
                        <a href="{{ route('category.show', $category->slug) }}" class="cat-card">
                            @if ($category->image)
                                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                            @else
                                <span class="cat-card__initial" aria-hidden="true">{{ mb_substr($category->name, 0, 1) }}</span>
                            @endif
                            <div class="cat-card__body">
                                <div>
                                    <div class="cat-card__name">{{ $category->name }}</div>
                                    <div class="cat-card__count">{{ __('shop.common.products_count', ['count' => $category->products_count]) }}</div>
                                </div>
                                <span class="cat-card__arrow">→</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section section--tight">
        <div class="container">
            <div class="section__head">
                <div>
                    <span class="eyebrow">{{ __('shop.home.new_eyebrow') }}</span>
                    <h2 class="section__title">{{ __('shop.home.new_title') }}</h2>
                </div>
                @if ($latest->count())
                    <a href="{{ route('products.index') }}" class="link-arrow">{{ __('shop.common.view_all') }}</a>
                @endif
            </div>

            @if ($latest->count())
                <div class="grid grid--products">
                    @foreach ($latest as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @else
                <div class="empty">
                    <div class="empty__icon">✦</div>
                    <h3>{{ __('shop.home.empty_title') }}</h3>
                    <p>{{ __('shop.home.empty_text') }}</p>
                </div>
            @endif
        </div>
    </section>

    @if ($featured->count())
        <section class="section section--tight">
            <div class="container">
                <div class="section__head">
                    <div>
                        <span class="eyebrow">{{ __('shop.home.featured_eyebrow') }}</span>
                        <h2 class="section__title">{{ __('shop.home.featured_title') }}</h2>
                    </div>
                </div>
                <div class="grid grid--products">
                    @foreach ($featured as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section section--tight">
        <div class="container">
            <div class="cat-grid">
                <div class="card">
                    <h3>{{ __('shop.home.perk_1_title') }}</h3>
                    <p class="muted" style="margin-top:8px;font-size:14px">{{ __('shop.home.perk_1_text') }}</p>
                </div>
                <div class="card">
                    <h3>{{ __('shop.home.perk_2_title') }}</h3>
                    <p class="muted" style="margin-top:8px;font-size:14px">{{ __('shop.home.perk_2_text') }}</p>
                </div>
                <div class="card">
                    <h3>{{ __('shop.home.perk_3_title') }}</h3>
                    <p class="muted" style="margin-top:8px;font-size:14px">{{ __('shop.home.perk_3_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    @if ($reviews->count())
        <section class="section section--tight">
            <div class="container">
                <div class="section__head">
                    <div>
                        <span class="eyebrow">{{ __('shop.home.reviews_eyebrow') }}</span>
                        <h2 class="section__title">{{ __('shop.home.reviews_title') }}</h2>
                    </div>
                </div>
                <div class="cat-grid">
                    @foreach ($reviews as $review)
                        <div class="card">
                            <div class="review__stars">{{ str_repeat('★', $review->rating) }}</div>
                            <p style="margin-top:10px;font-size:14.5px;color:var(--ink-2)">{{ $review->comment }}</p>
                            <p style="margin-top:14px;font-size:12.5px;font-weight:800">{{ $review->customer_name }}</p>
                            @if ($review->product)
                                <p class="muted" style="font-size:12px">{{ $review->product->name }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
