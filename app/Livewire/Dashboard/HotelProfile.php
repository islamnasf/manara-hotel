<?php

namespace App\Livewire\Dashboard;

use App\Models\Hotel;
use App\Models\HotelImage;
use App\Services\ImageService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class HotelProfile extends Component
{
    use WithFileUploads;

    public array $form = [];

    public array $amenities = [];

    public $hero = null;

    public array $galleryUploads = [];

    public const AMENITY_KEYS = [
        'wifi', 'breakfast', 'shuttle', 'parking', 'front_desk', 'laundry',
        'restaurant', 'room_service', 'prayer', 'elevator', 'family', 'gym',
        'concierge', 'accessible',
    ];

    public function mount(): void
    {
        $hotel = Hotel::single();

        $this->form = $hotel->only([
            'name_ar', 'name_en', 'tagline_ar', 'tagline_en', 'intro_ar', 'intro_en',
            'description_ar', 'description_en', 'city_ar', 'city_en', 'address_ar',
            'address_en', 'distance_ar', 'distance_en', 'stars', 'whatsapp', 'phone',
            'email', 'map_lat', 'map_lng', 'check_in_time', 'check_out_time',
            'policies_ar', 'policies_en', 'currency',
        ]);

        $this->amenities = $hotel->amenities ?? [];
    }

    protected function rules(): array
    {
        return [
            'form.name_ar' => ['required', 'string', 'max:120'],
            'form.name_en' => ['required', 'string', 'max:120'],
            'form.tagline_ar' => ['nullable', 'string', 'max:180'],
            'form.tagline_en' => ['nullable', 'string', 'max:180'],
            'form.intro_ar' => ['nullable', 'string', 'max:1200'],
            'form.intro_en' => ['nullable', 'string', 'max:1200'],
            'form.description_ar' => ['nullable', 'string', 'max:5000'],
            'form.description_en' => ['nullable', 'string', 'max:5000'],
            'form.city_ar' => ['required', 'string', 'max:80'],
            'form.city_en' => ['required', 'string', 'max:80'],
            'form.address_ar' => ['nullable', 'string', 'max:200'],
            'form.address_en' => ['nullable', 'string', 'max:200'],
            'form.distance_ar' => ['nullable', 'string', 'max:80'],
            'form.distance_en' => ['nullable', 'string', 'max:80'],
            'form.stars' => ['required', 'integer', 'min:1', 'max:5'],
            'form.whatsapp' => ['nullable', 'string', 'max:32'],
            'form.phone' => ['nullable', 'string', 'max:32'],
            'form.email' => ['nullable', 'email', 'max:120'],
            'form.map_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'form.map_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'form.currency' => ['required', 'string', 'in:EGP,SAR,AED,USD,EUR'],
            'form.check_in_time' => ['required', 'string', 'max:5'],
            'form.check_out_time' => ['required', 'string', 'max:5'],
            'form.policies_ar' => ['nullable', 'string', 'max:3000'],
            'form.policies_en' => ['nullable', 'string', 'max:3000'],
            'amenities' => ['array'],
            'amenities.*' => ['string', 'in:'.implode(',', self::AMENITY_KEYS)],
            'hero' => ['nullable', 'image', 'max:8192'],
            'galleryUploads.*' => ['image', 'max:8192'],
        ];
    }

    public function save(ImageService $images): void
    {
        $this->validate();

        $hotel = Hotel::single();
        $hotel->fill($this->form);
        $hotel->amenities = array_values($this->amenities);

        if ($this->hero) {
            if ($hotel->hero_image) {
                $images->delete($hotel->hero_image);
            }
            $hotel->hero_image = $images->store($this->hero, 'hotel', 2200, 1400);
        }

        $hotel->save();

        if (! empty($this->galleryUploads)) {
            $order = (int) HotelImage::query()->max('sort_order') + 1;

            foreach ($this->galleryUploads as $upload) {
                HotelImage::query()->create([
                    'path' => $images->store($upload, 'gallery', 2000, 1500),
                    'sort_order' => $order++,
                ]);
            }

            $this->galleryUploads = [];
        }

        $this->hero = null;
        session()->flash('status', __('ui.common.saved').' ✓');
    }

    public function removeGallery(int $id, ImageService $images): void
    {
        $image = HotelImage::query()->findOrFail($id);
        $images->delete($image->path);
        $image->delete();
    }

    public function render()
    {
        return view('livewire.dashboard.hotel-profile', [
            'hotel' => Hotel::single(),
            'gallery' => HotelImage::query()->orderBy('sort_order')->orderBy('id')->get(),
            'amenityKeys' => self::AMENITY_KEYS,
        ])->title(__('dashboard.hotel'));
    }
}
