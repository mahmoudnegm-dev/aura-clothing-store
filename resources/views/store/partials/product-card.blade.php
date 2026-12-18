@php
    $cover = $product->cover;
    $rating = $product->average_rating;
@endphp
<article class="pcard">
    <a href="{{ route('product.show', $product->slug) }}" class="pcard__media">
        @if ($cover)
            <img src="{{ asset($cover) }}" alt="{{ $product->name }}" loading="lazy" width="600" height="800">
        @else
            <span class="pcard__placeholder">{{ mb_substr($product->name, 0, 1) }}</span>
        @endif
        <span class="pcard__badges">
            @if ($product->discount_percent)
                <span class="badge badge--sale">-{{ $product->discount_percent }}%</span>
            @endif
            @unless ($product->in_stock)
                <span class="badge badge--out">{{ __('shop.product.out_of_stock') }}</span>
            @endunless
        </span>
    </a>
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
                @foreach (array_slice($sizes, 0, 5) as $size)
                    <span class="size-dot">{{ $size }}</span>
                @endforeach
                @if (count($sizes) > 5)
                    <span class="size-dot">+{{ count($sizes) - 5 }}</span>
                @endif
            </div>
        @endif
    </div>
</article>
