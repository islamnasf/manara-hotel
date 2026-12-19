<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $company->t('name'))</title>
    <meta name="description" content="@yield('meta_description', $company->t('description'))">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script>
        (function () { try { var s = localStorage.getItem('manara-theme'); document.documentElement.dataset.theme = s || 'dark'; } catch (e) {} })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header" data-header>
    <div class="wrap bar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">{{ mb_substr($company->t('name'), 0, 1) }}</span>
            <span class="brand-text">
                <strong>{{ $company->t('name') }}</strong>
                <span>{{ __('ui.company.group') }}</span>
            </span>
        </a>
        <nav class="nav">
            <a href="#hotels">{{ __('ui.company.our_hotels') }}</a>
            <a href="#about">{{ __('ui.company.about') }}</a>
            <a href="#contact">{{ __('ui.company.contact') }}</a>
        </nav>
        <div class="header-actions">
            <form method="POST" action="{{ route('locale.switch', $locale === 'ar' ? 'en' : 'ar') }}">
                @csrf
                <button type="submit" class="icon-btn lang-switch">{{ __('ui.nav.language') }}</button>
            </form>
            <button type="button" class="icon-btn" data-theme-toggle aria-label="{{ __('ui.nav.theme') }}">
                <svg data-theme-icon="dark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5 19 19M19 5l-1.5 1.5M6.5 17.5 5 19"/></svg>
                <svg data-theme-icon="light" style="display:none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M20 14.5A8.5 8.5 0 1 1 10 4a7 7 0 0 0 10 10.5Z"/></svg>
            </button>
        </div>
    </div>
</header>

<main>@yield('content')</main>
<footer class="site-footer" id="contact">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <span class="brand" style="margin-bottom:1rem">
                    <span class="brand-mark">{{ mb_substr($company->t('name'), 0, 1) }}</span>
                    <span class="brand-text"><strong>{{ $company->t('name') }}</strong><span>{{ __('ui.company.group') }}</span></span>
                </span>
                <p style="max-width:36ch;font-size:0.9rem">{{ $company->t('tagline') }}</p>
                <span class="demo-note">{{ __('ui.brand.demo') }}</span>
            </div>
            <div>
                <h4>{{ __('ui.company.our_hotels') }}</h4>
                <ul>
                    @foreach ($hotels as $h)
                        <li><a href="{{ route('hotel.home', $h) }}">{{ $h->t('name') }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>{{ __('ui.footer.contact') }}</h4>
                <ul>
                    @if ($company->phone)<li><a href="tel:{{ $company->phone }}" dir="ltr">{{ $company->phone }}</a></li>@endif
                    @if ($company->email)<li><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></li>@endif
                    <li><a href="{{ route('login') }}">{{ __('ui.footer.admin') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ $company->t('name') }} · {{ __('ui.footer.rights') }}</span>
        </div>
    </div>
</footer>

@livewireScripts
</body>
</html>
