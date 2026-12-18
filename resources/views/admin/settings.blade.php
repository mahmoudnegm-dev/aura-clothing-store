@extends('layouts.admin')

@section('title', __('admin.nav.settings'))
@section('heading', __('admin.nav.settings'))

@section('content')
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        <div class="grid-2">
            <div class="card">
                <div class="section-title" style="margin-top:0">{{ __('admin.settings.store') }}</div>
                <div class="form-grid">
                    <div class="field">
                        <label for="store_name_ar">{{ __('admin.settings.store_name_ar') }} *</label>
                        <input id="store_name_ar" type="text" name="store_name_ar" value="{{ old('store_name_ar', $values['store_name_ar']) }}" required maxlength="80">
                    </div>
                    <div class="field">
                        <label for="store_name_en">{{ __('admin.settings.store_name_en') }} *</label>
                        <input id="store_name_en" type="text" name="store_name_en" value="{{ old('store_name_en', $values['store_name_en']) }}" required maxlength="80" dir="ltr">
                    </div>
                    <div class="field">
                        <label for="tagline_ar">{{ __('admin.settings.tagline_ar') }}</label>
                        <input id="tagline_ar" type="text" name="tagline_ar" value="{{ old('tagline_ar', $values['tagline_ar']) }}" maxlength="160">
                    </div>
                    <div class="field">
                        <label for="tagline_en">{{ __('admin.settings.tagline_en') }}</label>
                        <input id="tagline_en" type="text" name="tagline_en" value="{{ old('tagline_en', $values['tagline_en']) }}" maxlength="160" dir="ltr">
                    </div>
                    <div class="field field--full">
                        <label for="about_ar">{{ __('admin.settings.about_ar') }}</label>
                        <textarea id="about_ar" name="about_ar" maxlength="3000">{{ old('about_ar', $values['about_ar']) }}</textarea>
                    </div>
                    <div class="field field--full">
                        <label for="about_en">{{ __('admin.settings.about_en') }}</label>
                        <textarea id="about_en" name="about_en" maxlength="3000" dir="ltr">{{ old('about_en', $values['about_en']) }}</textarea>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:16px">
                <div class="card">
                    <div class="section-title" style="margin-top:0">{{ __('admin.settings.contact') }}</div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="phone">{{ __('admin.settings.phone') }}</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $values['phone']) }}" maxlength="30" dir="ltr">
                        </div>
                        <div class="field">
                            <label for="whatsapp">{{ __('admin.settings.whatsapp') }}</label>
                            <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', $values['whatsapp']) }}" maxlength="30" dir="ltr">
                        </div>
                        <div class="field field--full">
                            <label for="email">{{ __('admin.settings.email') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $values['email']) }}" maxlength="120" dir="ltr">
                        </div>
                        <div class="field">
                            <label for="address_ar">{{ __('admin.settings.address_ar') }}</label>
                            <input id="address_ar" type="text" name="address_ar" value="{{ old('address_ar', $values['address_ar']) }}" maxlength="200">
                        </div>
                        <div class="field">
                            <label for="address_en">{{ __('admin.settings.address_en') }}</label>
                            <input id="address_en" type="text" name="address_en" value="{{ old('address_en', $values['address_en']) }}" maxlength="200" dir="ltr">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="section-title" style="margin-top:0">{{ __('admin.settings.commerce') }}</div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="currency_ar">{{ __('admin.settings.currency_ar') }}</label>
                            <input id="currency_ar" type="text" name="currency_ar" value="{{ old('currency_ar', $values['currency_ar']) }}" maxlength="12">
                        </div>
                        <div class="field">
                            <label for="currency_en">{{ __('admin.settings.currency_en') }}</label>
                            <input id="currency_en" type="text" name="currency_en" value="{{ old('currency_en', $values['currency_en']) }}" maxlength="12" dir="ltr">
                        </div>
                        <div class="field">
                            <label for="shipping_flat">{{ __('admin.settings.shipping_flat') }}</label>
                            <input id="shipping_flat" type="number" step="0.01" min="0" name="shipping_flat" value="{{ old('shipping_flat', $values['shipping_flat']) }}">
                            <span class="field__hint">{{ __('admin.settings.shipping_hint') }}</span>
                        </div>
                        <div class="field">
                            <label for="free_shipping_threshold">{{ __('admin.settings.free_shipping') }}</label>
                            <input id="free_shipping_threshold" type="number" step="0.01" min="0" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $values['free_shipping_threshold']) }}">
                            <span class="field__hint">{{ __('admin.settings.free_shipping_hint') }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="section-title" style="margin-top:0">{{ __('admin.settings.social') }}</div>
                    <div class="form-grid">
                        <div class="field field--full">
                            <label for="facebook">Facebook</label>
                            <input id="facebook" type="url" name="facebook" value="{{ old('facebook', $values['facebook']) }}" maxlength="200" dir="ltr" placeholder="https://">
                        </div>
                        <div class="field field--full">
                            <label for="instagram">Instagram</label>
                            <input id="instagram" type="url" name="instagram" value="{{ old('instagram', $values['instagram']) }}" maxlength="200" dir="ltr" placeholder="https://">
                        </div>
                        <div class="field field--full">
                            <label for="tiktok">TikTok</label>
                            <input id="tiktok" type="url" name="tiktok" value="{{ old('tiktok', $values['tiktok']) }}" maxlength="200" dir="ltr" placeholder="https://">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--accent">{{ __('admin.save') }}</button>
        </div>
    </form>
@endsection
