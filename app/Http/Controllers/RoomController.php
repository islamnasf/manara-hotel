<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RoomController extends Controller
{
    public function __construct(
        private PricingService $pricing,
        private AvailabilityService $availability,
    ) {}

    public function index(Request $request, Hotel $hotel)
    {
        [$checkIn, $checkOut] = $this->dates($request);

        $rooms = $this->availability->roomsWithAvailability($hotel, $checkIn, $checkOut)
            ->map(function (array $row) use ($checkIn, $checkOut) {
                $row['quote'] = $this->pricing->quote($row['room'], $checkIn, $checkOut);

                return $row;
            });

        return view('pages.rooms', [
            'hotel' => $hotel,
            'company' => $hotel->company,
            'rooms' => $rooms,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'adults' => (int) $request->query('adults', 2),
            'children' => (int) $request->query('children', 0),
        ]);
    }

    public function show(Request $request, Hotel $hotel, Room $room)
    {
        abort_unless($room->is_active && $room->hotel_id === $hotel->id, 404);

        [$checkIn, $checkOut] = $this->dates($request);

        $quote = $this->pricing->quote($room, $checkIn, $checkOut);
        $available = $this->availability->isAvailable($room, $checkIn, $checkOut);
        $nextNights = array_slice($this->pricing->quote($room, today(), today()->addDays(10))['nights'], 0, 10);

        return view('pages.room', [
            'hotel' => $hotel,
            'company' => $hotel->company,
            'room' => $room,
            'quote' => $quote,
            'available' => $available,
            'nextNights' => $nextNights,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'adults' => (int) $request->query('adults', 2),
            'children' => (int) $request->query('children', 0),
            'otherRooms' => $hotel->rooms()->where('is_active', true)->whereKeyNot($room->id)->limit(3)->get(),
        ]);
    }

    private function dates(Request $request): array
    {
        $checkIn = $this->parseDate($request->query('check_in')) ?? today()->addDay();
        $checkOut = $this->parseDate($request->query('check_out')) ?? $checkIn->copy()->addDays(2);

        if ($checkIn->lt(today())) {
            $checkIn = today()->addDay();
        }

        if ($checkOut->lte($checkIn)) {
            $checkOut = $checkIn->copy()->addDays(2);
        }

        if ($checkIn->diffInDays($checkOut) > 30) {
            $checkOut = $checkIn->copy()->addDays(30);
        }

        return [$checkIn->startOfDay(), $checkOut->startOfDay()];
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }
}
