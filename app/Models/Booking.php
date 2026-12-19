<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $guarded = [];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'nights' => 'integer',
        'total' => 'float',
        'adults' => 'integer',
        'children' => 'integer',
    ];

    public const ACTIVE_STATUSES = ['pending', 'confirmed'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('check_out', '>=', now()->toDateString());
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    public function statusLabel(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return match ($this->status) {
            'pending' => $locale === 'ar' ? 'بانتظار التأكيد' : 'Pending',
            'confirmed' => $locale === 'ar' ? 'مؤكد' : 'Confirmed',
            'cancelled' => $locale === 'ar' ? 'ملغي' : 'Cancelled',
            'completed' => $locale === 'ar' ? 'منتهي' : 'Completed',
            default => $this->status,
        };
    }

    public function whatsappMessage(Hotel $hotel): string
    {
        $locale = $this->locale ?: 'ar';

        if ($locale === 'ar') {
            return "السلام عليكم، حجز جديد في {$hotel->name_ar}\n"
                ."رقم الحجز: {$this->reference}\n"
                .'الغرفة: '.$this->room->t('name', 'ar')."\n"
                .'الوصول: '.$this->check_in->format('d/m/Y')."\n"
                .'المغادرة: '.$this->check_out->format('d/m/Y')."\n"
                ."عدد الليالي: {$this->nights}\n"
                ."الضيوف: {$this->adults} بالغ".($this->children ? " و{$this->children} طفل" : '')."\n"
                .'الإجمالي: '.\App\Support\Money::format($this->total, $this->currency)."\n"
                ."الاسم: {$this->guest_name}\n"
                ."الجوال: {$this->guest_phone}";
        }

        return "Hello, new booking at {$hotel->name_en}\n"
            ."Reference: {$this->reference}\n"
            .'Room: '.$this->room->t('name', 'en')."\n"
            .'Check-in: '.$this->check_in->format('d M Y')."\n"
            .'Check-out: '.$this->check_out->format('d M Y')."\n"
            ."Nights: {$this->nights}\n"
            ."Guests: {$this->adults} adults".($this->children ? " + {$this->children} children" : '')."\n"
            .'Total: '.\App\Support\Money::format($this->total, $this->currency)."\n"
            ."Name: {$this->guest_name}\n"
            ."Phone: {$this->guest_phone}";
    }
}
