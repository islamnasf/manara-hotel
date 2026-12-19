<div>
    <div class="dash-top">
        <div>
            <h1>{{ __('dashboard.overview') }}</h1>
            <p style="font-size:0.84rem;color:#8d867a;margin:0.2rem 0 0">{{ $hotel->t('name') }} · {{ $hotel->t('city') }}</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <button type="button" class="dash-btn" data-copy="{{ route('hotel.home', \App\Models\Hotel::current()) }}" data-copied-label="{{ __('dashboard.copied') }}">
                <x-icon name="copy" size="15" /> {{ __('dashboard.copy_link') }}
            </button>
            <a href="{{ route('hotel.home', \App\Models\Hotel::current()) }}" target="_blank" class="dash-btn dash-btn-gold">
                <x-icon name="globe" size="15" /> {{ __('dashboard.view_site') }}
            </a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat">
            <small>{{ __('dashboard.arrivals_today') }}</small>
            <strong>{{ $arrivals }}</strong>
        </div>
        <div class="stat">
            <small>{{ __('dashboard.in_house') }}</small>
            <strong>{{ $inHouse }}</strong>
        </div>
        <div class="stat">
            <small>{{ __('dashboard.departures_today') }}</small>
            <strong>{{ $departures }}</strong>
        </div>
        <div class="stat">
            <small>{{ __('dashboard.pending') }}</small>
            <strong>{{ $pending }}</strong>
        </div>
        <div class="stat">
            <small>{{ __('dashboard.month_revenue') }}</small>
            <strong>{{ number_format($monthRevenue) }}</strong>
            <span>{{ __('ui.common.sar') }}</span>
        </div>
    </div>

    <div class="dash-grid-2">
        <div class="dash-card">
            <h2>{{ __('dashboard.next_arrivals') }}</h2>
            @if ($nextArrivals->isEmpty())
                <p style="font-size:0.86rem;color:#8d867a">{{ __('dashboard.no_bookings') }}</p>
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
                        @foreach ($nextArrivals as $booking)
                            <tr>
                                <td>{{ $booking->guest_name }}</td>
                                <td>{{ $booking->room->t('name') }}</td>
                                <td dir="ltr" style="white-space:nowrap">{{ $booking->check_in->format('d M') }} → {{ $booking->check_out->format('d M') }}</td>
                                <td><span class="status status-{{ $booking->status }}">{{ $booking->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="dash-card">
            <h2>{{ __('dashboard.occupancy') }} · {{ __('dashboard.next_7_days') }}</h2>
            <div style="display:flex;flex-direction:column;gap:0.7rem">
                @foreach ($occupancy as $day)
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:0.78rem;color:#a9a294;margin-bottom:0.25rem">
                            <span>{{ $day['date']->translatedFormat('D d M') }}</span>
                            <span dir="ltr">{{ $day['booked'] }} / {{ $day['total'] }} · {{ $day['percent'] }}%</span>
                        </div>
                        <div style="height:7px;border-radius:999px;background:rgba(255,255,255,.06);overflow:hidden">
                            <div style="height:100%;width:{{ $day['percent'] }}%;background:linear-gradient(90deg,#e3caa0,#c9a86a)"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($hotel->is_demo)
        <p style="margin-top:1.4rem;font-size:0.76rem;color:#7c766b">{{ __('dashboard.demo_note') }}</p>
    @endif
</div>
