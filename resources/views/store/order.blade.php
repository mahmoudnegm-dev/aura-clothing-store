@extends('layouts.store')

@section('title', __('shop.order.title').' '.$order->order_number.' — '.store_name())

@section('content')
    <div class="container">
        <div class="order-head">
            <div>
                <span class="eyebrow">{{ __('shop.order.eyebrow') }}</span>
                <h1 class="page-title">{{ __('shop.order.title') }}</h1>
                <p class="order-number" dir="ltr">{{ $order->order_number }}</p>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end">
                <span class="status-pill status-pill--{{ $order->status_color }}">{{ $order->status_label }}</span>
                <span class="muted" style="font-size:12.5px">{{ $order->created_at->format('Y-m-d H:i') }}</span>
            </div>
        </div>

        <div class="checkout" style="padding-top:26px">
            <div style="display:flex;flex-direction:column;gap:18px">
                <div class="card">
                    <h3 style="margin-bottom:16px">{{ __('shop.order.items') }}</h3>
                    @foreach ($order->items as $item)
                        <div class="mini-item">
                            <div>
                                <div class="mini-item__name">{{ $item->product_name }}</div>
                                <div class="mini-item__meta">{{ $item->variant_label }} · × {{ $item->quantity }}</div>
                            </div>
                            <div class="mini-item__price">{{ money($item->line_total) }}</div>
                        </div>
                    @endforeach

                    <div class="summary__row" style="margin-top:16px">
                        <span>{{ __('shop.cart.subtotal') }}</span>
                        <span>{{ money($order->subtotal) }}</span>
                    </div>
                    @if ((float) $order->discount > 0)
                        <div class="summary__row">
                            <span>{{ __('shop.cart.discount') }}</span>
                            <span style="color:var(--green)">− {{ money($order->discount) }}</span>
                        </div>
                    @endif
                    <div class="summary__row">
                        <span>{{ __('shop.cart.shipping') }}</span>
                        <span>{{ (float) $order->shipping > 0 ? money($order->shipping) : __('shop.product.shipping_free') }}</span>
                    </div>
                    <div class="summary__row summary__row--total">
                        <span>{{ __('shop.cart.total') }}</span>
                        <span>{{ money($order->total) }}</span>
                    </div>
                    <p class="summary__note" style="margin-top:10px">ⓘ {{ __('shop.order.cod_note') }}</p>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:16px">{{ __('shop.order.delivery') }}</h3>
                    <div class="info-list">
                        <div class="info-list__item">
                            <span class="info-list__label">{{ __('shop.checkout.name') }}</span>
                            <span>{{ $order->customer_name }}</span>
                        </div>
                        <div class="info-list__item">
                            <span class="info-list__label">{{ __('shop.checkout.phone') }}</span>
                            <span dir="ltr">{{ $order->customer_phone }}</span>
                        </div>
                        <div class="info-list__item">
                            <span class="info-list__label">{{ __('shop.checkout.address') }}</span>
                            <span>{{ $order->governorate }} — {{ $order->city }}<br>{{ $order->address }}</span>
                        </div>
                        @if ($order->notes)
                            <div class="info-list__item">
                                <span class="info-list__label">{{ __('shop.checkout.notes') }}</span>
                                <span>{{ $order->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <aside class="card">
                <h3 style="margin-bottom:14px">{{ __('shop.order.timeline') }}</h3>
                @php
                    $flow = ['pending', 'confirmed', 'shipped', 'delivered'];
                    $currentIndex = array_search($order->status, $flow, true);
                @endphp
                @if ($order->status === 'cancelled')
                    <p class="status-pill status-pill--red">{{ __('shop.statuses.cancelled') }}</p>
                @else
                    <div class="timeline">
                        @foreach ($flow as $index => $step)
                            <div class="timeline__item {{ $index <= $currentIndex ? 'is-done' : '' }} {{ $index === $currentIndex ? 'is-current' : '' }}">
                                <span class="timeline__dot"></span>
                                <div>
                                    <div class="timeline__title">{{ __('shop.statuses.'.$step) }}</div>
                                    <div class="timeline__meta">{{ __('shop.order.step_'.$step) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div style="margin-top:18px;display:flex;flex-direction:column;gap:10px">
                    @if (setting('whatsapp'))
                        <a class="btn btn--ghost btn--block" target="_blank" rel="noopener"
                           href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}?text={{ urlencode(__('shop.order.ask_about', ['number' => $order->order_number])) }}">
                            {{ __('shop.order.contact_us') }}
                        </a>
                    @endif
                    <a class="btn btn--block" href="{{ route('products.index') }}">{{ __('shop.cart.continue') }}</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
