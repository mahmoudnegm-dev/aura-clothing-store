@extends('layouts.admin')

@section('title', __('admin.nav.customers'))
@section('heading', __('admin.nav.customers'))

@section('content')
    <div class="card">
        <div class="card__head">
            <form method="get" action="{{ route('admin.customers.index') }}" class="toolbar" style="flex:1">
                <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('admin.customers.search') }}">
                <button type="submit" class="btn btn--ghost btn--sm">{{ __('admin.search') }}</button>
            </form>
        </div>

        @if ($customers->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.customers.name') }}</th>
                        <th>{{ __('admin.customers.phone') }}</th>
                        <th>{{ __('admin.customers.email') }}</th>
                        <th>{{ __('admin.customers.orders') }}</th>
                        <th>{{ __('admin.customers.spent') }}</th>
                        <th>{{ __('admin.customers.last_order') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td class="cell-title">{{ $customer->customer_name }}</td>
                            <td dir="ltr">{{ $customer->customer_phone }}</td>
                            <td class="cell-sub" dir="ltr">{{ $customer->customer_email ?: '—' }}</td>
                            <td>{{ $customer->orders_count }}</td>
                            <td>{{ money($customer->total_spent) }}</td>
                            <td class="cell-sub">{{ \Illuminate\Support\Carbon::parse($customer->last_order_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:14px">{{ $customers->links('store.partials.pagination') }}</div>
        @else
            <div class="empty">{{ __('admin.customers.empty') }}</div>
        @endif
    </div>
@endsection
