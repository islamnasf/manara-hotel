@extends('layouts.public')

@section('title', $hotel->t('name').' · '.$hotel->t('city'))

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="hero-media">
            @if ($hotel->heroUrl())
                <img src="{{ $hotel->heroUrl() }}" alt="{{ $hotel->t('name') }}">
            @endif
        </div>

        <div class="wrap hero-inner">
            <div class="hero-stars reveal">{!! str_repeat('★', max(1, $hotel->stars)) !!}</div>
            <h1 class="reveal" data-delay="1">{{ $hotel->t('name') }}</h1>
            <p class="hero-tagline reveal" data-delay="2">{{ $hotel->t('tagline') }}</p>

            <div class="hero-meta reveal" data-delay="2">
                <span><x-icon name="pin" />{{ $hotel->t('address') }}</span>
                @if ($hotel->t('distance'))
                    <span><x-icon name="clock" />{{ $hotel->t('distance') }}</span>
                @endif
                @if ($priceFrom)
                    <span><x-icon name="star" />{{ __('ui.hero.from') }} {{ number_format(min($priceFrom)) }} {{ __('ui.common.sar') }} {{ __('ui.hero.per_night') }}</span>
                @endif
            </div>

            <div class="hero-actions reveal" data-delay="3">
                <a href="{{ route('hotel.rooms', ['hotel' => $hotel, 'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString()]) }}" class="btn btn-gold">
                    {{ __('ui.hero.cta') }}
                    <x-icon name="arrow-left" class="rtl-flip" />
                </a>
                <a href="#rooms" class="btn btn-outline">{{ __('ui.hero.explore') }}</a>
            </div>
        </div>

        <span class="hero-scroll">{{ __('ui.hero.scroll') }}</span>
    </section>

    {{-- Booking bar --}}
    <div class="wrap booking-bar-wrap">
        <form class="booking-bar" method="GET" action="{{ route('hotel.rooms', $hotel) }}">
            <div class="booking-field">
                <label for="bar-checkin">{{ __('ui.booking.check_in') }}</label>
                <input id="bar-checkin" type="date" name="check_in" value="{{ $checkIn->toDateString() }}" min="{{ today()->toDateString() }}">
            </div>
            <div class="booking-field">
                <label for="bar-checkout">{{ __('ui.booking.check_out') }}</label>
                <input id="bar-checkout" type="date" name="check_out" value="{{ $checkOut->toDateString() }}" min="{{ today()->addDay()->toDateString() }}">
            </div>
            <div class="booking-field">
                <label for="bar-adults">{{ __('ui.booking.adults') }}</label>
                <select id="bar-adults" name="adults">
                    @foreach ([1, 2, 3, 4] as $n)
                        <option value="{{ $n }}" @selected($n === 2)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="booking-field">
                <label for="bar-children">{{ __('ui.booking.children') }}</label>
                <select id="bar-children" name="children">
                    @foreach ([0, 1, 2, 3] as $n)
                        <option value="{{ $n }}" @selected($n === 0)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-gold">{{ __('ui.booking.search') }}</button>
        </form>
    </div>

    {{-- About --}}
    <section class="section" id="about">
        <div class="wrap about-grid">
            <div class="about-media reveal">
                @if ($gallery->isNotEmpty())
                    <img src="{{ $gallery->first()->url() }}" alt="{{ $gallery->first()->caption() }}">
                @endif
                <div class="about-badge">
                    <strong>{{ $hotel->t('distance') ? preg_replace('/[^0-9٠-٩]/u', '', $hotel->t('distance')) : $hotel->stars }}</strong>
                    <span>{{ __('ui.about.distance') }}</span>
                </div>
            </div>

            <div class="about-copy reveal" data-delay="1">
                <span class="eyebrow">{{ __('ui.about.title') }}</span>
                <h2>{{ $hotel->t('tagline') }}</h2>
                <p>{{ $hotel->t('intro') }}</p>
                <div style="margin-top:1.6rem">
                    <a href="#rooms" class="btn btn-outline">{{ __('ui.nav.rooms') }}</a>
                </div>

                <div class="about-stats">
                    <div>
                        <strong>{{ $rooms->sum('total_units') }}</strong>
                        <span>{{ __('ui.about.stats_rooms') }}</span>
                    </div>
                    <div>
                        <strong>{{ $hotel->stars }}★</strong>
                        <span>{{ __('ui.about.stats_stars') }}</span>
                    </div>
                    <div>
                        <strong>24</strong>
                        <span>{{ __('ui.about.stats_service') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Rooms --}}
    <section class="section section--soft" id="rooms">
        <div class="wrap">
            <div class="section-head reveal">
                <span class="eyebrow">{{ __('ui.nav.rooms') }}</span>
                <h2>{{ __('ui.rooms.title') }}</h2>
                <p>{{ __('ui.rooms.subtitle') }}</p>
            </div>

            <div class="rooms-grid">
                @foreach ($rooms as $room)
                    <article class="room-card reveal" data-delay="{{ $loop->index % 3 }}">
                        <div class="media">
                            @if ($room->imageUrl())
                                <img src="{{ $room->imageUrl() }}" alt="{{ $room->t('name') }}" loading="lazy">
                            @endif
                            <span class="badge">{{ $room->t('view') }}</span>
                        </div>
                        <div class="body">
                            <h3>{{ $room->t('name') }}</h3>
                            <div class="meta">
                                <span><x-icon name="users" />{{ $room->adults }} {{ $room->adults == 1 ? __('ui.booking.adult') : __('ui.rooms.adults') }}</span>
                                <span><x-icon name="bed" />{{ $room->beds }} {{ __('ui.rooms.beds') }}</span>
                                @if ($room->size_m2)
                                    <span><x-icon name="ruler" />{{ $room->size_m2 }} {{ __('ui.rooms.unit_m2') }}</span>
                                @endif
                                <span><x-icon name="bed" />{{ $room->t('bed') }}</span>
                            </div>
                            <p>{{ \Illuminate\Support\Str::limit($room->t('description'), 118) }}</p>
                            <div class="foot">
                                <div class="price">
                                    <small>{{ __('ui.rooms.from') }}</small>
                                    <strong>{{ number_format($priceFrom[$room->id] ?? $room->base_price) }}<em>{{ __('ui.common.sar') }} / {{ __('ui.hero.per_night') }}</em></strong>
                                </div>
                                <a href="{{ route('hotel.room', ['hotel' => $hotel, 'room' => $room, 'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString()]) }}" class="btn btn-outline" style="padding:0.7rem 1.2rem;font-size:0.86rem">
                                    {{ __('ui.rooms.details') }}
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Gallery --}}
    @if ($gallery->isNotEmpty())
        <section class="section" id="gallery">
            <div class="wrap">
                <div class="section-head reveal">
                    <span class="eyebrow">{{ __('ui.gallery.title') }}</span>
                    <h2>{{ __('ui.gallery.title') }}</h2>
                    <p>{{ __('ui.gallery.subtitle') }}</p>
                </div>

                <div class="gallery-grid reveal">
                    @foreach ($gallery as $image)
                        <button type="button"
                                class="{{ $loop->index === 0 ? 'tall wide' : ($loop->index === 3 ? 'wide' : '') }}"
                                data-lightbox="{{ $image->url() }}"
                                aria-label="{{ $image->caption() ?? __('ui.gallery.title') }}">
                            <img src="{{ $image->url() }}" alt="{{ $image->caption() }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Amenities --}}
    <section class="section section--soft" id="amenities">
        <div class="wrap">
            <div class="section-head reveal">
                <span class="eyebrow">{{ __('ui.nav.amenities') }}</span>
                <h2>{{ __('ui.amenities.title') }}</h2>
                <p>{{ __('ui.amenities.subtitle') }}</p>
            </div>

            <div class="amenities-grid reveal">
                @foreach (($hotel->amenities ?? []) as $key)
                    @php
                        $icon = ['wifi' => 'wifi', 'breakfast' => 'coffee', 'shuttle' => 'bus', 'parking' => 'parking', 'front_desk' => 'clock', 'laundry' => 'shirt', 'restaurant' => 'utensils', 'room_service' => 'bell', 'prayer' => 'moon', 'elevator' => 'elevator', 'family' => 'family', 'gym' => 'dumbbell', 'concierge' => 'concierge', 'accessible' => 'accessible'][$key] ?? 'check';
                    @endphp
                    <div class="amenity">
                        <span class="ico"><x-icon :name="$icon" /></span>
                        <strong>{{ __('ui.amenities.'.$key) }}</strong>
                        <span>{{ __('ui.amenities.'.$key.'_desc') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Location --}}
    <section class="section" id="location">
        <div class="wrap">
            <div class="section-head reveal">
                <span class="eyebrow">{{ __('ui.nav.location') }}</span>
                <h2>{{ __('ui.location.title') }}</h2>
                <p>{{ __('ui.location.subtitle') }}</p>
            </div>

            <div class="location-grid">
                <div class="map-frame reveal">
                    @if ($hotel->mapEmbedUrl())
                        <iframe src="{{ $hotel->mapEmbedUrl() }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ __('ui.location.title') }}"></iframe>
                    @endif
                </div>

                <div class="reveal" data-delay="1">
                    <div class="contact-list">
                        @if ($hotel->mapsLink())
                            <div class="row">
                                <x-icon name="globe" class="ico" />
                                <div>
                                    <small>{{ __('ui.location.directions') }}</small>
                                    <a href="{{ $hotel->mapsLink() }}" target="_blank" rel="noopener">Google Maps</a>
                                </div>
                            </div>
                        @endif
                        <div class="row">
                            <x-icon name="pin" class="ico" />
                            <div>
                                <small>{{ __('ui.location.address') }}</small>
                                <p>{{ $hotel->t('address') }}</p>
                            </div>
                        </div>
                        @if ($hotel->phone)
                            <div class="row">
                                <x-icon name="phone" class="ico" />
                                <div>
                                    <small>{{ __('ui.location.phone') }}</small>
                                    <a href="tel:{{ $hotel->phone }}" dir="ltr">{{ $hotel->phone }}</a>
                                </div>
                            </div>
                        @endif
                        @if ($hotel->email)
                            <div class="row">
                                <x-icon name="mail" class="ico" />
                                <div>
                                    <small>{{ __('ui.location.email') }}</small>
                                    <a href="mailto:{{ $hotel->email }}">{{ $hotel->email }}</a>
                                </div>
                            </div>
                        @endif
                        <div class="row">
                            <x-icon name="clock" class="ico" />
                            <div>
                                <small>{{ __('ui.location.checkin') }} / {{ __('ui.location.checkout') }}</small>
                                <p>{{ $hotel->check_in_time }} · {{ $hotel->check_out_time }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <x-icon name="list" class="ico" />
                            <div>
                                <small>{{ __('ui.location.policies') }}</small>
                                <p style="white-space:pre-line">{{ $hotel->t('policies') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section" style="padding-top:0">
        <div class="wrap">
            <div class="cta-band reveal">
                <div>
                    <h2>{{ __('ui.cta.title') }}</h2>
                    <p>{{ __('ui.cta.body') }}</p>
                </div>
                <div class="actions">
                    <a href="{{ route('hotel.rooms', $hotel) }}" class="btn btn-gold">{{ __('ui.cta.button') }}</a>
                    @if ($hotel->whatsappUrl())
                        <a href="{{ $hotel->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-outline">{{ __('ui.cta.whatsapp') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
