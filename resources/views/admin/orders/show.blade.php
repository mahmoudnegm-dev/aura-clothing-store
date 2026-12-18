@extends('layouts.admin')

@section('title', $order->order_number)
@section('heading', __('admin.orders.details').' · '.$order->order_number)

@section('content')
    <div class="grid-2">
        <div style="display:flex;flex-direction:column;gap:16px">
            <div class="card">
                <div class="card__head">
                    <h2>{{ __('admin.orders.items') }}</h2>
                    <span class="pill pill--{{ $order->status_color }}">{{ $order->status_label }}</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>{{ __('admin.products.name') }}</th>
                            <th>{{ __('admin.products.variants') }}</th>
                            <th>{{ __('admin.orders.qty') }}</th>
                            <th>{{ __('admin.orders.price') }}</th>
                            <th>{{ __('admin.orders.line_total') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="cell-title">{{ $item->product_name }}</td>
                                <td class="cell-sub">{{ $item->variant_label ?? '—' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ money($item->unit_price) }}</td>
                                <td>{{ money($item->line_total) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:14px;display:flex;flex-direction:column;gap:6px;font-size:13.5px">
                    <div style="display:flex;justify-content:space-between"><span class="muted">{{ __('admin.orders.subtotal') }}</span><span>{{ money($order->subtotal) }}</span></div>
                    <div style="display:flex;justify-content:space-between"><span class="muted">{{ __('admin.orders.discount') }}</span><span>− {{ money($order->discount) }}{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</span></div>
                    <div style="display:flex;justify-content:space-between"><span class="muted">{{ __('admin.orders.shipping') }}</span><span>{{ money($order->shipping) }}</span></div>
                    <div style="display:flex;justify-content:space-between;font-weight:800;font-size:15px;border-top:1px solid var(--line);padding-top:8px">
                        <span>{{ __('admin.orders.total') }}</span><span>{{ money($order->total) }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__head"><h2>{{ __('admin.orders.history') }}</h2></div>
                <div class="table-wrap">
                    <table style="min-width:auto">
                        <tbody>
                        @foreach ($order->history as $entry)
                            <tr>
                                <td><span class="pill pill--gray">{{ __('shop.statuses.'.$entry->status) }}</span></td>
                                <td class="cell-sub">{{ $entry->note }}</td>
                                <td class="cell-sub" style="text-align:end">{{ $entry->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:16px">
            <div class="card">
                <div class="card__head"><h2>{{ __('admin.orders.customer') }}</h2></div>
                <div style="display:flex;flex-direction:column;gap:8px;font-size:13.5px">
                    <div><strong>{{ $order->customer_name }}</strong></div>
                    <div dir="ltr">{{ $order->customer_phone }}</div>
                    @if ($order->customer_email)<div dir="ltr">{{ $order->customer_email }}</div>@endif
                    <div class="muted">{{ $order->governorate }} — {{ $order->city }}</div>
                    <div>{{ $order->address }}</div>
                    @if ($order->notes)
                        <div class="muted">{{ __('admin.orders.notes') }}: {{ $order->notes }}</div>
                    @endif
                    <div class="muted">{{ $order->created_at->format('Y-m-d H:i') }}</div>
                </div>
            </div>

            <div class="card">
                <div class="card__head"><h2>{{ __('admin.orders.update_status') }}</h2></div>
                <form method="post" action="{{ route('admin.orders.status', $order) }}" style="display:flex;flex-direction:column;gap:10px">
                    @csrf
                    <div class="field">
                        <label for="status">{{ __('admin.orders.status') }}</label>
                        <select id="status" name="status" required>
                            @foreach (\App\Models\Order::STATUSES as $statusOption)
                                <option value="{{ $statusOption }}" @selected($order->status === $statusOption)>{{ __('shop.statuses.'.$statusOption) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="note">{{ __('admin.orders.note') }}</label>
                        <input id="note" type="text" name="note" maxlength="200">
                    </div>
                    <button type="submit" class="btn btn--accent">{{ __('admin.orders.save_status') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
