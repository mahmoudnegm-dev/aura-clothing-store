@extends('layouts.store')

@section('title', ($category ? $category->name : __('shop.nav.shop')).' — '.store_name())
@section('body_class', 'listing-page')

@section('content')
    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">{{ __('shop.nav.home') }}</a>
            <span>/</span>
            @if ($category)
                <a href="{{ route('products.index') }}">{{ __('shop.nav.shop') }}</a>
                <span>/</span>
                <span>{{ $category->name }}</span>
            @else
                <span>{{ __('shop.nav.shop') }}</span>
            @endif
        </nav>
        <div class="page-head">
            <div>
                <h1 class="page-title">{{ $category ? $category->name : __('shop.listing.title') }}</h1>
                @if ($category && $category->description)
                    <p class="lead">{{ $category->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="container listing">
        <aside class="filters" data-filters>
            <button type="button" class="filters__toggle" data-filters-toggle aria-expanded="false" aria-controls="filters-body">
                <span>{{ __('shop.filters.title') }}</span>
                <span class="caret" aria-hidden="true">▾</span>
            </button>
            <div class="filters__body" id="filters-body">
            <form method="get" action="{{ $category ? route('category.show', $category->slug) : route('products.index') }}">
                <div class="filters__group">
                    <h4>{{ __('shop.filters.search') }}</h4>
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('shop.common.search') }}"
                           style="width:100%;border:1px solid var(--line);border-radius:8px;padding:9px 11px;background:var(--paper)">
                </div>

                @if (count($sizes))
                    <div class="filters__group">
                        <h4>{{ __('shop.filters.size') }}</h4>
                        <div class="chips">
                            @foreach ($sizes as $size)
                                <label class="chip {{ ($filters['size'] ?? null) === $size ? 'is-active' : '' }}">
                                    <input type="radio" name="size" value="{{ $size }}" @checked(($filters['size'] ?? null) === $size)
                                           style="position:absolute;opacity:0;pointer-events:none">
                                    {{ $size }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (count($colors))
                    <div class="filters__group">
                        <h4>{{ __('shop.filters.color') }}</h4>
                        <div class="chips">
                            @foreach ($colors as $color)
                                <label class="chip {{ ($filters['color'] ?? null) === $color['name'] ? 'is-active' : '' }}">
                                    <input type="radio" name="color" value="{{ $color['name'] }}" @checked(($filters['color'] ?? null) === $color['name'])
                                           style="position:absolute;opacity:0;pointer-events:none">
                                    @if ($color['hex'])
                                        <span class="chip__swatch" style="background:{{ $color['hex'] }}"></span>
                                    @endif
                                    {{ $color['name'] }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="filters__group">
                    <h4>{{ __('shop.filters.price') }}</h4>
                    <div class="filters__price">
                        <input type="number" name="min" min="0" placeholder="{{ __('shop.filters.min') }}" value="{{ $filters['min'] ?? '' }}">
                        <span class="muted">—</span>
                        <input type="number" name="max" min="0" placeholder="{{ __('shop.filters.max') }}" value="{{ $filters['max'] ?? '' }}">
                    </div>
                </div>

                <div class="filters__actions">
                    <button type="submit" class="btn btn--sm">{{ __('shop.filters.apply') }}</button>
                    <a href="{{ $category ? route('category.show', $category->slug) : route('products.index') }}" class="btn btn--ghost btn--sm">{{ __('shop.filters.reset') }}</a>
                </div>
            </form>
            </div>
        </aside>

        <div>
            <div class="listing__top">
                <span class="listing__count">{{ __('shop.listing.results', ['count' => $products->total()]) }}</span>
                <form method="get" action="{{ $category ? route('category.show', $category->slug) : route('products.index') }}">
                    @foreach (['q', 'size', 'color', 'min', 'max'] as $keep)
                        @if (! empty($filters[$keep]))
                            <input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">
                        @endif
                    @endforeach
                    <select name="sort" class="select" onchange="this.form.submit()" aria-label="{{ __('shop.listing.sort') }}">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>{{ __('shop.listing.sort_newest') }}</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>{{ __('shop.listing.sort_price_asc') }}</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>{{ __('shop.listing.sort_price_desc') }}</option>
                        <option value="name" @selected(($filters['sort'] ?? '') === 'name')>{{ __('shop.listing.sort_name') }}</option>
                    </select>
                </form>
            </div>

            @if ($products->count())
                <div class="grid grid--products">
                    @foreach ($products as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                {{ $products->links('store.partials.pagination') }}
            @else
                <div class="empty">
                    <div class="empty__icon">⌕</div>
                    <h3>{{ __('shop.listing.empty_title') }}</h3>
                    <p>{{ __('shop.listing.empty_text') }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
