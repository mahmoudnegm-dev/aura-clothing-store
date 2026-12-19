@extends('layouts.store')

@section('title', __('shop.auth.register_title').' — '.store_name())
@section('body_class', 'auth-page')

@section('content')
    <section class="section section--tight">
        <div class="container auth">
            <div class="auth__card">
                <span class="eyebrow">{{ __('shop.auth.register_eyebrow') }}</span>
                <h1 class="auth__title">{{ __('shop.auth.register_title') }}</h1>
                <p class="auth__lead">{{ __('shop.auth.register_lead') }}</p>

                <form action="{{ route('register.attempt') }}" method="post" class="form" novalidate>
                    @csrf
                    <div class="field">
                        <label for="name">{{ __('shop.auth.name') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" @class(['is-invalid' => $errors->has('name')])>
                        @error('name')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="email">{{ __('shop.auth.email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" @class(['is-invalid' => $errors->has('email')])>
                        @error('email')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="phone">{{ __('shop.auth.phone') }}</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" inputmode="numeric" placeholder="01xxxxxxxxx" autocomplete="tel" @class(['is-invalid' => $errors->has('phone')])>
                        @error('phone')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label for="password">{{ __('shop.auth.password') }}</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" @class(['is-invalid' => $errors->has('password')])>
                            @error('password')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="password_confirmation">{{ __('shop.auth.password_confirm') }}</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>
                    <label class="check">
                        <input type="checkbox" name="terms" value="1" required>
                        <span>{{ __('shop.auth.terms') }}</span>
                    </label>
                    @error('terms')<span class="field__error">{{ $message }}</span>@enderror
                    <button type="submit" class="btn btn--accent btn--block">{{ __('shop.auth.register_cta') }}</button>
                </form>

                <p class="auth__alt">
                    {{ __('shop.auth.have_account') }}
                    <a href="{{ route('login') }}">{{ __('shop.auth.login_cta') }}</a>
                </p>
            </div>

            <aside class="auth__aside">
                <h2>{{ __('shop.auth.aside_title') }}</h2>
                <ul class="ticks">
                    <li>{{ __('shop.auth.aside_1') }}</li>
                    <li>{{ __('shop.auth.aside_2') }}</li>
                    <li>{{ __('shop.auth.aside_3') }}</li>
                </ul>
            </aside>
        </div>
    </section>
@endsection
