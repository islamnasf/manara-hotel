<div>
    <div class="dash-top">
        <div>
            <h1>{{ __('dashboard.rates') }}</h1>
            <p style="font-size:0.82rem;color:#8d867a;margin:0.2rem 0 0">
                {{ $room ? __('dashboard.rates_for', ['room' => $room->t('name')]) : '' }}
            </p>
        </div>
        <button type="button" class="dash-btn dash-btn-gold" wire:click="create">
            <x-icon name="plus" size="15" /> {{ __('dashboard.add_period') }}
        </button>
    </div>

    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;margin-bottom:1rem">
        @foreach ($rooms as $r)
            <button type="button" class="dash-btn {{ $room && $room->id === $r->id ? 'dash-btn-gold' : '' }}" wire:click="selectRoom({{ $r->id }})">
                {{ $r->t('name') }}
            </button>
        @endforeach
    </div>

    @if ($showForm)
        <div class="dash-card" style="margin-bottom:1rem">
            @if ($overlap)
                <div class="alert alert-error" style="margin-bottom:0.9rem">{{ __('dashboard.overlap_warning') }}</div>
            @endif
            <form wire:submit="save" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:0.9rem">
                <div>
                    <label class="dash-label">{{ __('dashboard.period_label_ar') }}</label>
                    <input class="dash-input" type="text" wire:model="form.label_ar" dir="rtl" placeholder="موسم الذروة">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.period_label_en') }}</label>
                    <input class="dash-input" type="text" wire:model="form.label_en" dir="ltr" placeholder="Peak season">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.starts_on') }}</label>
                    <input class="dash-input" type="date" wire:model.live="form.starts_on">
                    @error('form.starts_on') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.ends_on') }}</label>
                    <input class="dash-input" type="date" wire:model.live="form.ends_on">
                    @error('form.ends_on') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.price') }}</label>
                    <input class="dash-input" type="number" step="0.01" wire:model="form.price">
                    @error('form.price') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.min_nights') }}</label>
                    <input class="dash-input" type="number" wire:model="form.min_nights" min="1" max="30">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.priority') }}</label>
                    <input class="dash-input" type="number" wire:model="form.priority" min="0" max="100">
                </div>
                <div style="display:flex;align-items:flex-end;gap:0.5rem">
                    <button type="button" class="dash-btn" wire:click="cancel">{{ __('ui.common.cancel') }}</button>
                    <button type="submit" class="dash-btn dash-btn-gold">{{ __('ui.common.save') }}</button>
                </div>
            </form>
        </div>
    @endif

    <div class="dash-card">
        @if ($periods->isEmpty())
            <p style="font-size:0.86rem;color:#8d867a">{{ __('dashboard.no_periods') }}</p>
        @else
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>{{ __('dashboard.period_label_ar') }}</th>
                        <th>{{ __('dashboard.starts_on') }}</th>
                        <th>{{ __('dashboard.ends_on') }}</th>
                        <th>{{ __('dashboard.price') }}</th>
                        <th>{{ __('dashboard.min_nights') }}</th>
                        <th>{{ __('dashboard.priority') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $period)
                        <tr wire:key="period-{{ $period->id }}">
                            <td>{{ $period->label() ?: '—' }}</td>
                            <td dir="ltr">{{ $period->starts_on->format('d M Y') }}</td>
                            <td dir="ltr">{{ $period->ends_on->format('d M Y') }}</td>
                            <td>{{ number_format($period->price) }} {{ __('ui.common.sar') }}</td>
                            <td>{{ $period->min_nights }}</td>
                            <td>{{ $period->priority }}</td>
                            <td>
                                <div style="display:flex;gap:0.3rem;justify-content:flex-end">
                                    <button type="button" class="dash-btn dash-btn-sm" wire:click="edit({{ $period->id }})">{{ __('ui.common.edit') }}</button>
                                    <button type="button" class="dash-btn dash-btn-sm dash-btn-danger" wire:click="delete({{ $period->id }})" wire:confirm="{{ __('dashboard.confirm_delete') }}">
                                        <x-icon name="trash" size="13" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
