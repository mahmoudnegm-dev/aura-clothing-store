@extends('layouts.store')

@section('title', __('shop.auth.login_title').' — '.store_name())
@section('body_class', 'auth-page')

@section('content')
    <section class="section section--tight">
        <div class="container auth">
            <div class="auth__card">
                <span class="eyebrow">{{ __('shop.auth.login_eyebrow') }}</span>
                <h1 class="auth__title">{{ __('shop.auth.login_title') }}</h1>
                <p class="auth__lead">{{ __('shop.auth.login_lead') }}</p>

                <form action="{{ route('login.attempt') }}" method="post" class="form" novalidate>
                    @csrf
                    <div class="field">
                        <label for="email">{{ __('shop.auth.email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" @class(['is-invalid' => $errors->has('email')])>
                        @error('email')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="password">{{ __('shop.auth.password') }}</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" @class(['is-invalid' => $errors->has('password')])>
                        @error('password')<span class="field__error">{{ $message }}</span>@enderror
                    </div>
                    <label class="check">
                        <input type="checkbox" name="remember" value="1">
                        <span>{{ __('shop.auth.remember') }}</span>
                    </label>
                    <button type="submit" class="btn btn--accent btn--block">{{ __('shop.auth.login_cta') }}</button>
                </form>

                <p class="auth__alt">
                    {{ __('shop.auth.no_account') }}
                    <a href="{{ route('register') }}">{{ __('shop.auth.register_cta') }}</a>
                </p>
            </div>

            <aside class="auth__aside">
                <h2>{{ __('shop.auth.aside_title') }}</h2>
                <ul class="ticks">
                    <li>{{ __('shop.auth.aside_1') }}</li>
                    <li>{{ __('shop.auth.aside_2') }}</li>
                    <li>{{ __('shop.auth.aside_3') }}</li>
                </ul>
                <a href="{{ route('track.form') }}" class="link-arrow">{{ __('shop.nav.track') }}</a>
            </aside>
        </div>
    </section>
@endsection
