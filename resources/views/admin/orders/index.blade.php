@extends('layouts.admin')

@section('title', __('admin.nav.orders'))
@section('heading', __('admin.nav.orders'))

@section('content')
    <div class="card">
        <div class="card__head">
            <form method="get" action="{{ route('admin.orders.index') }}" class="toolbar" style="flex:1">
                <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('admin.orders.search') }}">
                <select name="status">
                    <option value="">{{ __('admin.orders.all_statuses') }}</option>
                    @foreach (\App\Models\Order::STATUSES as $statusOption)
                        <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ __('shop.statuses.'.$statusOption) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn--ghost btn--sm">{{ __('admin.search') }}</button>
            </form>
        </div>

        @if ($orders->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.orders.number') }}</th>
                        <th>{{ __('admin.orders.customer') }}</th>
                        <th>{{ __('admin.orders.items') }}</th>
                        <th>{{ __('admin.orders.total') }}</th>
                        <th>{{ __('admin.orders.status') }}</th>
                        <th>{{ __('admin.orders.date') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="cell-title" dir="ltr">{{ $order->order_number }}</td>
                            <td>
                                <div class="cell-title">{{ $order->customer_name }}</div>
                                <div class="cell-sub" dir="ltr">{{ $order->customer_phone }}</div>
                            </td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ money($order->total) }}</td>
                            <td><span class="pill pill--{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                            <td class="cell-sub">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn--ghost btn--sm">{{ __('admin.open') }}</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:14px">{{ $orders->links('store.partials.pagination') }}</div>
        @else
            <div class="empty">{{ __('admin.orders.empty') }}</div>
        @endif
    </div>
@endsection
