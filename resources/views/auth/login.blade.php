<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('dashboard.login_title') }} · {{ $hotel->t('name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dash-body">
<div class="auth-wrap">
    <div class="auth-card">
        <div class="brand" style="margin-bottom:1.4rem">
            <span class="brand-mark">{{ mb_substr($hotel->t('name'), 0, 1) }}</span>
            <span class="brand-text">
                <strong>{{ $hotel->t('name') }}</strong>
                <span>{{ $hotel->t('city') }}</span>
            </span>
        </div>

        <h1>{{ __('dashboard.login_title') }}</h1>
        <p style="margin-bottom:1.4rem">{{ __('dashboard.login_sub') }}</p>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:0.9rem">
            @csrf
            <div>
                <label class="dash-label" for="email">{{ __('dashboard.email') }}</label>
                <input class="dash-input" id="email" type="email" name="email" value="{{ old('email', 'admin@manara.test') }}" required autofocus dir="ltr">
            </div>
            <div>
                <label class="dash-label" for="password">{{ __('dashboard.password') }}</label>
                <input class="dash-input" id="password" type="password" name="password" required dir="ltr">
            </div>
            <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.84rem;color:#a9a294">
                <input type="checkbox" name="remember" value="1">
                {{ __('dashboard.remember') }}
            </label>
            <button type="submit" class="dash-btn dash-btn-gold" style="justify-content:center;padding:0.7rem">{{ __('dashboard.login') }}</button>
        </form>

        <div style="margin-top:1.4rem;padding-top:1.1rem;border-top:1px solid rgba(255,255,255,.08);font-size:0.78rem;color:#8d867a">
            <strong style="color:#c9a86a">{{ __('dashboard.demo_credentials') }}:</strong>
            <div dir="ltr" style="margin-top:0.3rem;font-family:monospace">admin@manara.test · manara2026</div>
        </div>

        <a href="{{ route('hotel.home', \App\Models\Hotel::current()) }}" style="display:inline-block;margin-top:1.2rem;font-size:0.82rem;color:#8d867a">← {{ __('ui.booking.back_home') }}</a>
    </div>
</div>
</body>
</html>
