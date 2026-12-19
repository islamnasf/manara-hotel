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

    public function index(Request $request)
    {
        [$checkIn, $checkOut] = $this->dates($request);

        $rooms = $this->availability->roomsWithAvailability($checkIn, $checkOut)
            ->map(function (array $row) use ($checkIn, $checkOut) {
                $row['quote'] = $this->pricing->quote($row['room'], $checkIn, $checkOut);

                return $row;
            });

        return view('pages.rooms', [
            'hotel' => Hotel::single(),
            'rooms' => $rooms,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'adults' => (int) $request->query('adults', 2),
            'children' => (int) $request->query('children', 0),
        ]);
    }

    public function show(Request $request, Room $room)
    {
        abort_unless($room->is_active, 404);

        [$checkIn, $checkOut] = $this->dates($request);

        $quote = $this->pricing->quote($room, $checkIn, $checkOut);
        $available = $this->availability->isAvailable($room, $checkIn, $checkOut);
        $nextNights = array_slice($this->pricing->quote($room, today(), today()->addDays(10))['nights'], 0, 10);

        return view('pages.room', [
            'hotel' => Hotel::single(),
            'room' => $room,
            'quote' => $quote,
            'available' => $available,
            'nextNights' => $nextNights,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'adults' => (int) $request->query('adults', 2),
            'children' => (int) $request->query('children', 0),
            'otherRooms' => Room::query()->active()->whereKeyNot($room->id)->orderBy('sort_order')->limit(3)->get(),
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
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
