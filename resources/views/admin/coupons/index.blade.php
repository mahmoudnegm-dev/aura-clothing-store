@extends('layouts.admin')

@section('title', __('admin.nav.coupons'))
@section('heading', __('admin.nav.coupons'))

@section('content')
    <div class="card">
        <div class="card__head">
            <h2>{{ __('admin.coupons.all') }}</h2>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn--accent btn--sm">+ {{ __('admin.coupons.new') }}</a>
        </div>

        @if ($coupons->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.coupons.code') }}</th>
                        <th>{{ __('admin.coupons.type') }}</th>
                        <th>{{ __('admin.coupons.value') }}</th>
                        <th>{{ __('admin.coupons.min_order') }}</th>
                        <th>{{ __('admin.coupons.uses') }}</th>
                        <th>{{ __('admin.coupons.expires') }}</th>
                        <th>{{ __('admin.coupons.status') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="cell-title" dir="ltr">{{ $coupon->code }}</td>
                            <td class="cell-sub">{{ $coupon->type === 'percent' ? __('admin.coupons.percent') : __('admin.coupons.fixed') }}</td>
                            <td>{{ $coupon->type === 'percent' ? $coupon->value.'%' : money($coupon->value) }}</td>
                            <td>{{ money($coupon->min_order) }}</td>
                            <td>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                            <td class="cell-sub">{{ $coupon->expires_at?->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                <span class="pill {{ $coupon->is_active ? 'pill--green' : 'pill--gray' }}">
                                    {{ $coupon->is_active ? __('admin.active') : __('admin.inactive') }}
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn--ghost btn--sm">{{ __('admin.edit') }}</a>
                                    <form method="post" action="{{ route('admin.coupons.destroy', $coupon) }}" data-confirm="{{ __('admin.confirm_delete') }}">
                                        @csrf @method('delete')
                                        <button type="submit" class="btn btn--danger btn--sm">{{ __('admin.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:14px">{{ $coupons->links('store.partials.pagination') }}</div>
        @else
            <div class="empty">{{ __('admin.coupons.empty') }}</div>
        @endif
    </div>
@endsection
