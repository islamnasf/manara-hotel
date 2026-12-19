<div>
    <div class="dash-top">
        <h1>{{ __('dashboard.bookings') }}</h1>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center">
            <input type="search" class="dash-input" style="width:230px" placeholder="{{ __('dashboard.search') }}" wire:model.live.debounce.400ms="search">
        </div>
    </div>

    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;margin-bottom:1rem">
        @foreach (['all' => __('dashboard.all'), 'pending' => __('dashboard.pending'), 'confirmed' => __('dashboard.confirm'), 'completed' => __('dashboard.complete'), 'cancelled' => __('dashboard.cancel_booking')] as $key => $label)
            <button type="button" class="dash-btn {{ $status === $key ? 'dash-btn-gold' : '' }}" wire:click="setStatus('{{ $key }}')">
                {{ $label }} <span style="opacity:.65">({{ $counts[$key] }})</span>
            </button>
        @endforeach
    </div>

    <div class="dash-card" style="padding:0.4rem 0.6rem">
        <div style="overflow-x:auto">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>{{ __('dashboard.guest') }}</th>
                        <th>{{ __('dashboard.room') }}</th>
                        <th>{{ __('dashboard.stay') }}</th>
                        <th>{{ __('dashboard.total') }}</th>
                        <th>{{ __('dashboard.status') }}</th>
                        <th style="text-align:end">{{ __('dashboard.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr wire:key="booking-{{ $booking->id }}">
                            <td>
                                <div style="display:flex;flex-direction:column">
                                    <strong style="font-weight:500">{{ $booking->guest_name }}</strong>
                                    <span style="font-size:0.74rem;color:#8d867a" dir="ltr">{{ $booking->reference }} · {{ $booking->guest_phone }}</span>
                                </div>
                            </td>
                            <td>{{ $booking->room->t('name') }}</td>
                            <td dir="ltr" style="white-space:nowrap;font-size:0.82rem">
                                {{ $booking->check_in->format('d M') }} → {{ $booking->check_out->format('d M') }}
                                <div style="font-size:0.72rem;color:#8d867a">{{ $booking->nights }} {{ __('ui.booking.nights') }} · {{ $booking->adults + $booking->children }} {{ __('ui.booking.guests') }}</div>
                            </td>
                            <td style="white-space:nowrap">{{ number_format($booking->total) }} <span style="font-size:0.72rem;color:#8d867a">{{ __('ui.common.sar') }}</span></td>
                            <td><span class="status status-{{ $booking->status }}">{{ $booking->statusLabel() }}</span></td>
                            <td>
                                <div style="display:flex;gap:0.3rem;justify-content:flex-end;flex-wrap:wrap">
                                    @if ($booking->status === 'pending')
                                        <button type="button" class="dash-btn dash-btn-sm dash-btn-gold" wire:click="confirm({{ $booking->id }})">{{ __('dashboard.confirm') }}</button>
                                    @endif
                                    @if ($booking->status === 'confirmed')
                                        <button type="button" class="dash-btn dash-btn-sm" wire:click="complete({{ $booking->id }})">{{ __('dashboard.complete') }}</button>
                                    @endif
                                    @if (in_array($booking->status, ['pending', 'confirmed'], true))
                                        <button type="button" class="dash-btn dash-btn-sm dash-btn-danger" wire:click="cancel({{ $booking->id }})">{{ __('dashboard.cancel_booking') }}</button>
                                    @endif
                                    <button type="button" class="dash-btn dash-btn-sm dash-btn-danger" wire:click="delete({{ $booking->id }})" wire:confirm="{{ __('dashboard.confirm_delete') }}">
                                        <x-icon name="trash" size="13" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2rem;color:#8d867a">{{ __('dashboard.no_results') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:1rem">{{ $bookings->links() }}</div>
</div>
