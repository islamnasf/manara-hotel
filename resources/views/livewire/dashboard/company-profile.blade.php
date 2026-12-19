<div>
    <div class="dash-top">
        <h1>{{ __('dashboard.company') }}</h1>
        <button type="submit" form="company-form" class="dash-btn dash-btn-gold">
            {{ __('ui.common.save') }}
        </button>
    </div>

    <form id="company-form" wire:submit="save" class="dash-grid-2">
        <div class="dash-card">
            <h2>{{ __('dashboard.company') }}</h2>
            <div style="display:grid;gap:0.8rem">
                <div>
                    <label class="dash-label">{{ __('dashboard.company_name_ar') }}</label>
                    <input class="dash-input" type="text" wire:model="form.name_ar" dir="rtl">
                    @error('form.name_ar') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.company_name_en') }}</label>
                    <input class="dash-input" type="text" wire:model="form.name_en" dir="ltr">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.company_tagline_ar') }}</label>
                    <input class="dash-input" type="text" wire:model="form.tagline_ar" dir="rtl">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.company_tagline_en') }}</label>
                    <input class="dash-input" type="text" wire:model="form.tagline_en" dir="ltr">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.company_description_ar') }}</label>
                    <textarea class="dash-textarea" rows="4" wire:model="form.description_ar" dir="rtl"></textarea>
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.company_description_en') }}</label>
                    <textarea class="dash-textarea" rows="4" wire:model="form.description_en" dir="ltr"></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem">
                    <div>
                        <label class="dash-label">{{ __('dashboard.phone') }}</label>
                        <input class="dash-input" type="text" wire:model="form.phone" dir="ltr">
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.email') }}</label>
                        <input class="dash-input" type="email" wire:model="form.email" dir="ltr">
                    </div>
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.company_logo') }}</label>
                    @if ($company->logoUrl())
                        <img src="{{ $company->logoUrl() }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:12px;margin-bottom:0.4rem">
                    @endif
                    <input class="dash-input" type="file" wire:model="logo" accept="image/*">
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.hero') }}</label>
                    <input class="dash-input" type="file" wire:model="hero" accept="image/*">
                </div>
            </div>
        </div>

        <div class="dash-card">
            <h2>{{ __('dashboard.company_hotels') }}</h2>
            <div style="display:flex;flex-direction:column;gap:0.7rem">
                @foreach ($hotels as $h)
                    <div style="display:flex;gap:0.8rem;align-items:center;border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:0.7rem">
                        @if ($h->heroUrl())
                            <img src="{{ $h->heroUrl() }}" alt="" style="width:64px;height:52px;object-fit:cover;border-radius:8px">
                        @endif
                        <div style="flex:1;min-width:0">
                            <strong style="font-weight:500">{{ $h->t('name') }}</strong>
                            <div style="font-size:0.78rem;color:#8d867a">{{ $h->t('city') }} · {{ $h->rooms_count }} {{ __('ui.company.rooms') }}</div>
                        </div>
                        <a href="{{ route('hotel.home', $h) }}" target="_blank" class="dash-btn dash-btn-sm">{{ __('dashboard.view_site') }}</a>
                    </div>
                @endforeach
            </div>
            <p class="dash-help" style="margin-top:0.9rem">{{ __('dashboard.demo_note') }}</p>
        </div>
    </form>
</div>
