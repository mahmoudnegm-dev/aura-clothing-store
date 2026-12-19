@extends('layouts.store')

@section('title', __('shop.categories.title').' — '.store_name())
@section('body_class', 'categories-page')

@section('content')
    <section class="section section--tight">
        <div class="container">
            <header class="page-head">
                <div>
                    <span class="eyebrow">{{ __('shop.categories.eyebrow') }}</span>
                    <h1>{{ __('shop.categories.title') }}</h1>
                    <p class="lead">{{ __('shop.categories.lead') }}</p>
                </div>
            </header>

            @if ($categories->isEmpty())
                <div class="empty empty--lg">
                    <h2>{{ __('shop.categories.empty') }}</h2>
                    <a href="{{ route('products.index') }}" class="btn btn--accent">{{ __('shop.nav.shop') }}</a>
                </div>
            @else
                <div class="cat-grid">
                    @foreach ($categories as $category)
                        <a href="{{ route('category.show', $category->slug) }}" class="cat-card" data-reveal>
                            <div class="cat-card__media">
                                @if ($category->image)
                                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy" width="800" height="600">
                                @else
                                    <span class="cat-card__ph">{{ mb_substr($category->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="cat-card__body">
                                <h2>{{ $category->name }}</h2>
                                <span class="cat-card__count">{{ trans_choice('shop.categories.products_count', $counts[$category->id] ?? 0, ['count' => $counts[$category->id] ?? 0]) }}</span>
                                @if ($category->description)
                                    <p>{{ \Illuminate\Support\Str::limit($category->description, 90) }}</p>
                                @endif
                                <span class="link-arrow">{{ __('shop.categories.browse') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="cta-strip">
                <div>
                    <h2>{{ __('shop.categories.cta_title') }}</h2>
                    <p>{{ __('shop.categories.cta_lead') }}</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn--accent">{{ __('shop.home.cta') }}</a>
            </div>
        </div>
    </section>
@endsection
