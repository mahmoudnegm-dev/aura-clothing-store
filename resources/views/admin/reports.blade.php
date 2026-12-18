@extends('layouts.admin')

@section('title', __('admin.nav.reports'))
@section('heading', __('admin.nav.reports'))

@section('content')
    <div class="stats">
        <div class="stat">
            <div class="stat__label">{{ __('admin.reports.orders') }}</div>
            <div class="stat__value">{{ $totals['orders'] }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.reports.revenue') }}</div>
            <div class="stat__value">{{ money($totals['revenue']) }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">{{ __('admin.reports.avg_order') }}</div>
            <div class="stat__value">{{ money($totals['avg_order']) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card__head">
            <h2>{{ __('admin.reports.daily') }}</h2>
            <span class="muted">{{ __('admin.reports.last_30') }}</span>
        </div>
        @if ($daily->count())
            @php($max = max(1, (float) $daily->max('revenue')))
            <div class="chart">
                @foreach ($daily as $row)
                    <div class="chart__bar" style="height:{{ max(3, round(((float) $row->revenue / $max) * 100)) }}%" title="{{ $row->day }}: {{ money($row->revenue) }} ({{ $row->orders }})">
                        <b>{{ $row->orders }}</b>
                        <span>{{ \Illuminate\Support\Carbon::parse($row->day)->format('d/m') }}</span>
                    </div>
                @endforeach
            </div>
            <div style="height:22px"></div>
        @else
            <div class="empty">{{ __('admin.reports.no_data') }}</div>
        @endif
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card__head"><h2>{{ __('admin.reports.top_products') }}</h2></div>
            @if ($topProducts->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>{{ __('admin.products.name') }}</th>
                            <th>{{ __('admin.reports.qty') }}</th>
                            <th>{{ __('admin.reports.revenue') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($topProducts as $row)
                            <tr>
                                <td class="cell-title">{{ app()->getLocale() === 'ar' ? $row->product_name_ar : $row->product_name_en }}</td>
                                <td>{{ $row->qty }}</td>
                                <td>{{ money($row->revenue) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">{{ __('admin.reports.no_data') }}</div>
            @endif
        </div>

        <div class="card">
            <div class="card__head"><h2>{{ __('admin.reports.by_status') }}</h2></div>
            <div class="table-wrap">
                <table style="min-width:auto">
                    <tbody>
                    @foreach (\App\Models\Order::STATUSES as $statusOption)
                        <tr>
                            <td><span class="pill pill--gray">{{ __('shop.statuses.'.$statusOption) }}</span></td>
                            <td style="text-align:end;font-weight:800">{{ $byStatus[$statusOption] ?? 0 }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card__head"><h2>{{ __('admin.reports.low_stock') }}</h2></div>
        @if ($lowStock->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.products.name') }}</th>
                        <th>{{ __('admin.products.stock') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($lowStock as $row)
                        <tr>
                            <td class="cell-title">{{ $row['product']->name }}</td>
                            <td><span class="pill {{ $row['stock'] < 1 ? 'pill--red' : 'pill--amber' }}">{{ $row['stock'] }}</span></td>
                            <td><a href="{{ route('admin.products.edit', $row['product']) }}" class="btn btn--ghost btn--sm">{{ __('admin.edit') }}</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">{{ __('admin.dash.no_low_stock') }}</div>
        @endif
    </div>
@endsection
