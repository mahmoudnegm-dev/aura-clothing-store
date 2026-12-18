<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ locale_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('admin.login.title') }} · {{ store_name() }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login">
    <div class="login__card">
        <div class="login__brand">
            <span class="login__mark">{{ mb_substr(store_name(), 0, 1) }}</span>
            <strong>{{ store_name() }}</strong>
        </div>
        <div class="demo-banner" role="note">
            <strong>{{ __('shop.demo.title') }}</strong>
            <span>{{ __('shop.demo.text') }}</span>
        </div>
        <h1>{{ __('admin.login.heading') }}</h1>
        <p>{{ __('admin.login.subtitle') }}</p>

        @if ($errors->any())
            <div class="alert alert--err" style="margin-bottom:14px">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('admin.login.attempt') }}" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            <div class="field">
                <label for="email">{{ __('admin.login.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr">
            </div>
            <div class="field">
                <label for="password">{{ __('admin.login.password') }}</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" dir="ltr">
            </div>
            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                <span>{{ __('admin.login.remember') }}</span>
            </label>
            <button type="submit" class="btn btn--block">{{ __('admin.login.submit') }}</button>
        </form>
    </div>
</div>
</body>
</html>
