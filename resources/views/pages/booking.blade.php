@extends('layouts.public')

@section('title', __('ui.booking.reference').' '.$booking->reference)

@section('content')
    <section class="page-head" style="padding-bottom:20px">
        <div class="wrap">
            <span class="eyebrow">{{ __('ui.booking.summary') }}</span>
        </div>
    </section>

    <section class="section" style="padding-top:24px">
        <div class="wrap">
            <div class="confirm-card reveal">
                <div class="confirm-head">
                    <div class="tick"><x-icon name="check" size="26" /></div>
                    <h1 style="font-size:1.7rem;margin-bottom:0.5rem">{{ __('ui.booking.thanks') }}</h1>
                    <p style="color:var(--ink-mute)">{{ __('ui.booking.thanks_body') }}</p>
                    <div class="ref" style="margin-top:1rem">{{ $booking->reference }}</div>
                </div>

                <table class="detail-table">
                    <tr>
                        <td>{{ __('ui.booking.status') }}</td>
                        <td><span class="pill {{ $booking->status === 'confirmed' ? 'pill-ok' : '' }}">{{ $booking->statusLabel() }}</span></td>
                    </tr>
                    <tr>
                        <td>{{ __('dashboard.room') }}</td>
                        <td>{{ $booking->room->t('name') }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('ui.booking.check_in_label') }}</td>
                        <td>{{ $booking->check_in->translatedFormat('l d M Y') }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('ui.booking.check_out_label') }}</td>
                        <td>{{ $booking->check_out->translatedFormat('l d M Y') }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('ui.booking.nights') }}</td>
                        <td>{{ $booking->nights }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('ui.booking.guests') }}</td>
                        <td>{{ $booking->adults }} {{ __('ui.booking.adult') }}@if ($booking->children) · {{ $booking->children }} {{ __('ui.booking.child') }}@endif</td>
                    </tr>
                    <tr>
                        <td>{{ __('ui.booking.name') }}</td>
                        <td>{{ $booking->guest_name }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('ui.booking.total') }}</td>
                        <td><strong style="font-size:1.1rem">{{ number_format($booking->total) }} {{ __('ui.common.sar') }}</strong></td>
                    </tr>
                </table>

                <p style="font-size:0.85rem;color:var(--ink-mute);margin:1.2rem 0">{{ __('ui.booking.pending_note') }}</p>

                @if ($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-gold btn-block">
                        <x-icon name="whatsapp" /> {{ __('ui.booking.whatsapp') }}
                    </a>
                    <p style="font-size:0.78rem;color:var(--ink-mute);margin-top:0.6rem;text-align:center">{{ __('ui.booking.whatsapp_help') }}</p>
                @endif

                <details style="margin-top:1.2rem;border:1px solid var(--line);border-radius:12px;padding:0.8rem 1rem;background:var(--bg)">
                    <summary style="cursor:pointer;font-size:0.84rem;color:var(--ink-soft)">{{ __('ui.booking.whatsapp_help') }}</summary>
                    <pre dir="auto" style="white-space:pre-wrap;font-family:inherit;font-size:0.82rem;color:var(--ink-mute);margin:0.7rem 0 0;line-height:1.7">{{ $booking->whatsappMessage($hotel) }}</pre>
                </details>

                <div style="display:flex;gap:0.6rem;justify-content:center;margin-top:1.6rem;flex-wrap:wrap">
                    <a href="{{ route('hotel.home', $hotel) }}" class="btn btn-outline" style="padding:0.7rem 1.2rem;font-size:0.86rem">{{ __('ui.booking.back_home') }}</a>
                    <a href="{{ route('hotel.rooms', $hotel) }}" class="btn btn-outline" style="padding:0.7rem 1.2rem;font-size:0.86rem">{{ __('ui.booking.view_rooms') }}</a>
                </div>

                <p style="font-size:0.76rem;color:var(--ink-mute);margin-top:1.4rem;text-align:center">{{ __('ui.booking.policy_note') }}</p>
            </div>
        </div>
    </section>
@endsection
