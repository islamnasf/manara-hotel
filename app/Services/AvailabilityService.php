<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    /**
     * Number of active bookings per night for one room, keyed by Y-m-d.
     *
     * @return array<string, int>
     */
    public function occupiedNights(Room $room, CarbonInterface $from, CarbonInterface $to, ?int $ignoreBookingId = null): array
    {
        $query = Booking::query()
            ->active()
            ->where('room_id', $room->id)
            ->where('check_in', '<', $to->toDateString())
            ->where('check_out', '>', $from->toDateString());

        if ($ignoreBookingId) {
            $query->whereKeyNot($ignoreBookingId);
        }

        $counts = [];

        foreach ($query->get(['check_in', 'check_out']) as $booking) {
            $cursor = $booking->check_in->copy();

            while ($cursor->lt($booking->check_out)) {
                $key = $cursor->toDateString();
                $counts[$key] = ($counts[$key] ?? 0) + 1;
                $cursor->addDay();
            }
        }

        return $counts;
    }

    public function isAvailable(Room $room, CarbonInterface $checkIn, CarbonInterface $checkOut, ?int $ignoreBookingId = null): bool
    {
        if (! $room->is_active || $room->total_units < 1) {
            return false;
        }

        $counts = $this->occupiedNights($room, $checkIn, $checkOut, $ignoreBookingId);
        $cursor = Carbon::parse($checkIn->toDateString());

        while ($cursor->lt($checkOut)) {
            if (($counts[$cursor->toDateString()] ?? 0) >= $room->total_units) {
                return false;
            }

            $cursor->addDay();
        }

        return true;
    }

    /**
     * @return Collection<int, array{room: Room, available: bool, units_left: int}>
     */
    public function roomsWithAvailability(Hotel $hotel, CarbonInterface $checkIn, CarbonInterface $checkOut): Collection
    {
        return Room::query()
            ->where('hotel_id', $hotel->id)
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Room $room) use ($checkIn, $checkOut) {
                $counts = $this->occupiedNights($room, $checkIn, $checkOut);
                $unitsLeft = $room->total_units;
                $cursor = Carbon::parse($checkIn->toDateString());

                while ($cursor->lt($checkOut)) {
                    $unitsLeft = min($unitsLeft, $room->total_units - ($counts[$cursor->toDateString()] ?? 0));
                    $cursor->addDay();
                }

                return [
                    'room' => $room,
                    'available' => $unitsLeft > 0,
                    'units_left' => max(0, $unitsLeft),
                ];
            });
    }
}
