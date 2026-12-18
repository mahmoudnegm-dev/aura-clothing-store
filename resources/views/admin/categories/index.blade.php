@extends('layouts.admin')

@section('title', __('admin.nav.categories'))
@section('heading', __('admin.nav.categories'))

@section('content')
    <div class="card">
        <div class="card__head">
            <h2>{{ __('admin.categories.all') }}</h2>
            <a href="{{ route('admin.categories.create') }}" class="btn btn--accent btn--sm">+ {{ __('admin.categories.new') }}</a>
        </div>

        @if ($categories->count())
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('admin.categories.name') }}</th>
                        <th>{{ __('admin.categories.slug') }}</th>
                        <th>{{ __('admin.categories.products') }}</th>
                        <th>{{ __('admin.categories.order') }}</th>
                        <th>{{ __('admin.categories.status') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $category->name_ar }}</div>
                                <div class="cell-sub">{{ $category->name_en }}</div>
                            </td>
                            <td class="cell-sub" dir="ltr">{{ $category->slug }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <span class="pill {{ $category->is_active ? 'pill--green' : 'pill--gray' }}">
                                    {{ $category->is_active ? __('admin.active') : __('admin.inactive') }}
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn--ghost btn--sm">{{ __('admin.edit') }}</a>
                                    <form method="post" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="{{ __('admin.confirm_delete') }}">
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
            <div style="margin-top:14px">{{ $categories->links('store.partials.pagination') }}</div>
        @else
            <div class="empty">{{ __('admin.categories.empty') }}</div>
        @endif
    </div>
@endsection
