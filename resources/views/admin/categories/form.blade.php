@extends('layouts.admin')

@section('title', $category->exists ? __('admin.categories.edit') : __('admin.categories.new'))
@section('heading', $category->exists ? __('admin.categories.edit') : __('admin.categories.new'))

@section('content')
    <form method="post" enctype="multipart/form-data"
          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="card">
        @csrf
        @if ($category->exists) @method('put') @endif

        <div class="form-grid">
            <div class="field">
                <label for="name_ar">{{ __('admin.categories.name_ar') }} *</label>
                <input id="name_ar" type="text" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" required maxlength="80">
            </div>
            <div class="field">
                <label for="name_en">{{ __('admin.categories.name_en') }} *</label>
                <input id="name_en" type="text" name="name_en" value="{{ old('name_en', $category->name_en) }}" required maxlength="80" dir="ltr">
            </div>
            <div class="field">
                <label for="description_ar">{{ __('admin.categories.description_ar') }}</label>
                <textarea id="description_ar" name="description_ar" maxlength="600">{{ old('description_ar', $category->description_ar) }}</textarea>
            </div>
            <div class="field">
                <label for="description_en">{{ __('admin.categories.description_en') }}</label>
                <textarea id="description_en" name="description_en" maxlength="600" dir="ltr">{{ old('description_en', $category->description_en) }}</textarea>
            </div>
            <div class="field">
                <label for="sort_order">{{ __('admin.categories.order') }}</label>
                <input id="sort_order" type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
            </div>
            <div class="field">
                <label for="image">{{ __('admin.categories.image') }}</label>
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                <span class="field__hint">{{ __('admin.categories.image_hint') }}</span>
            </div>
            @if ($category->image)
                <div class="field field--full">
                    <label>{{ __('admin.categories.current_image') }}</label>
                    <div class="images-grid">
                        <div class="image-tile"><img src="{{ asset($category->image) }}" alt=""></div>
                    </div>
                </div>
            @endif
            <div class="field field--full">
                <label class="checkbox">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
                    <span>{{ __('admin.categories.visible') }}</span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn btn--ghost">{{ __('admin.cancel') }}</a>
            <button type="submit" class="btn btn--accent">{{ __('admin.save') }}</button>
        </div>
    </form>
@endsection
