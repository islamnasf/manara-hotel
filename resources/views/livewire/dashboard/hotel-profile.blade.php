<div>
    <div class="dash-top">
        <h1>{{ __('dashboard.hotel') }}</h1>
        <div style="display:flex;gap:0.5rem">
            <a href="{{ route('hotel.home', \App\Models\Hotel::current()) }}" target="_blank" class="dash-btn">{{ __('dashboard.view_site') }}</a>
            <button type="submit" form="hotel-form" class="dash-btn dash-btn-gold" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save,hero,galleryUploads">{{ __('ui.common.save') }}</span>
                <span wire:loading wire:target="save,hero,galleryUploads">…</span>
            </button>
        </div>
    </div>

    <form id="hotel-form" wire:submit="save">
        <div class="dash-grid-2">
            <div class="dash-card">
                <h2>{{ __('dashboard.identity') }}</h2>
                <div style="display:grid;gap:0.8rem">
                    <div>
                        <label class="dash-label">{{ __('dashboard.hotel_name_ar') }}</label>
                        <input class="dash-input" type="text" wire:model.live.debounce.500ms="form.name_ar" dir="rtl">
                        @error('form.name_ar') <div class="dash-error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.hotel_name_en') }}</label>
                        <input class="dash-input" type="text" wire:model.live.debounce.500ms="form.name_en" dir="ltr">
                        @error('form.name_en') <div class="dash-error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.tagline_ar') }}</label>
                        <input class="dash-input" type="text" wire:model.live.debounce.500ms="form.tagline_ar" dir="rtl">
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.tagline_en') }}</label>
                        <input class="dash-input" type="text" wire:model.live.debounce.500ms="form.tagline_en" dir="ltr">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem">
                        <div>
                            <label class="dash-label">{{ __('dashboard.city_ar') }}</label>
                            <input class="dash-input" type="text" wire:model="form.city_ar" dir="rtl">
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.city_en') }}</label>
                            <input class="dash-input" type="text" wire:model="form.city_en" dir="ltr">
                        </div>
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.stars') }}</label>
                        <select class="dash-select" wire:model="form.stars">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} ★</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.intro_ar') }}</label>
                        <textarea class="dash-textarea" rows="3" wire:model="form.intro_ar" dir="rtl"></textarea>
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.intro_en') }}</label>
                        <textarea class="dash-textarea" rows="3" wire:model="form.intro_en" dir="ltr"></textarea>
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.description') }} (AR)</label>
                        <textarea class="dash-textarea" rows="5" wire:model="form.description_ar" dir="rtl"></textarea>
                    </div>
                    <div>
                        <label class="dash-label">{{ __('dashboard.description') }} (EN)</label>
                        <textarea class="dash-textarea" rows="5" wire:model="form.description_en" dir="ltr"></textarea>
                    </div>
                </div>
            </div>

            <div style="display:grid;gap:1rem;align-content:start">
                <div class="dash-card">
                    <h2>{{ __('dashboard.contact') }}</h2>
                    <div style="display:grid;gap:0.8rem">
                        <div>
                            <label class="dash-label">{{ __('dashboard.whatsapp') }}</label>
                            <input class="dash-input" type="text" wire:model="form.whatsapp" dir="ltr" placeholder="9665XXXXXXXX">
                            <div class="dash-help">wa.me/{{ preg_replace('/\D+/', '', $form['whatsapp'] ?? '') }}</div>
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.phone') }}</label>
                            <input class="dash-input" type="text" wire:model="form.phone" dir="ltr">
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.email') }}</label>
                            <input class="dash-input" type="email" wire:model="form.email" dir="ltr">
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.address_ar') }}</label>
                            <input class="dash-input" type="text" wire:model="form.address_ar" dir="rtl">
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.address_en') }}</label>
                            <input class="dash-input" type="text" wire:model="form.address_en" dir="ltr">
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem">
                            <div>
                                <label class="dash-label">{{ __('dashboard.distance_ar') }}</label>
                                <input class="dash-input" type="text" wire:model="form.distance_ar" dir="rtl">
                            </div>
                            <div>
                                <label class="dash-label">{{ __('dashboard.distance_en') }}</label>
                                <input class="dash-input" type="text" wire:model="form.distance_en" dir="ltr">
                            </div>
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.currency') }}</label>
                            <select class="dash-select" wire:model="form.currency">
                                @foreach (['EGP' => 'جنيه مصري (ج.م)', 'SAR' => 'ريال سعودي (ر.س)', 'AED' => 'درهم إماراتي (د.إ)', 'USD' => 'دولار ($)', 'EUR' => 'يورو (€)'] as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <p class="dash-help">{{ __('dashboard.currency_hint') }}</p>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem">
                            <div>
                                <label class="dash-label">{{ __('dashboard.checkin') }}</label>
                                <input class="dash-input" type="text" wire:model="form.check_in_time" dir="ltr" placeholder="15:00">
                            </div>
                            <div>
                                <label class="dash-label">{{ __('dashboard.checkout') }}</label>
                                <input class="dash-input" type="text" wire:model="form.check_out_time" dir="ltr" placeholder="12:00">
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem">
                            <div>
                                <label class="dash-label">{{ __('dashboard.lat') }}</label>
                                <input class="dash-input" type="text" wire:model="form.map_lat" dir="ltr">
                            </div>
                            <div>
                                <label class="dash-label">{{ __('dashboard.lng') }}</label>
                                <input class="dash-input" type="text" wire:model="form.map_lng" dir="ltr">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dash-card">
                    <h2>{{ __('dashboard.amenities') }}</h2>
                    <p class="dash-help" style="margin-bottom:0.7rem">{{ __('dashboard.amenities_help') }}</p>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.4rem">
                        @foreach ($amenityKeys as $key)
                            <label style="display:flex;align-items:center;gap:0.45rem;font-size:0.82rem;color:#a9a294">
                                <input type="checkbox" value="{{ $key }}" wire:model.live="amenities"> {{ __('ui.amenities.'.$key) }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="dash-card">
                    <h2>{{ __('dashboard.policies') }}</h2>
                    <div style="display:grid;gap:0.8rem">
                        <div>
                            <label class="dash-label">{{ __('dashboard.policies_ar') }}</label>
                            <textarea class="dash-textarea" rows="4" wire:model="form.policies_ar" dir="rtl"></textarea>
                        </div>
                        <div>
                            <label class="dash-label">{{ __('dashboard.policies_en') }}</label>
                            <textarea class="dash-textarea" rows="4" wire:model="form.policies_en" dir="ltr"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-card" style="margin-top:1rem">
            <h2>{{ __('dashboard.media') }}</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem">
                <div>
                    <label class="dash-label">{{ __('dashboard.hero') }}</label>
                    @if ($hotel->heroUrl())
                        <img src="{{ $hotel->heroUrl() }}" alt="" style="width:100%;height:130px;object-fit:cover;border-radius:10px;margin-bottom:0.5rem">
                    @endif
                    <input class="dash-input" type="file" wire:model="hero" accept="image/*">
                    <div wire:loading wire:target="hero" class="dash-help">{{ __('dashboard.uploading') }}</div>
                    @error('hero') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="dash-label">{{ __('dashboard.gallery') }}</label>
                    <input class="dash-input" type="file" wire:model="galleryUploads" accept="image/*" multiple>
                    <div wire:loading wire:target="galleryUploads" class="dash-help">{{ __('dashboard.uploading') }}</div>
                    @error('galleryUploads.*') <div class="dash-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:0.7rem;margin-top:1rem">
                @foreach ($gallery as $image)
                    <div wire:key="img-{{ $image->id }}" style="position:relative">
                        <img src="{{ $image->url() }}" alt="" style="width:100%;height:100px;object-fit:cover;border-radius:10px">
                        <button type="button" class="dash-btn dash-btn-sm dash-btn-danger" style="position:absolute;top:0.3rem;inset-inline-end:0.3rem;padding:0.15rem 0.4rem" wire:click="removeGallery({{ $image->id }})">
                            <x-icon name="trash" size="12" />
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>
