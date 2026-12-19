@extends('layouts.store')

@section('title', $product->name.' — '.store_name())
@section('meta_description', Str::limit(strip_tags((string) $product->description), 150))

@section('content')
    @php
        $images = $product->images;
        $cover = $product->cover;
        $sizes = $product->sizes();
        $colors = $product->colors();
        $rating = $product->average_rating;
        $variantData = $product->variants->map(fn ($v) => [
            'id' => $v->id,
            'size' => $v->size,
            'color' => $v->color,
            'stock' => (int) $v->stock,
            'stock_text' => $v->stock > 0
                ? __('shop.product.in_stock_count', ['count' => (int) $v->stock])
                : __('shop.product.out_of_stock'),
            'price_formatted' => money((float) $product->price + (float) $v->price_adjust),
        ])->values();
    @endphp

    <div class="container">
        <nav class="breadcrumb" style="padding-top:20px">
            <a href="{{ route('home') }}">{{ __('shop.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('products.index') }}">{{ __('shop.nav.shop') }}</a>
            @if ($product->category)
                <span>/</span>
                <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="product">
            <div class="gallery">
                <div class="gallery__main">
                    @if ($cover)
                        <img src="{{ asset($cover) }}" alt="{{ $product->name }}" width="800" height="1000">
                    @else
                        <div class="gallery__placeholder">{{ mb_substr($product->name, 0, 1) }}</div>
                    @endif
                </div>
                @if ($images->count() > 1)
                    <div class="gallery__thumbs">
                        @foreach ($images as $image)
                            <button type="button" class="gallery__thumb {{ $loop->first ? 'is-active' : '' }}" data-src="{{ asset($image->path) }}" aria-label="{{ $product->name }} {{ $loop->iteration }}">
                                <img src="{{ asset($image->path) }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="info">
                @if ($product->category)
                    <a href="{{ route('category.show', $product->category->slug) }}" class="info__cat">{{ $product->category->name }}</a>
                @endif
                <h1 class="info__title">{{ $product->name }}</h1>

                <div class="info__price">
                    <span class="price" data-price>{{ money($product->price) }}</span>
                    @if ($product->compare_price && (float) $product->compare_price > (float) $product->price)
                        <span class="price price--old">{{ money($product->compare_price) }}</span>
                        <span class="badge badge--sale">-{{ $product->discount_percent }}%</span>
                    @endif
                    @if ($rating)
                        <span class="rating">★ {{ number_format($rating, 1) }} ({{ $reviews->count() }})</span>
                    @endif
                </div>

                @if ($product->description)
                    <p class="info__desc">{{ $product->description }}</p>
                @endif

                <form method="post" action="{{ route('cart.add') }}" data-product-form
                      data-variants="{{ $variantData->toJson() }}"
                      data-base-price="{{ (float) $product->price }}"
                      data-out-text="{{ __('shop.product.out_of_stock') }}"
                      data-in-text="{{ __('shop.product.in_stock') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="variant_id" value="{{ $product->variants->first()?->id }}">

                    @if (count($sizes))
                        <div class="opt">
                            <span class="opt__label">{{ __('shop.product.size') }}</span>
                            <div class="opt__list">
                                @foreach ($sizes as $size)
                                    <button type="button" class="opt__btn" data-size="{{ $size }}">{{ $size }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (count($colors))
                        <div class="opt" style="margin-top:14px">
                            <span class="opt__label">{{ __('shop.product.color') }}</span>
                            <div class="opt__list">
                                @foreach ($colors as $color)
                                    <button type="button" class="color-btn" data-color="{{ $color['name'] }}"
                                            title="{{ $color['name'] }}" aria-label="{{ $color['name'] }}"
                                            @if (! $color['in_stock']) disabled @endif>
                                        <span style="background:{{ $color['hex'] ?: '#ddd' }}"></span>
                                        <span class="color-btn__name">{{ $color['name'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="buy" style="margin-top:18px">
                        <div class="qty">
                            <button type="button" data-step="-1" aria-label="-">−</button>
                            <input type="number" name="qty" value="1" min="1" max="99" inputmode="numeric" aria-label="{{ __('shop.cart.qty') }}">
                            <button type="button" data-step="1" aria-label="+">+</button>
                        </div>
                        <button type="submit" class="btn btn--accent" data-add-to-cart @disabled(! $product->in_stock)>
                            {{ __('shop.product.add_to_cart') }}
                        </button>

                        @if (setting('whatsapp'))
                            <a class="btn btn--ghost" target="_blank" rel="noopener"
                               href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}?text={{ urlencode($product->name.' — '.route('product.show', $product->slug)) }}">
                                {{ __('shop.product.ask') }}
                            </a>
                        @endif
                    </div>

                    <p class="stock-line {{ $product->in_stock ? '' : 'is-out' }}" data-stock style="margin-top:14px">
                        <span class="dot"></span>
                        <span>{{ $product->in_stock ? __('shop.product.in_stock_count', ['count' => $product->total_stock]) : __('shop.product.out_of_stock') }}</span>
                    </p>
                </form>

                @php($isWished = in_array($product->id, $wishlistIds ?? [], true))
                <form action="{{ route('wishlist.toggle', $product) }}" method="post" class="pdp-wish" data-wish-form
                      data-label-save="{{ __('shop.wishlist.save') }}" data-label-saved="{{ __('shop.wishlist.saved') }}">
                    @csrf
                    <button type="submit" class="wish-btn wish-btn--lg {{ $isWished ? 'is-on' : '' }}"
                            aria-pressed="{{ $isWished ? 'true' : 'false' }}" aria-label="{{ __('shop.wishlist.toggle') }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="{{ $isWished ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.6"><path d="M12 20s-7-4.35-7-9.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 7 3.5C19 15.65 12 20 12 20Z"/></svg>
                        <span data-wish-label>{{ $isWished ? __('shop.wishlist.saved') : __('shop.wishlist.save') }}</span>
                    </button>
                </form>

                <div class="info__meta">
                    @if ($product->sku)
                        <span><strong>{{ __('shop.product.sku') }}:</strong> {{ $product->sku }}</span>
                    @endif
                    <span><strong>{{ __('shop.product.payment') }}:</strong> {{ __('shop.product.cod') }}</span>
                    <span><strong>{{ __('shop.product.shipping') }}:</strong> {{ setting('shipping_flat') !== null && (float) setting('shipping_flat') > 0 ? money(setting('shipping_flat')) : __('shop.product.shipping_free') }}</span>
                </div>

                <div class="accordion">
                    <details open>
                        <summary>{{ __('shop.product.details') }}</summary>
                        <ul class="spec-list">
                            @if ($product->material)
                                <li><span>{{ __('shop.product.material') }}</span><strong>{{ $product->material }}</strong></li>
                            @endif
                            @if (count($sizes))
                                <li><span>{{ __('shop.product.size') }}</span><strong>{{ implode(' · ', $sizes) }}</strong></li>
                            @endif
                            @if (count($colors))
                                <li><span>{{ __('shop.product.color') }}</span><strong>{{ implode(' · ', array_column($colors, 'name')) }}</strong></li>
                            @endif
                            @if ($product->sku)
                                <li><span>{{ __('shop.product.sku') }}</span><strong dir="ltr">{{ $product->sku }}</strong></li>
                            @endif
                            <li><span>{{ __('shop.product.payment') }}</span><strong>{{ __('shop.product.cod') }}</strong></li>
                        </ul>
                    </details>
                    <details>
                        <summary>{{ __('shop.product.delivery_title') }}</summary>
                        <p>{{ __('shop.product.delivery_text') }}</p>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container reviews">
            <div>
                <div class="section__head" style="margin-bottom:18px">
                    <div>
                        <span class="eyebrow">{{ __('shop.product.reviews_eyebrow') }}</span>
                        <h2 class="section__title">{{ __('shop.product.reviews_title') }}</h2>
                    </div>
                </div>

                @forelse ($reviews as $review)
                    <div class="review">
                        <div class="review__head">
                            <div>
                                <span class="review__name">{{ $review->customer_name }}</span>
                                @if ($review->order_id)
                                    <span class="review__verified">{{ __('shop.product.verified') }}</span>
                                @endif
                            </div>
                            <div style="display:flex;gap:10px;align-items:center">
                                <span class="review__stars">{{ str_repeat('★', $review->rating) }}</span>
                                <span class="review__date">{{ $review->created_at->format('Y-m-d') }}</span>
                            </div>
                        </div>
                        @if ($review->comment)
                            <p class="review__body">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <div class="empty">
                        <h3>{{ __('shop.product.no_reviews') }}</h3>
                        <p>{{ __('shop.product.no_reviews_text') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="card">
                <h3 style="margin-bottom:6px">{{ __('shop.product.write_review') }}</h3>
                <p class="muted" style="font-size:13px;margin-bottom:16px">{{ __('shop.product.review_note') }}</p>
                <form method="post" action="{{ route('product.review', $product->slug) }}" style="display:flex;flex-direction:column;gap:12px">
                    @csrf
                    <div class="field">
                        <label for="review-name">{{ __('shop.product.your_name') }}</label>
                        <input id="review-name" type="text" name="customer_name" value="{{ old('customer_name') }}" required maxlength="60">
                    </div>
                    <div class="field">
                        <label>{{ __('shop.product.your_rating') }}</label>
                        <div class="rating-input">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" @checked(old('rating') == $i) required>
                                <label for="rating-{{ $i }}" title="{{ $i }}">★</label>
                            @endfor
                        </div>
                    </div>
                    <div class="field">
                        <label for="review-comment">{{ __('shop.product.your_comment') }}</label>
                        <textarea id="review-comment" name="comment" maxlength="1000">{{ old('comment') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn--block">{{ __('shop.product.submit_review') }}</button>
                </form>
            </div>
        </div>
    </section>

    @if ($related->count())
        <section class="section section--tight">
            <div class="container">
                <div class="section__head">
                    <div>
                        <span class="eyebrow">{{ __('shop.product.related_eyebrow') }}</span>
                        <h2 class="section__title">{{ __('shop.product.related_title') }}</h2>
                    </div>
                </div>
                <div class="grid grid--products">
                    @foreach ($related as $item)
                        @include('store.partials.product-card', ['product' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
