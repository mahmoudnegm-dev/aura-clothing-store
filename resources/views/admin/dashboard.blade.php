@extends('layouts.admin')

@section('title', __('admin.nav.dashboard'))
@section('heading', __('admin.nav.dashboard'))

@section('content')
    <div class="stats">
        <div class="stat">
            <div class="stat__label">{{ __('admin.dash.orders_today') }}</div>
            <div class="stat__value">{{ $stats['orders_today'] }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.dash.revenue_today') }}</div>
            <div class="stat__value">{{ money($stats['revenue_today']) }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.dash.pending') }}</div>
            <div class="stat__value">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.dash.products') }}</div>
            <div class="stat__value">{{ $stats['products'] }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.dash.total_revenue') }}</div>
            <div class="stat__value">{{ money($stats['total_revenue']) }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.dash.reviews_pending') }}</div>
            <div class="stat__value">{{ $stats['reviews_pending'] }}</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card__head">
                <h2>{{ __('admin.dash.recent_orders') }}</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn btn--ghost btn--sm">{{ __('admin.view_all') }}</a>
            </div>
            @if ($recentOrders->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>{{ __('admin.orders.number') }}</th>
                            <th>{{ __('admin.orders.customer') }}</th>
                            <th>{{ __('admin.orders.total') }}</th>
                            <th>{{ __('admin.orders.status') }}</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="cell-title" dir="ltr">{{ $order->order_number }}</td>
                                <td>
                                    <div class="cell-title">{{ $order->customer_name }}</div>
                                    <div class="cell-sub" dir="ltr">{{ $order->customer_phone }}</div>
                                </td>
                                <td>{{ money($order->total) }}</td>
                                <td><span class="pill pill--{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn--ghost btn--sm">{{ __('admin.open') }}</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">{{ __('admin.dash.no_orders') }}</div>
            @endif
        </div>

        <div style="display:flex;flex-direction:column;gap:16px">
            <div class="card">
                <div class="card__head"><h2>{{ __('admin.dash.low_stock') }}</h2></div>
                @if ($lowStock->count())
                    <div class="table-wrap">
                        <table style="min-width:auto">
                            <tbody>
                            @foreach ($lowStock as $row)
                                <tr>
                                    <td>
                                        <div class="cell-title">{{ $row['product']->name }}</div>
                                        <div class="cell-sub">{{ $row['product']->sku ?: '—' }}</div>
                                    </td>
                                    <td style="text-align:end">
                                        <span class="pill {{ $row['stock'] < 1 ? 'pill--red' : 'pill--amber' }}">{{ $row['stock'] }}</span>
                                    </td>
                                    <td style="text-align:end">
                                        <a href="{{ route('admin.products.edit', $row['product']) }}" class="btn btn--ghost btn--sm">{{ __('admin.edit') }}</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">{{ __('admin.dash.no_low_stock') }}</div>
                @endif
            </div>

            <div class="card">
                <div class="card__head"><h2>{{ __('admin.dash.top_products') }}</h2></div>
                @if ($topProducts->count())
                    <div class="table-wrap">
                        <table style="min-width:auto">
                            <tbody>
                            @foreach ($topProducts as $row)
                                <tr>
                                    <td>
                                        <div class="cell-title">{{ app()->getLocale() === 'ar' ? $row->product_name_ar : $row->product_name_en }}</div>
                                        <div class="cell-sub">{{ $row->qty }} {{ __('admin.dash.sold') }}</div>
                                    </td>
                                    <td style="text-align:end">{{ money($row->revenue) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">{{ __('admin.dash.no_sales') }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
