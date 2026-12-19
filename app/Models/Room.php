<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $guarded = [];

    protected $casts = [
        'amenities' => 'array',
        'gallery' => 'array',
        'is_active' => 'boolean',
        'base_price' => 'float',
        'size_m2' => 'integer',
        'adults' => 'integer',
        'children' => 'integer',
        'total_units' => 'integer',
        'sort_order' => 'integer',
    ];

    public function ratePeriods(): HasMany
    {
        return $this->hasMany(RatePeriod::class)->orderBy('starts_on');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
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

    public function imageUrl(): ?string
    {
        return Media::url($this->image);
    }

    public function galleryUrls(): array
    {
        return collect($this->gallery ?? [])
            ->map(fn ($path) => Media::url($path))
            ->filter()
            ->values()
            ->all();
    }
}
