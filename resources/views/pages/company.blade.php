@extends('layouts.company')

@section('content')
    <section class="hero" style="min-height:82svh">
        <div class="hero-media">
            @if ($company->heroUrl())
                <img src="{{ $company->heroUrl() }}" alt="{{ $company->t('name') }}">
            @endif
        </div>
        <div class="wrap">
            <span class="eyebrow">{{ __('ui.company.group') }}</span>
            <h1 class="reveal">{{ $company->t('name') }}</h1>
            <p class="hero-tagline reveal" data-delay="1">{{ $company->t('tagline') }}</p>
            <div class="hero-actions reveal" data-delay="2">
                <a href="#hotels" class="btn btn-gold">{{ __('ui.company.explore') }}</a>
                <a href="#about" class="btn btn-outline">{{ __('ui.company.about') }}</a>
            </div>
        </div>
    </section>

    <section class="section" id="hotels">
        <div class="wrap">
            <div class="section-head reveal">
                <span class="eyebrow">{{ __('ui.company.our_hotels') }}</span>
                <h2>{{ __('ui.company.hotels_title') }}</h2>
                <p>{{ __('ui.company.hotels_subtitle') }}</p>
            </div>

            <div class="rooms-grid">
                @foreach ($hotels as $h)
                    <article class="room-card reveal" data-delay="{{ $loop->index % 3 }}">
                        <div class="media">
                            @if ($h->heroUrl())
                                <img src="{{ $h->heroUrl() }}" alt="{{ $h->t('name') }}" loading="lazy">
                            @endif
                            <span class="badge">{{ $h->t('city') }}</span>
                        </div>
                        <div class="body">
                            <h3>{{ $h->t('name') }}</h3>
                            <div class="meta">
                                <span><x-icon name="pin" />{{ $h->t('distance') }}</span>
                                <span><x-icon name="bed" />{{ $roomCounts[$h->id] ?? 0 }} {{ __('ui.company.rooms') }}</span>
                            </div>
                            <p>{{ \Illuminate\Support\Str::limit($h->t('intro'), 130) }}</p>
                            <div class="foot">
                                <div class="price">
                                    <small>{{ __('ui.rooms.from') }}</small>
                                    <strong>{{ number_format($priceFrom[$h->id] ?? 0) }}<em>{{ $h->currencySymbol() }} / {{ __('ui.hero.per_night') }}</em></strong>
                                </div>
                                <a href="{{ route('hotel.home', $h) }}" class="btn btn-outline" style="padding:0.7rem 1.2rem;font-size:0.86rem">
                                    {{ __('ui.company.visit') }}
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--soft" id="about">
        <div class="wrap about-grid">
            <div class="about-media reveal">
                @if ($company->heroUrl())
                    <img src="{{ $company->heroUrl() }}" alt="{{ $company->t('name') }}">
                @endif
                <div class="about-badge">
                    <strong>{{ $hotels->count() }}</strong>
                    <span>{{ __('ui.company.hotels_count') }}</span>
                </div>
            </div>
            <div class="about-copy reveal" data-delay="1">
                <span class="eyebrow">{{ __('ui.company.about') }}</span>
                <h2>{{ $company->t('tagline') }}</h2>
                <p style="white-space:pre-line">{{ $company->t('description') }}</p>
                <div class="about-stats">
                    <div>
                        <strong>{{ $hotels->sum(fn ($h) => $roomCounts[$h->id] ?? 0) }}</strong>
                        <span>{{ __('ui.company.rooms') }}</span>
                    </div>
                    <div>
                        <strong>{{ $hotels->count() }}</strong>
                        <span>{{ __('ui.company.hotels_count') }}</span>
                    </div>
                    <div>
                        <strong>24/7</strong>
                        <span>{{ __('ui.company.reception') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
