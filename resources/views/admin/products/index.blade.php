@extends('layouts.admin')

@section('title', __('admin.nav.products'))
@section('heading', __('admin.nav.products'))

@section('content')
    <div class="card">
        <div class="card__head">
            <form method="get" action="{{ route('admin.products.index') }}" class="toolbar" style="flex:1">
                <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('admin.products.search') }}">
                <button type="submit" class="btn btn--ghost btn--sm">{{ __('admin.search') }}</button>
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn--accent btn--sm">+ {{ __('admin.products.new') }}</a>
        </div>

        @if ($products->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th></th>
                        <th>{{ __('admin.products.name') }}</th>
                        <th>{{ __('admin.products.category') }}</th>
                        <th>{{ __('admin.products.price') }}</th>
                        <th>{{ __('admin.products.stock') }}</th>
                        <th>{{ __('admin.products.status') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                @if ($product->cover)
                                    <img src="{{ asset($product->cover) }}" alt="" class="thumb">
                                @else
                                    <div class="thumb" style="display:grid;place-items:center;font-weight:800;color:#b3a99d">{{ mb_substr($product->name, 0, 1) }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="cell-title">{{ $product->name_ar }}</div>
                                <div class="cell-sub">{{ $product->name_en }}{{ $product->sku ? ' · '.$product->sku : '' }}</div>
                            </td>
                            <td class="cell-sub">{{ $product->category?->name ?? '—' }}</td>
                            <td>{{ money($product->price) }}</td>
                            <td>
                                @php($stock = $product->total_stock)
                                <span class="pill {{ $stock < 1 ? 'pill--red' : ($stock <= 3 ? 'pill--amber' : 'pill--green') }}">{{ $stock }}</span>
                                @if ($product->variants->count())
                                    <div class="cell-sub">{{ $product->variants->count() }} {{ __('admin.products.variants') }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="pill {{ $product->is_active ? 'pill--green' : 'pill--gray' }}">
                                    {{ $product->is_active ? __('admin.active') : __('admin.inactive') }}
                                </span>
                                @if ($product->is_featured)
                                    <span class="pill pill--amber">{{ __('admin.products.featured') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('product.show', $product->slug) }}" target="_blank" rel="noopener" class="btn btn--ghost btn--sm">{{ __('admin.view') }}</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn--ghost btn--sm">{{ __('admin.edit') }}</a>
                                    <form method="post" action="{{ route('admin.products.destroy', $product) }}" data-confirm="{{ __('admin.confirm_delete') }}">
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
            <div style="margin-top:14px">{{ $products->links('store.partials.pagination') }}</div>
        @else
            <div class="empty">
                <p>{{ $q !== '' ? __('admin.products.no_results') : __('admin.products.empty') }}</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn--accent btn--sm" style="margin-top:12px">+ {{ __('admin.products.new') }}</a>
            </div>
        @endif
    </div>
@endsection
