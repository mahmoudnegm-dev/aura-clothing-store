@php
    $cover = $product->cover;
    $rating = $product->average_rating;
    $isWished = in_array($product->id, $wishlistIds ?? [], true);
    $isNew = $product->created_at && $product->created_at->gt(now()->subDays(21));
@endphp
<article class="pcard" data-reveal>
    <div class="pcard__media">
        <a href="{{ route('product.show', $product->slug) }}" aria-label="{{ $product->name }}">
            @if ($cover)
                <img src="{{ asset($cover) }}" alt="{{ $product->name }}" loading="lazy" width="800" height="1000">
            @else
                <span class="pcard__placeholder">{{ mb_substr($product->name, 0, 1) }}</span>
            @endif
        </a>
        <span class="pcard__badges">
            @if ($product->discount_percent)
                <span class="badge badge--sale">-{{ $product->discount_percent }}%</span>
            @endif
            @if ($isNew && ! $product->discount_percent)
                <span class="badge badge--new">{{ __('shop.product.new') }}</span>
            @endif
            @unless ($product->in_stock)
                <span class="badge badge--out">{{ __('shop.product.out_of_stock') }}</span>
            @endunless
        </span>
        <form action="{{ route('wishlist.toggle', $product) }}" method="post" class="pcard__wish" data-wish-form>
            @csrf
            <button type="submit" class="wish-btn {{ $isWished ? 'is-on' : '' }}" aria-label="{{ __('shop.wishlist.toggle') }}" aria-pressed="{{ $isWished ? 'true' : 'false' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="{{ $isWished ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.6"><path d="M12 20s-7-4.35-7-9.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 7 3.5C19 15.65 12 20 12 20Z"/></svg>
            </button>
        </form>
        <form action="{{ route('cart.add') }}" method="post" class="pcard__quick">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="btn btn--quick" @disabled(! $product->in_stock)>
                {{ $product->in_stock ? __('shop.product.quick_add') : __('shop.product.out_of_stock') }}
            </button>
        </form>
    </div>
    <div class="pcard__body">
        @if ($product->category)
            <span class="pcard__cat">{{ $product->category->name }}</span>
        @endif
        <h3 class="pcard__name"><a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a></h3>
        <div class="pcard__meta">
            <span class="price">{{ money($product->price) }}</span>
            @if ($product->compare_price && (float) $product->compare_price > (float) $product->price)
                <span class="price price--old">{{ money($product->compare_price) }}</span>
            @endif
            @if ($rating)
                <span class="rating">★ {{ number_format($rating, 1) }}</span>
            @endif
        </div>
        @php($sizes = $product->sizes())
        @if (count($sizes))
            <div class="pcard__sizes">
                @foreach (array_slice($sizes, 0, 6) as $size)
                    <span class="size-dot">{{ $size }}</span>
                @endforeach
                @if (count($sizes) > 6)
                    <span class="size-dot">+{{ count($sizes) - 6 }}</span>
                @endif
            </div>
        @endif
    </div>
</article>
