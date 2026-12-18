@extends('layouts.admin')

@section('title', $product->exists ? __('admin.products.edit') : __('admin.products.new'))
@section('heading', $product->exists ? __('admin.products.edit') : __('admin.products.new'))

@section('content')
    <form method="post" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('put') @endif

        <div class="grid-2">
            <div class="card">
                <div class="section-title" style="margin-top:0">{{ __('admin.products.basic') }}</div>
                <div class="form-grid">
                    <div class="field">
                        <label for="name_ar">{{ __('admin.products.name_ar') }} *</label>
                        <input id="name_ar" type="text" name="name_ar" value="{{ old('name_ar', $product->name_ar) }}" required maxlength="120">
                    </div>
                    <div class="field">
                        <label for="name_en">{{ __('admin.products.name_en') }} *</label>
                        <input id="name_en" type="text" name="name_en" value="{{ old('name_en', $product->name_en) }}" required maxlength="120" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="category_id">{{ __('admin.products.category') }}</label>
                        <select id="category_id" name="category_id">
                            <option value="">{{ __('admin.products.no_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                    {{ $category->name_ar }} — {{ $category->name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="sku">{{ __('admin.products.sku') }}</label>
                        <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="60" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="price">{{ __('admin.products.price') }} *</label>
                        <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="field">
                        <label for="compare_price">{{ __('admin.products.compare_price') }}</label>
                        <input id="compare_price" type="number" step="0.01" min="0" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}">
                        <span class="field__hint">{{ __('admin.products.compare_hint') }}</span>
                    </div>
                    <div class="field">
                        <label for="stock">{{ __('admin.products.stock') }}</label>
                        <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}">
                        <span class="field__hint">{{ __('admin.products.stock_hint') }}</span>
                    </div>
                    <div class="field">
                        <label>&nbsp;</label>
                        <label class="checkbox">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                            <span>{{ __('admin.products.visible') }}</span>
                        </label>
                        <label class="checkbox">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
                            <span>{{ __('admin.products.featured') }}</span>
                        </label>
                    </div>
                    <div class="field field--full">
                        <label for="description_ar">{{ __('admin.products.description_ar') }}</label>
                        <textarea id="description_ar" name="description_ar" maxlength="5000">{{ old('description_ar', $product->description_ar) }}</textarea>
                    </div>
                    <div class="field field--full">
                        <label for="description_en">{{ __('admin.products.description_en') }}</label>
                        <textarea id="description_en" name="description_en" maxlength="5000" dir="ltr">{{ old('description_en', $product->description_en) }}</textarea>
                    </div>
                </div>

                <div class="section-title">{{ __('admin.products.images') }}</div>
                @if ($product->exists && $product->images->count())
                    <div class="images-grid">
                        @foreach ($product->images as $image)
                            <div class="image-tile">
                                <img src="{{ asset($image->path) }}" alt="">
                                <button type="submit" form="delete-image-{{ $image->id }}" aria-label="{{ __('admin.delete') }}">×</button>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="field">
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
                    <span class="field__hint">{{ __('admin.products.images_hint') }}</span>
                </div>
            </div>

            <div class="card">
                <div class="card__head">
                    <h2>{{ __('admin.products.variants') }}</h2>
                    <button type="button" class="btn btn--ghost btn--sm" data-variant-add>+ {{ __('admin.products.add_variant') }}</button>
                </div>
                <p class="field__hint" style="margin-bottom:12px">{{ __('admin.products.variants_hint') }}</p>

                <div class="variants" data-variants>
                    <table>
                        <thead>
                        <tr>
                            <th>{{ __('admin.products.size') }}</th>
                            <th>{{ __('admin.products.color_ar') }}</th>
                            <th>{{ __('admin.products.color_en') }}</th>
                            <th>{{ __('admin.products.color') }}</th>
                            <th>{{ __('admin.products.stock') }}</th>
                            <th>{{ __('admin.products.price_adjust') }}</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php($rows = old('variants', $product->exists ? $product->variants->map(fn ($v) => [
                            'id' => $v->id, 'size' => $v->size, 'color_ar' => $v->color_ar,
                            'color_en' => $v->color_en, 'color_hex' => $v->color_hex,
                            'stock' => $v->stock, 'price_adjust' => $v->price_adjust,
                        ])->all() : []))
                        @foreach ($rows as $i => $row)
                            <tr>
                                <td>
                                    <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">
                                    <input type="text" name="variants[{{ $i }}][size]" value="{{ $row['size'] ?? '' }}" placeholder="M" maxlength="40">
                                </td>
                                <td><input type="text" name="variants[{{ $i }}][color_ar]" value="{{ $row['color_ar'] ?? '' }}" placeholder="أسود" maxlength="60"></td>
                                <td><input type="text" name="variants[{{ $i }}][color_en]" value="{{ $row['color_en'] ?? '' }}" placeholder="Black" maxlength="60" dir="ltr"></td>
                                <td>
                                    <input type="color" name="variants[{{ $i }}][color_hex]" value="{{ $row['color_hex'] ?? '#000000' }}" style="width:44px;padding:2px">
                                </td>
                                <td><input type="number" name="variants[{{ $i }}][stock]" value="{{ $row['stock'] ?? 0 }}" min="0" style="width:74px"></td>
                                <td><input type="number" step="0.01" name="variants[{{ $i }}][price_adjust]" value="{{ $row['price_adjust'] ?? 0 }}" style="width:88px"></td>
                                <td><button type="button" class="btn btn--danger btn--sm" data-variant-remove>×</button></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <script type="text/template" id="variant-row-template">
                    <td>
                        <input type="hidden" name="variants[__INDEX__][id]" value="">
                        <input type="text" name="variants[__INDEX__][size]" value="" placeholder="M" maxlength="40">
                    </td>
                    <td><input type="text" name="variants[__INDEX__][color_ar]" value="" placeholder="أسود" maxlength="60"></td>
                    <td><input type="text" name="variants[__INDEX__][color_en]" value="" placeholder="Black" maxlength="60" dir="ltr"></td>
                    <td><input type="color" name="variants[__INDEX__][color_hex]" value="#000000" style="width:44px;padding:2px"></td>
                    <td><input type="number" name="variants[__INDEX__][stock]" value="0" min="0" style="width:74px"></td>
                    <td><input type="number" step="0.01" name="variants[__INDEX__][price_adjust]" value="0" style="width:88px"></td>
                    <td><button type="button" class="btn btn--danger btn--sm" data-variant-remove>×</button></td>
                </script>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">{{ __('admin.cancel') }}</a>
            <button type="submit" class="btn btn--accent">{{ __('admin.save') }}</button>
        </div>
    </form>

    @if ($product->exists)
        @foreach ($product->images as $image)
            <form id="delete-image-{{ $image->id }}" method="post"
                  action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                  data-confirm="{{ __('admin.confirm_delete') }}" style="display:none">
                @csrf @method('delete')
            </form>
        @endforeach
    @endif
@endsection
