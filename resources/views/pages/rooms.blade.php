@extends('layouts.public')

@section('title', __('ui.rooms.title').' · '.$hotel->t('name'))

@section('content')
    <section class="page-head">
        <div class="wrap">
            <span class="eyebrow">{{ $hotel->t('name') }}</span>
            <h1>{{ __('ui.rooms.title') }}</h1>
            <p>{{ __('ui.rooms.subtitle') }}</p>
        </div>
    </section>

    <section class="section" style="padding-top:clamp(28px,4vw,48px)">
        <div class="wrap">
            <form class="search-bar" method="GET" action="{{ route('hotel.rooms', $hotel) }}">
                <div class="booking-field">
                    <label for="s-in">{{ __('ui.booking.check_in') }}</label>
                    <input id="s-in" type="date" name="check_in" value="{{ $checkIn->toDateString() }}" min="{{ today()->toDateString() }}">
                </div>
                <div class="booking-field">
                    <label for="s-out">{{ __('ui.booking.check_out') }}</label>
                    <input id="s-out" type="date" name="check_out" value="{{ $checkOut->toDateString() }}" min="{{ $checkIn->copy()->addDay()->toDateString() }}">
                </div>
                <div class="booking-field">
                    <label for="s-adults">{{ __('ui.booking.adults') }}</label>
                    <select id="s-adults" name="adults">
                        @foreach ([1, 2, 3, 4] as $n)
                            <option value="{{ $n }}" @selected($n === $adults)>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="booking-field">
                    <label for="s-children">{{ __('ui.booking.children') }}</label>
                    <select id="s-children" name="children">
                        @foreach ([0, 1, 2, 3] as $n)
                            <option value="{{ $n }}" @selected($n === $children)>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-gold">{{ __('ui.booking.search') }}</button>
            </form>

            <p style="font-size:0.86rem;color:var(--ink-mute);margin-bottom:1.4rem">
                {{ $checkIn->translatedFormat('d M Y') }} · {{ $checkOut->translatedFormat('d M Y') }}
                · {{ trans_choice('ui.booking.nights', $checkIn->diffInDays($checkOut), ['count' => $checkIn->diffInDays($checkOut)]) }}
            </p>

            @forelse ($rooms as $row)
                @php $room = $row['room']; @endphp
                <article class="result-card reveal {{ $row['available'] ? '' : 'is-sold' }}">
                    <div class="media">
                        @if ($room->imageUrl())
                            <img src="{{ $room->imageUrl() }}" alt="{{ $room->t('name') }}" loading="lazy">
                        @endif
                    </div>
                    <div class="body">
                        <div style="display:flex;justify-content:space-between;gap:1rem;align-items:flex-start;flex-wrap:wrap">
                            <div>
                                <h3>{{ $room->t('name') }}</h3>
                                <div class="meta" style="display:flex;gap:1rem;font-size:0.84rem;color:var(--ink-mute);margin-top:0.4rem;flex-wrap:wrap">
                                    <span><x-icon name="users" size="14" /> {{ $room->adults }} {{ $room->adults == 1 ? __('ui.booking.adult') : __('ui.rooms.adults') }} · {{ $room->children }} {{ $room->children == 1 ? __('ui.booking.child') : __('ui.rooms.children') }}</span>
                                    <span><x-icon name="bed" size="14" /> {{ $room->beds }} {{ __('ui.rooms.beds') }}</span>
                                    @if ($room->size_m2)
                                        <span><x-icon name="ruler" size="14" /> {{ $room->size_m2 }} {{ __('ui.rooms.unit_m2') }}</span>
                                    @endif
                                    <span><x-icon name="bed" size="14" /> {{ $room->t('bed') }}</span>
                                </div>
                            </div>
                            @if ($row['available'])
                                <span class="pill pill-ok">{{ __('ui.booking.available') }} · {{ $row['units_left'] }} {{ __('ui.booking.left') }}</span>
                            @else
                                <span class="pill pill-bad">{{ __('ui.booking.sold_out') }}</span>
                            @endif
                        </div>

                        <p style="font-size:0.92rem;color:var(--ink-mute)">{{ \Illuminate\Support\Str::limit($room->t('description'), 160) }}</p>

                        <div class="foot">
                            <div class="price-total">
                                <strong>{{ number_format($row['quote']['total']) }} {{ __('ui.common.sar') }}</strong>
                                <small>{{ __('ui.booking.total') }} · {{ $row['quote']['count'] }} {{ __('ui.booking.nights') }} · {{ number_format($row['quote']['average']) }} {{ __('ui.common.sar') }} {{ __('ui.booking.per_night') }}</small>
                            </div>
                            @if ($row['available'])
                                <a href="{{ route('hotel.room', ['hotel' => $hotel, 'room' => $room, 'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(), 'adults' => $adults, 'children' => $children]) }}" class="btn btn-gold">
                                    {{ __('ui.booking.select') }}
                                </a>
                            @else
                                <span class="btn btn-outline" style="opacity:.5;pointer-events:none">{{ __('ui.booking.sold_out') }}</span>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p>{{ __('ui.booking.no_rooms') }}</p>
            @endforelse
        </div>
    </section>
@endsection
