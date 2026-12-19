<div>
    <div class="dash-top">
        <div>
            <h1>{{ __('dashboard.calendar_title') }}</h1>
            <p style="font-size:0.82rem;color:#8d867a;margin:0.2rem 0 0">{{ __('dashboard.calendar_help') }}</p>
        </div>
        <div style="display:flex;gap:0.4rem;align-items:center">
            <button type="button" class="dash-btn dash-btn-sm" wire:click="prevMonth">‹</button>
            <strong style="min-width:130px;text-align:center">{{ $start->translatedFormat('F Y') }}</strong>
            <button type="button" class="dash-btn dash-btn-sm" wire:click="nextMonth">›</button>
        </div>
    </div>

    <div class="dash-card" style="padding:0.8rem;overflow-x:auto">
        <table class="cal-table">
            <thead>
                <tr>
                    <th style="text-align:start;min-width:150px">{{ __('dashboard.room') }}</th>
                    @foreach ($days as $day)
                        <th style="{{ $day->isToday() ? 'color:#c9a86a' : '' }}">{{ $day->format('d') }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rooms as $room)
                    <tr>
                        <td style="font-size:0.8rem;padding-inline-end:0.5rem;white-space:nowrap">
                            {{ $room->t('name') }}
                            <div style="font-size:0.68rem;color:#7c766b">{{ $room->total_units }} {{ __('dashboard.units') }}</div>
                        </td>
                        @foreach ($days as $day)
                            @php
                                $key = $day->toDateString();
                                $taken = $counts[$room->id][$key] ?? 0;
                                $class = $taken >= $room->total_units ? 'is-full' : ($taken > 0 ? 'is-part' : 'is-free');
                                if ($day->lt(today())) $class .= ' is-past';
                                if ($this->selectedDate === $key) $class .= ' is-selected';
                            @endphp
                            <td class="cal-cell {{ $class }}" wire:click="selectDay('{{ $key }}')" title="{{ $room->t('name') }} · {{ $day->format('d M') }}">
                                {{ $day->format('d') }}
                                @if ($taken > 0)
                                    <span class="n">{{ $taken }}/{{ $room->total_units }}</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="dash-card" style="margin-top:1rem">
        @if ($selectedDate)
            <h2>{{ __('dashboard.day_bookings') }} · <span dir="ltr">{{ \Illuminate\Support\Carbon::parse($selectedDate)->translatedFormat('l d M Y') }}</span></h2>
            @if ($selectedBookings->isEmpty())
                <p style="font-size:0.86rem;color:#8d867a">{{ __('dashboard.no_day_bookings') }}</p>
            @else
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.guest') }}</th>
                            <th>{{ __('dashboard.room') }}</th>
                            <th>{{ __('dashboard.stay') }}</th>
                            <th>{{ __('dashboard.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($selectedBookings as $booking)
                            <tr>
                                <td>{{ $booking->guest_name }} <span style="font-size:0.72rem;color:#8d867a" dir="ltr">{{ $booking->reference }}</span></td>
                                <td>{{ $booking->room->t('name') }}</td>
                                <td dir="ltr">{{ $booking->check_in->format('d M') }} → {{ $booking->check_out->format('d M') }}</td>
                                <td><span class="status status-{{ $booking->status }}">{{ $booking->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @else
            <p style="font-size:0.84rem;color:#8d867a">{{ __('dashboard.legend') }}: <span style="color:#9aa39a">■ {{ __('dashboard.free') }}</span> · <span style="color:#f0e0bd">■</span> {{ __('dashboard.bookings') }} · <span style="color:#f0c9c9">■ {{ __('dashboard.full') }}</span></p>
        @endif
    </div>
</div>
