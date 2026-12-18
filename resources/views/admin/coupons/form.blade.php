@extends('layouts.admin')

@section('title', $coupon->exists ? __('admin.coupons.edit') : __('admin.coupons.new'))
@section('heading', $coupon->exists ? __('admin.coupons.edit') : __('admin.coupons.new'))

@section('content')
    <form method="post" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="card">
        @csrf
        @if ($coupon->exists) @method('put') @endif

        <div class="form-grid">
            <div class="field">
                <label for="code">{{ __('admin.coupons.code') }} *</label>
                <input id="code" type="text" name="code" value="{{ old('code', $coupon->code) }}" required maxlength="40" dir="ltr" style="text-transform:uppercase">
            </div>
            <div class="field">
                <label for="type">{{ __('admin.coupons.type') }} *</label>
                <select id="type" name="type" required>
                    <option value="percent" @selected(old('type', $coupon->type) === 'percent')>{{ __('admin.coupons.percent') }}</option>
                    <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>{{ __('admin.coupons.fixed') }}</option>
                </select>
            </div>
            <div class="field">
                <label for="value">{{ __('admin.coupons.value') }} *</label>
                <input id="value" type="number" step="0.01" min="0.01" name="value" value="{{ old('value', $coupon->value) }}" required>
            </div>
            <div class="field">
                <label for="min_order">{{ __('admin.coupons.min_order') }}</label>
                <input id="min_order" type="number" step="0.01" min="0" name="min_order" value="{{ old('min_order', $coupon->min_order ?? 0) }}">
            </div>
            <div class="field">
                <label for="max_uses">{{ __('admin.coupons.max_uses') }}</label>
                <input id="max_uses" type="number" min="1" name="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}">
                <span class="field__hint">{{ __('admin.coupons.max_uses_hint') }}</span>
            </div>
            <div class="field">
                <label for="expires_at">{{ __('admin.coupons.expires') }}</label>
                <input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}">
            </div>
            <div class="field field--full">
                <label class="checkbox">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))>
                    <span>{{ __('admin.coupons.active') }}</span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.coupons.index') }}" class="btn btn--ghost">{{ __('admin.cancel') }}</a>
            <button type="submit" class="btn btn--accent">{{ __('admin.save') }}</button>
        </div>
    </form>
@endsection
