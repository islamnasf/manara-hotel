@extends('layouts.public')

@section('title', $room->t('name').' · '.$hotel->t('name'))

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('hotel.rooms', ['hotel' => $hotel, 'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString()]) }}" class="eyebrow" style="gap:0.4rem">
                <x-icon name="arrow-right" size="14" /> {{ __('ui.rooms.title') }}
            </a>
            <h1>{{ $room->t('name') }}</h1>
            <p>{{ $room->t('description') }}</p>
        </div>
    </section>

    <section class="section" style="padding-top:clamp(28px,4vw,48px)">
        <div class="wrap room-detail">
            <div>
                <div class="room-gallery reveal">
                    @if ($room->imageUrl())
                        <img class="main" src="{{ $room->imageUrl() }}" alt="{{ $room->t('name') }}">
                    @endif
                    @foreach (array_slice($room->galleryUrls(), 0, 2) as $url)
                        <img src="{{ $url }}" alt="{{ $room->t('name') }}" loading="lazy">
                    @endforeach
                </div>

                <div class="spec-list">
                    <div class="spec"><x-icon name="bed" /> <span>{{ $room->beds }} {{ __('ui.rooms.beds') }}</span></div>
                    <div class="spec"><x-icon name="users" /> <span>{{ $room->adults }} {{ $room->adults == 1 ? __('ui.booking.adult') : __('ui.rooms.adults') }}@if ($room->children) · {{ $room->children }} {{ $room->children == 1 ? __('ui.booking.child') : __('ui.rooms.children') }}@endif</span></div>
                    @if ($room->size_m2)
                        <div class="spec"><x-icon name="ruler" /> <span>{{ $room->size_m2 }} {{ __('ui.rooms.unit_m2') }}</span></div>
                    @endif
                    <div class="spec"><x-icon name="bed" /> <span>{{ $room->t('bed') }}</span></div>
                    <div class="spec"><x-icon name="eye" /> <span>{{ $room->t('view') }}</span></div>
                </div>

                <h2 style="font-size:1.4rem;margin:2rem 0 1rem">{{ __('ui.rooms.amenities') }}</h2>
                <div class="spec-list">
                    @foreach (($room->amenities ?? []) as $key)
                        <div class="spec"><x-icon name="check" /> <span>{{ __('ui.amenities.'.$key) }}</span></div>
                    @endforeach
                </div>

                <h2 style="font-size:1.4rem;margin:2.4rem 0 1rem">{{ __('ui.rooms.price_calendar') }}</h2>
                <div style="display:flex;gap:0.5rem;overflow-x:auto;padding-bottom:0.6rem">
                    @foreach ($nextNights as $night)
                        <div style="min-width:104px;border:1px solid var(--line);border-radius:12px;padding:0.6rem 0.7rem;background:var(--surface)">
                            <div style="font-size:0.72rem;color:var(--ink-mute)">{{ $night['date']->translatedFormat('D d M') }}</div>
                            <div style="font-size:0.95rem;margin-top:0.2rem">{{ number_format($night['price']) }} <span style="font-size:0.7rem;color:var(--ink-mute)">{{ __('ui.common.sar') }}</span></div>
                            @if ($night['label'])
                                <div style="font-size:0.66rem;color:var(--gold);margin-top:0.15rem">{{ $night['label'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                @livewire('public.booking-form', [
                    'room' => $room,
                    'initialCheckIn' => $checkIn->toDateString(),
                    'initialCheckOut' => $checkOut->toDateString(),
                    'initialAdults' => $adults,
                    'initialChildren' => $children,
                ])
            </div>
        </div>
    </section>

    @if ($otherRooms->isNotEmpty())
        <section class="section section--soft">
            <div class="wrap">
                <div class="section-head reveal">
                    <h2>{{ __('ui.rooms.other_rooms') }}</h2>
                </div>
                <div class="rooms-grid">
                    @foreach ($otherRooms as $other)
                        <article class="room-card reveal">
                            <div class="media">
                                @if ($other->imageUrl())
                                    <img src="{{ $other->imageUrl() }}" alt="{{ $other->t('name') }}" loading="lazy">
                                @endif
                            </div>
                            <div class="body">
                                <h3>{{ $other->t('name') }}</h3>
                                <div class="foot">
                                    <div class="price">
                                        <small>{{ __('ui.rooms.from') }}</small>
                                        <strong>{{ number_format($other->base_price) }}<em>{{ __('ui.common.sar') }}</em></strong>
                                    </div>
                                    <a href="{{ route('hotel.room', ['hotel' => $hotel, 'room' => $other]) }}" class="btn btn-outline" style="padding:0.6rem 1rem;font-size:0.84rem">{{ __('ui.rooms.details') }}</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
