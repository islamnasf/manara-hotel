<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RatePeriod extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
        'price' => 'float',
        'min_nights' => 'integer',
        'priority' => 'integer',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function label(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $this->getAttribute('label_'.$locale) ?: $this->getAttribute('label_'.($locale === 'ar' ? 'en' : 'ar'));
    }
}
