<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? __('dashboard.title') }} · {{ $hotel->t('name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="dash-body">
<div class="dash-shell">
    <aside class="dash-side">
        <a href="{{ route('dashboard.overview') }}" class="brand" wire:navigate>
            <span class="brand-mark">{{ mb_substr($hotel->t('name'), 0, 1) }}</span>
            <span class="brand-text">
                <strong>{{ $hotel->t('name') }}</strong>
                <span>{{ __('dashboard.title') }}</span>
            </span>
        </a>

        @if (($companyHotelCount ?? 0) > 1)
        <form method="POST" action="{{ route('dashboard.switch-hotel') }}" style="margin-bottom:0.4rem">
            @csrf
            <label class="dash-label">{{ __('dashboard.switch_hotel') }}</label>
            <select name="hotel_id" class="dash-select" onchange="this.form.submit()">
                @foreach (\App\Models\Hotel::current()->company?->hotels ?? collect() as $h)
                    <option value="{{ $h->id }}" @selected($h->id === $hotel->id)>{{ $h->t('name') }}</option>
                @endforeach
            </select>
        </form>
        @endif

        <nav class="dash-nav">
            <a href="{{ route('dashboard.overview') }}" class="{{ request()->routeIs('dashboard.overview') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="grid" /> <span>{{ __('dashboard.overview') }}</span>
            </a>
            <a href="{{ route('dashboard.bookings') }}" class="{{ request()->routeIs('dashboard.bookings') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="calendar" /> <span>{{ __('dashboard.bookings') }}</span>
            </a>
            <a href="{{ route('dashboard.calendar') }}" class="{{ request()->routeIs('dashboard.calendar') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="clock" /> <span>{{ __('dashboard.calendar') }}</span>
            </a>
            <a href="{{ route('dashboard.rooms') }}" class="{{ request()->routeIs('dashboard.rooms') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="bed" /> <span>{{ __('dashboard.rooms') }}</span>
            </a>
            <a href="{{ route('dashboard.rates') }}" class="{{ request()->routeIs('dashboard.rates') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="star" /> <span>{{ __('dashboard.rates') }}</span>
            </a>
            <a href="{{ route('dashboard.hotel') }}" class="{{ request()->routeIs('dashboard.hotel') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="settings" /> <span>{{ __('dashboard.hotel') }}</span>
            </a>
            <a href="{{ route('dashboard.company') }}" class="{{ request()->routeIs('dashboard.company') ? 'is-active' : '' }}" wire:navigate>
                <x-icon name="globe" /> <span>{{ __('dashboard.company') }}</span>
            </a>
        </nav>

        <div style="margin-top:auto;display:flex;flex-direction:column;gap:0.5rem">
            <a href="{{ route('hotel.home', \App\Models\Hotel::current()) }}" target="_blank" class="dash-btn" style="justify-content:center">
                <x-icon name="globe" size="15" /> {{ __('dashboard.view_site') }}
            </a>
            <form method="POST" action="{{ route('locale.switch', $locale === 'ar' ? 'en' : 'ar') }}">
                @csrf
                <button type="submit" class="dash-btn" style="justify-content:center;width:100%">
                    <x-icon name="globe" size="15" /> {{ __('ui.nav.language') }}
                </button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dash-btn dash-btn-danger" style="justify-content:center;width:100%">
                    <x-icon name="logout" size="15" /> {{ __('dashboard.logout') }}
                </button>
            </form>
        </div>
    </aside>

    <div class="dash-main">
        @if (session('status'))
            <div class="dash-flash">{{ session('status') }}</div>
        @endif
        {{ $slot }}
    </div>
</div>
@livewireScripts
</body>
</html>
