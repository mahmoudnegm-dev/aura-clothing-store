@extends('layouts.store')

@section('title', __('shop.account.orders').' — '.store_name())
@section('body_class', 'account-page')

@section('content')
    <section class="section section--tight">
        <div class="container">
            <header class="page-head">
                <div>
                    <span class="eyebrow">{{ __('shop.account.eyebrow') }}</span>
                    <h1>{{ __('shop.account.orders') }}</h1>
                </div>
                <a href="{{ route('account.index') }}" class="btn btn--ghost">{{ __('shop.account.title') }}</a>
            </header>

            @if ($orders->isEmpty())
                <div class="empty empty--lg">
                    <h2>{{ __('shop.account.no_orders') }}</h2>
                    <p>{{ __('shop.account.no_orders_lead') }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn--accent">{{ __('shop.account.start_shopping') }}</a>
                </div>
            @else
                <ul class="order-list order-list--full">
                    @foreach ($orders as $order)
                        <li class="order-row order-row--full">
                            <div class="order-row__main">
                                <a href="{{ route('account.order', $order->order_number) }}" class="order-row__num">{{ $order->order_number }}</a>
                                <span class="order-row__date">{{ $order->created_at->format('Y-m-d H:i') }}</span>
                            </div>
                            <span class="pill pill--{{ $order->status_color }}">{{ $order->status_label }}</span>
                            <span class="order-row__items">{{ trans_choice('shop.account.items_count', $order->items->sum('quantity'), ['count' => $order->items->sum('quantity')]) }}</span>
                            <span class="order-row__total">{{ money($order->total) }}</span>
                            <a href="{{ route('account.order', $order->order_number) }}" class="btn btn--ghost btn--sm">{{ __('shop.account.view') }}</a>
                        </li>
                    @endforeach
                </ul>
                <div class="pagination-wrap">{{ $orders->links('store.partials.pagination') }}</div>
            @endif
        </div>
    </section>
@endsection
