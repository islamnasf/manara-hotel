<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        private PricingService $pricing,
        private AvailabilityService $availability,
    ) {}

    /**
     * @param  array{check_in: string, check_out: string, adults: int, children: int, guest_name: string, guest_phone: string, guest_email?: ?string, notes?: ?string, locale?: string}  $data
     */
    public function create(Room $room, array $data): Booking
    {
        $checkIn = Carbon::parse($data['check_in'])->startOfDay();
        $checkOut = Carbon::parse($data['check_out'])->startOfDay();

        if ($checkOut->lte($checkIn)) {
            throw ValidationException::withMessages([
                'check_out' => __('ui.booking.invalid_range'),
            ]);
        }

        if ($checkIn->lt(today())) {
            throw ValidationException::withMessages([
                'check_in' => __('ui.booking.past_date'),
            ]);
        }

        $nights = (int) $checkIn->diffInDays($checkOut);

        if ($nights > 30) {
            throw ValidationException::withMessages([
                'check_out' => __('ui.booking.too_long'),
            ]);
        }

        return DB::transaction(function () use ($room, $data, $checkIn, $checkOut, $nights) {
            /** @var Room $locked */
            $locked = Room::query()->whereKey($room->id)->lockForUpdate()->firstOrFail();

            if (! $this->availability->isAvailable($locked, $checkIn, $checkOut)) {
                throw ValidationException::withMessages([
                    'check_in' => __('ui.booking.not_available'),
                ]);
            }

            $quote = $this->pricing->quote($locked, $checkIn, $checkOut);

            if ($nights < $quote['min_nights']) {
                throw ValidationException::withMessages([
                    'check_in' => __('ui.booking.min_nights', ['count' => $quote['min_nights']]),
                ]);
            }

            return Booking::create([
                'reference' => $this->reference(),
                'room_id' => $locked->id,
                'guest_name' => $data['guest_name'],
                'guest_phone' => $data['guest_phone'],
                'guest_email' => $data['guest_email'] ?? null,
                'adults' => (int) ($data['adults'] ?? 1),
                'children' => (int) ($data['children'] ?? 0),
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'nights' => $nights,
                'total' => round($quote['total'], 2),
                'currency' => $locked->hotel?->currency ?? 'EGP',
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
                'locale' => $data['locale'] ?? app()->getLocale(),
                'source' => 'website',
            ]);
        });
    }

    private function reference(): string
    {
        do {
            $reference = 'MN'.strtoupper(Str::random(6));
        } while (Booking::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
