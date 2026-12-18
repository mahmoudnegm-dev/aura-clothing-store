@extends('layouts.admin')

@section('title', __('admin.nav.reviews'))
@section('heading', __('admin.nav.reviews'))

@section('content')
    <div class="card">
        <div class="card__head"><h2>{{ __('admin.reviews.pending') }} ({{ $pending->count() }})</h2></div>
        @if ($pending->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.reviews.product') }}</th>
                        <th>{{ __('admin.reviews.customer') }}</th>
                        <th>{{ __('admin.reviews.rating') }}</th>
                        <th>{{ __('admin.reviews.comment') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($pending as $review)
                        <tr>
                            <td class="cell-title">{{ $review->product?->name ?? '—' }}</td>
                            <td>{{ $review->customer_name }}</td>
                            <td style="color:#a8730a">{{ str_repeat('★', $review->rating) }}</td>
                            <td class="cell-sub" style="max-width:340px">{{ $review->comment }}</td>
                            <td>
                                <div class="row-actions">
                                    <form method="post" action="{{ route('admin.reviews.approve', $review) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--accent btn--sm">{{ __('admin.reviews.approve') }}</button>
                                    </form>
                                    <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="{{ __('admin.confirm_delete') }}">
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
        @else
            <div class="empty">{{ __('admin.reviews.no_pending') }}</div>
        @endif
    </div>

    <div class="card">
        <div class="card__head"><h2>{{ __('admin.reviews.approved') }}</h2></div>
        @if ($approved->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.reviews.product') }}</th>
                        <th>{{ __('admin.reviews.customer') }}</th>
                        <th>{{ __('admin.reviews.rating') }}</th>
                        <th>{{ __('admin.reviews.comment') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($approved as $review)
                        <tr>
                            <td class="cell-title">{{ $review->product?->name ?? '—' }}</td>
                            <td>{{ $review->customer_name }}</td>
                            <td style="color:#a8730a">{{ str_repeat('★', $review->rating) }}</td>
                            <td class="cell-sub" style="max-width:340px">{{ $review->comment }}</td>
                            <td>
                                <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="{{ __('admin.confirm_delete') }}">
                                    @csrf @method('delete')
                                    <button type="submit" class="btn btn--danger btn--sm">{{ __('admin.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:14px">{{ $approved->links('store.partials.pagination') }}</div>
        @else
            <div class="empty">{{ __('admin.reviews.empty') }}</div>
        @endif
    </div>
@endsection
