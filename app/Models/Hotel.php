<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $guarded = [];

    protected $casts = [
        'amenities' => 'array',
        'is_demo' => 'boolean',
        'map_lat' => 'float',
        'map_lng' => 'float',
        'stars' => 'integer',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class)->orderBy('sort_order')->orderBy('id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * The hotel the dashboard is currently working on (chosen with the hotel switcher).
     */
    public static function current(): self
    {
        $id = session('dashboard_hotel_id');
        $hotel = $id ? static::query()->find($id) : null;

        return $hotel
            ?? static::query()->orderBy('sort_order')->orderBy('id')->first()
            ?? static::create([
                'name_ar' => 'فندق المنارة الذهبية',
                'name_en' => 'Al Manara Golden Hotel',
                'city_ar' => 'مكة المكرمة',
                'city_en' => 'Makkah',
                'slug' => 'al-manara-makkah',
                'is_demo' => true,
            ]);
    }

    public static function single(): self
    {
        return static::current();
    }

    public function currencySymbol(): string
    {
        return \App\Support\Money::symbol($this->currency ?? 'EGP');
    }

    public function url(): string
    {
        return route('hotel.home', $this);
    }

    public function _unusedSingle(): self
    {
        $hotel = static::query()->orderBy('id')->first();

        if ($hotel) {
            return $hotel;
        }

        return static::create([
            'name_ar' => 'فندق المنارة الذهبية',
            'name_en' => 'Al Manara Golden Hotel',
            'city_ar' => 'مكة المكرمة',
            'city_en' => 'Makkah',
            'is_demo' => true,
        ]);
    }

    public function t(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute($field.'_'.$locale);

        if (filled($value)) {
            return $value;
        }

        $fallback = $locale === 'ar' ? 'en' : 'ar';

        return $this->getAttribute($field.'_'.$fallback);
    }

    public function heroUrl(): ?string
    {
        return Media::url($this->hero_image);
    }

    public function gallery()
    {
        return HotelImage::query()
            ->where('hotel_id', $this->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function priceFrom(): ?float
    {
        $min = Room::query()->where('hotel_id', $this->id)->where('is_active', true)->min('base_price');

        return $min === null ? null : (float) $min;
    }

    public function mapEmbedUrl(): ?string
    {
        if (! $this->map_lat || ! $this->map_lng) {
            return null;
        }

        $lat = (float) $this->map_lat;
        $lng = (float) $this->map_lng;
        $d = 0.006;

        return 'https://www.openstreetmap.org/export/embed.html?bbox='
            .($lng - $d).','.($lat - $d).','.($lng + $d).','.($lat + $d)
            .'&layer=mapnik&marker='.$lat.','.$lng;
    }

    public function mapsLink(): ?string
    {
        if (! $this->map_lat || ! $this->map_lng) {
            return null;
        }

        return 'https://maps.google.com/?q='.$this->map_lat.','.$this->map_lng;
    }

    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        return $digits ?: null;
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $number = $this->whatsappNumber();

        if (! $number) {
            return null;
        }

        $url = 'https://wa.me/'.$number;

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }
}
