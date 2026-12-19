<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class HotelImage extends Model
{
    protected $guarded = [];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function url(): ?string
    {
        return Media::url($this->path);
    }

    public function caption(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $this->getAttribute('caption_'.$locale) ?: $this->getAttribute('caption_'.($locale === 'ar' ? 'en' : 'ar'));
    }
}
