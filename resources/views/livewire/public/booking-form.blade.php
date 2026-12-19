<div class="booking-panel">
    <h3>{{ __('ui.booking.title') }}</h3>

    <form wire:submit="submit">
        <div class="panel-fields">
            <div class="field">
                <label for="bf-in">{{ __('ui.booking.check_in') }}</label>
                <input id="bf-in" type="date" wire:model.live="checkIn" min="{{ today()->toDateString() }}">
                @error('checkIn') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="bf-out">{{ __('ui.booking.check_out') }}</label>
                <input id="bf-out" type="date" wire:model.live="checkOut" min="{{ today()->addDay()->toDateString() }}">
                @error('checkOut') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="bf-adults">{{ __('ui.booking.adults') }}</label>
                <select id="bf-adults" wire:model.live="adults">
                    @for ($i = 1; $i <= max(1, $room->adults); $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                @error('adults') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="bf-children">{{ __('ui.booking.children') }}</label>
                <select id="bf-children" wire:model.live="children">
                    @for ($i = 0; $i <= max(0, $room->children); $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                @error('children') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="quote-box">
            @if ($quote)
                <div class="quote-row">
                    <span>{{ number_format($quote['average']) }} {{ __('ui.common.sar') }} × {{ $quote['count'] }} {{ __('ui.booking.nights') }}</span>
                    <span>{{ number_format($quote['total']) }} {{ __('ui.common.sar') }}</span>
                </div>
                <div class="quote-row total">
                    <span>{{ __('ui.booking.total') }}</span>
                    <strong>{{ number_format($quote['total']) }} {{ __('ui.common.sar') }}</strong>
                </div>
                @if (! $available)
                    <div style="margin-top:0.6rem"><span class="pill pill-bad">{{ __('ui.booking.sold_out') }}</span></div>
                @endif
            @else
                <div class="quote-row"><span>{{ __('ui.booking.choose_dates') }}</span></div>
            @endif
        </div>

        <div class="panel-fields" style="margin-top:0.4rem">
            <div class="field full">
                <label for="bf-name">{{ __('ui.booking.name') }}</label>
                <input id="bf-name" type="text" wire:model="guestName" autocomplete="name">
                @error('guestName') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label for="bf-phone">{{ __('ui.booking.phone') }}</label>
                <input id="bf-phone" type="tel" wire:model="guestPhone" dir="ltr" placeholder="+966 5X XXX XXXX">
                @error('guestPhone') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label for="bf-email">{{ __('ui.booking.email') }}</label>
                <input id="bf-email" type="email" wire:model="guestEmail" dir="ltr">
                @error('guestEmail') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label for="bf-notes">{{ __('ui.booking.notes') }}</label>
                <textarea id="bf-notes" rows="2" wire:model="notes"></textarea>
                @error('notes') <div class="dash-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-gold btn-block" style="margin-top:1rem" wire:click="submit" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="submit">{{ __('ui.booking.confirm') }}</span>
            <span wire:loading wire:target="submit">{{ '…' }}</span>
        </button>

        <p style="font-size:0.74rem;color:var(--ink-mute);margin-top:0.7rem;text-align:center">{{ __('ui.booking.policy_note') }}</p>
    </form>
</div>
