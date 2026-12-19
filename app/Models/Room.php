<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'beds' => 'integer',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function scopeForHotel(Builder $query, int $hotelId): Builder
    {
        return $query->where('hotel_id', $hotelId);
    }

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

    public function bedsLabel(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $n = max(1, (int) $this->beds);

        if ($locale === 'ar') {
            return match (true) {
                $n === 1 => 'سرير واحد',
                $n === 2 => 'سريران',
                $n <= 10 => $n.' أسرّة',
                default => $n.' سرير',
            };
        }

        return $n === 1 ? '1 bed' : $n.' beds';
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
