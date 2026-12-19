@extends('layouts.store')

@section('title', __('shop.account.title').' — '.store_name())
@section('body_class', 'account-page')

@section('content')
    <section class="section section--tight">
        <div class="container">
            <header class="page-head">
                <div>
                    <span class="eyebrow">{{ __('shop.account.eyebrow') }}</span>
                    <h1>{{ __('shop.account.hello', ['name' => $user->name]) }}</h1>
                    <p class="lead">{{ __('shop.account.lead') }}</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn--ghost">{{ __('shop.account.keep_shopping') }}</a>
            </header>

            <div class="stat-grid">
                <div class="stat"><span>{{ __('shop.account.stat_orders') }}</span><strong>{{ $stats['orders'] }}</strong></div>
                <div class="stat"><span>{{ __('shop.account.stat_wishlist') }}</span><strong>{{ $stats['wishlist'] }}</strong></div>
                <div class="stat"><span>{{ __('shop.account.stat_spent') }}</span><strong>{{ money($stats['spent']) }}</strong></div>
            </div>

            <div class="account-grid">
                <div class="panel">
                    <div class="panel__head">
                        <h2>{{ __('shop.account.recent_orders') }}</h2>
                        <a href="{{ route('account.orders') }}" class="link-arrow">{{ __('shop.account.all_orders') }}</a>
                    </div>
                    @if ($orders->isEmpty())
                        <div class="empty">
                            <p>{{ __('shop.account.no_orders') }}</p>
                            <a href="{{ route('products.index') }}" class="btn btn--accent">{{ __('shop.account.start_shopping') }}</a>
                        </div>
                    @else
                        <ul class="order-list">
                            @foreach ($orders as $order)
                                <li class="order-row">
                                    <div class="order-row__main">
                                        <a href="{{ route('account.order', $order->order_number) }}" class="order-row__num">{{ $order->order_number }}</a>
                                        <span class="order-row__date">{{ $order->created_at->format('Y-m-d') }}</span>
                                    </div>
                                    <span class="pill pill--{{ $order->status_color }}">{{ $order->status_label }}</span>
                                    <span class="order-row__total">{{ money($order->total) }}</span>
                                    <span class="order-row__items">{{ trans_choice('shop.account.items_count', $order->items->sum('quantity'), ['count' => $order->items->sum('quantity')]) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="panel">
                    <div class="panel__head"><h2>{{ __('shop.account.profile') }}</h2></div>
                    <form action="{{ route('account.update') }}" method="post" class="form">
                        @csrf
                        <div class="field">
                            <label for="name">{{ __('shop.auth.name') }}</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="email">{{ __('shop.auth.email') }}</label>
                            <input id="email" type="email" value="{{ $user->email }}" disabled>
                            <span class="field__hint">{{ __('shop.account.email_locked') }}</span>
                        </div>
                        <div class="field">
                            <label for="phone">{{ __('shop.auth.phone') }}</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="numeric">
                            @error('phone')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="password">{{ __('shop.account.new_password') }}</label>
                                <input id="password" type="password" name="password" autocomplete="new-password">
                            </div>
                            <div class="field">
                                <label for="password_confirmation">{{ __('shop.auth.password_confirm') }}</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn--accent">{{ __('shop.account.save') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
