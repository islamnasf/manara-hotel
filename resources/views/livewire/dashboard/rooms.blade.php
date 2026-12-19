<div>
    <div class="dash-top">
        <h1>{{ __('dashboard.rooms') }}</h1>
        <button type="button" class="dash-btn dash-btn-gold" wire:click="create">
            <x-icon name="plus" size="15" /> {{ __('dashboard.add_room') }}
        </button>
    </div>

    @if ($showForm)
        <div class="dash-card" style="margin-bottom:1rem">
            <h2>{{ $editingId ? __('dashboard.edit_room') : __('dashboard.new_room') }}</h2>

            <form wire:submit="save" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:0.9rem">
                <div>
                    <label class="dash-label">{{ __('dashboard.room_name_ar') }}</label>
                    <input class="dash-input" type="text" wire:model="form.name_ar" dir="rtl">
                    @error('form.name_ar') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.room_name_en') }}</label>
                    <input class="dash-input" type="text" wire:model="form.name_en" dir="ltr">
                    @error('form.name_en') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.bed_ar') }}</label>
                    <input class="dash-input" type="text" wire:model="form.bed_ar" dir="rtl">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.bed_en') }}</label>
                    <input class="dash-input" type="text" wire:model="form.bed_en" dir="ltr">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.view_ar') }}</label>
                    <input class="dash-input" type="text" wire:model="form.view_ar" dir="rtl">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.view_en') }}</label>
                    <input class="dash-input" type="text" wire:model="form.view_en" dir="ltr">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.size') }}</label>
                    <input class="dash-input" type="number" wire:model="form.size_m2" min="8" max="400">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.adults') }}</label>
                    <input class="dash-input" type="number" wire:model="form.adults" min="1" max="12">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.children') }}</label>
                    <input class="dash-input" type="number" wire:model="form.children" min="0" max="8">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.beds') }}</label>
                    <input class="dash-input" type="number" wire:model="form.beds" min="1" max="6">
                    @error('form.beds') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.units') }}</label>
                    <input class="dash-input" type="number" wire:model="form.total_units" min="1" max="500">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.base_price') }}</label>
                    <input class="dash-input" type="number" step="0.01" wire:model="form.base_price" min="0">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.photo') }}</label>
                    <input class="dash-input" type="file" wire:model="photo" accept="image/*">
                    @error('photo') <div class="dash-error">{{ $message }}</div> @enderror
                    <div wire:loading wire:target="photo" class="dash-help">{{ __('dashboard.uploading') }}</div>
                </div>
                <div style="grid-column:1/-1;display:grid;grid-template-columns:1fr 1fr;gap:0.9rem">
                    <div>
                        <label class="dash-label">{{ __('dashboard.description_ar') }}</label>
                        <textarea class="dash-textarea" rows="3" wire:model="form.description_ar" dir="rtl"></textarea>
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.description_en') }}</label>
                        <textarea class="dash-textarea" rows="3" wire:model="form.description_en" dir="ltr"></textarea>
                    </div>
                </div>

                <div style="grid-column:1/-1;display:flex;gap:0.6rem;align-items:center;flex-wrap:wrap">
                    <label style="display:flex;align-items:center;gap:0.45rem;font-size:0.84rem;color:#a9a294">
                        <input type="checkbox" wire:model="form.is_active"> {{ __('dashboard.active') }}
                    </label>
                    <div style="margin-inline-start:auto;display:flex;gap:0.5rem">
                        <button type="button" class="dash-btn" wire:click="cancel">{{ __('ui.common.cancel') }}</button>
                        <button type="submit" class="dash-btn dash-btn-gold" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save,photo">{{ __('ui.common.save') }}</span>
                            <span wire:loading wire:target="save,photo">…</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <div class="dash-grid-2">
        @foreach ($rooms as $room)
            <div class="dash-card" wire:key="room-{{ $room->id }}">
                <div style="display:flex;gap:0.9rem;align-items:flex-start">
                    @if ($room->imageUrl())
                        <img class="thumb" style="width:88px;height:66px" src="{{ $room->imageUrl() }}" alt="">
                    @endif
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;justify-content:space-between;gap:0.5rem;align-items:flex-start">
                            <strong style="font-weight:500">{{ $room->t('name') }}</strong>
                            <span class="status {{ $room->is_active ? 'status-confirmed' : 'status-cancelled' }}">
                                {{ $room->is_active ? __('dashboard.active') : __('dashboard.inactive') }}
                            </span>
                        </div>
                        <div style="font-size:0.8rem;color:#8d867a;margin-top:0.35rem">
                            {{ number_format($room->base_price) }} {{ __('ui.common.sar') }} · {{ $room->total_units }} {{ __('dashboard.units') }} · {{ $room->size_m2 }} {{ __('ui.rooms.unit_m2') }}
                        </div>
                        <div style="display:flex;gap:0.35rem;margin-top:0.7rem;flex-wrap:wrap">
                            <button type="button" class="dash-btn dash-btn-sm" wire:click="edit({{ $room->id }})">{{ __('ui.common.edit') }}</button>
                            <a href="{{ route('dashboard.rates', ['room' => $room->id]) }}" class="dash-btn dash-btn-sm" wire:navigate>{{ __('dashboard.rates') }}</a>
                            <button type="button" class="dash-btn dash-btn-sm" wire:click="toggle({{ $room->id }})">
                                {{ $room->is_active ? __('dashboard.inactive') : __('dashboard.active') }}
                            </button>
                            <button type="button" class="dash-btn dash-btn-sm dash-btn-danger" wire:click="delete({{ $room->id }})" wire:confirm="{{ __('dashboard.confirm_delete') }}">
                                <x-icon name="trash" size="13" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
