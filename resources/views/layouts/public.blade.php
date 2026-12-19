<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $hotel->t('name').' · '.$hotel->t('city'))</title>
    <meta name="description" content="@yield('meta_description', $hotel->t('intro'))">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', $hotel->t('name'))">
    <meta property="og:description" content="@yield('meta_description', $hotel->t('intro'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($hotel->heroUrl())
        <meta property="og:image" content="{{ $hotel->heroUrl() }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Jost:wght@300;400;500&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('manara-theme');
                document.documentElement.dataset.theme = saved || 'dark';
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
<header class="site-header" data-header>
    <div class="wrap bar">
        <a href="{{ route('hotel.home', $hotel) }}" class="brand">
            <span class="brand-mark">{{ mb_substr($hotel->t('name'), 0, 1) }}</span>
            <span class="brand-text">
                <strong>{{ $hotel->t('name') }}</strong>
                <span>{{ $hotel->t('city') }}</span>
            </span>
        </a>

        <nav class="nav">
            <a href="{{ route('hotel.home', $hotel) }}#rooms">{{ __('ui.nav.rooms') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#about">{{ __('ui.nav.about') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#gallery">{{ __('ui.nav.gallery') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#amenities">{{ __('ui.nav.amenities') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#location">{{ __('ui.nav.location') }}</a>
            @if (($companyHotelCount ?? 0) > 1)
                <a href="{{ route('home') }}">{{ __('ui.nav.group') }}</a>
            @endif
        </nav>

        <div class="header-actions">
            <form method="POST" action="{{ route('locale.switch', $locale === 'ar' ? 'en' : 'ar') }}">
                @csrf
                <button type="submit" class="icon-btn lang-switch" title="{{ __('ui.nav.language') }}">
                    {{ __('ui.nav.language') }}
                </button>
            </form>

            <button type="button" class="icon-btn" data-theme-toggle title="{{ __('ui.nav.theme') }}" aria-label="{{ __('ui.nav.theme') }}">
                <svg data-theme-icon="dark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5 19 19M19 5l-1.5 1.5M6.5 17.5 5 19"/></svg>
                <svg data-theme-icon="light" style="display:none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M20 14.5A8.5 8.5 0 1 1 10 4a7 7 0 0 0 10 10.5Z"/></svg>
            </button>

            <a href="{{ route('hotel.rooms', $hotel) }}" class="btn btn-gold">{{ __('ui.nav.book') }}</a>

            <button type="button" class="icon-btn menu-toggle" data-menu-open aria-label="{{ __('ui.nav.menu') }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
</header>

<div class="mobile-menu" data-mobile-menu>
    <div class="wrap" style="display:flex;justify-content:space-between;align-items:center">
        <span class="brand-text"><strong>{{ $hotel->t('name') }}</strong><span>{{ $hotel->t('city') }}</span></span>
        <button type="button" class="icon-btn" data-menu-close aria-label="close">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>
    <div class="wrap">
        <nav>
            <a href="{{ route('hotel.home', $hotel) }}#rooms">{{ __('ui.nav.rooms') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#about">{{ __('ui.nav.about') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#gallery">{{ __('ui.nav.gallery') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#amenities">{{ __('ui.nav.amenities') }}</a>
            <a href="{{ route('hotel.home', $hotel) }}#location">{{ __('ui.nav.location') }}</a>
            <a href="{{ route('hotel.rooms', $hotel) }}">{{ __('ui.nav.book') }}</a>
            @if (($companyHotelCount ?? 0) > 1)
                <a href="{{ route('home') }}">{{ __('ui.nav.group') }}</a>
            @endif
        </nav>
    </div>
</div>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <a href="{{ route('hotel.home', $hotel) }}" class="brand" style="margin-bottom:1rem">
                    <span class="brand-mark">{{ mb_substr($hotel->t('name'), 0, 1) }}</span>
                    <span class="brand-text">
                        <strong>{{ $hotel->t('name') }}</strong>
                        <span>{{ $hotel->t('city') }}</span>
                    </span>
                </a>
                <p style="max-width:34ch;font-size:0.9rem">{{ $hotel->t('tagline') }}</p>
                @if ($hotel->is_demo)
                    <span class="demo-note">{{ __('ui.brand.demo') }}</span>
                @endif
            </div>

            <div>
                <h4>{{ __('ui.footer.quick') }}</h4>
                <ul>
                    <li><a href="{{ route('hotel.home', $hotel) }}#rooms">{{ __('ui.nav.rooms') }}</a></li>
                    <li><a href="{{ route('hotel.home', $hotel) }}#gallery">{{ __('ui.nav.gallery') }}</a></li>
                    <li><a href="{{ route('hotel.home', $hotel) }}#location">{{ __('ui.nav.location') }}</a></li>
                    <li><a href="{{ route('hotel.rooms', $hotel) }}">{{ __('ui.nav.book') }}</a></li>
                </ul>
            </div>

            <div>
                <h4>{{ __('ui.footer.contact') }}</h4>
                <ul>
                    @if ($hotel->phone)
                        <li><a href="tel:{{ $hotel->phone }}" dir="ltr">{{ $hotel->phone }}</a></li>
                    @endif
                    @if ($hotel->email)
                        <li><a href="mailto:{{ $hotel->email }}">{{ $hotel->email }}</a></li>
                    @endif
                    @if ($hotel->whatsappUrl())
                        <li><a href="{{ $hotel->whatsappUrl() }}" target="_blank" rel="noopener">{{ __('ui.location.whatsapp') }}</a></li>
                    @endif
                    <li><a href="{{ route('login') }}">{{ __('ui.footer.admin') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ $hotel->t('name') }} · {{ __('ui.footer.rights') }}</span>
            <span>{{ $hotel->t('address') }}</span>
        </div>
    </div>
</footer>

@if ($hotel->whatsappUrl())
    <a href="{{ $hotel->whatsappUrl() }}" target="_blank" rel="noopener" class="wa-fab" aria-label="WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Zm5.8 14.05c-.24.68-1.42 1.3-1.95 1.35-.53.05-1.02.24-3.44-.72-2.9-1.15-4.72-4.14-4.86-4.33-.14-.19-1.15-1.54-1.15-2.94 0-1.4.73-2.09 1-2.37.26-.29.58-.36.77-.36.19 0 .39 0 .55.01.18.01.42-.07.65.5.24.58.82 2.01.89 2.16.07.14.12.31.02.5-.09.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.29-.12.58.17.29.75 1.24 1.61 2.01 1.11.99 2.05 1.3 2.34 1.44.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.26.09 1.66.78 1.94.92.29.14.48.21.55.33.07.12.07.68-.17 1.36Z"/></svg>
    </a>
@endif

@livewireScripts
</body>
</html>
