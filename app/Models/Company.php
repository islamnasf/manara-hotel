<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $guarded = [];

    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class)->orderBy('sort_order')->orderBy('id');
    }

    public static function current(): self
    {
        return static::query()->orderBy('id')->first() ?? static::create([
            'name_ar' => 'مجموعة المنارة الذهبية',
            'name_en' => 'Al Manara Golden Group',
        ]);
    }

    public function t(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute($field.'_'.$locale);

        if (filled($value)) {
            return $value;
        }

        return $this->getAttribute($field.'_'.($locale === 'ar' ? 'en' : 'ar'));
    }

    public function logoUrl(): ?string
    {
        return Media::url($this->logo);
    }

    public function heroUrl(): ?string
    {
        return Media::url($this->hero_image);
    }
}
