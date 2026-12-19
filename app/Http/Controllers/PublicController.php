<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use App\Services\PricingService;
use Illuminate\Support\Carbon;

class PublicController extends Controller
{
    public function __construct(private PricingService $pricing) {}

    public function home(Hotel $hotel)
    {
        abort_unless($hotel->is_active, 404);

        $rooms = $hotel->rooms()->where('is_active', true)->get();
        $priceFrom = [];

        foreach ($rooms as $room) {
            $priceFrom[$room->id] = $this->cheapestNight($room);
        }

        return view('pages.home', [
            'hotel' => $hotel,
            'company' => $hotel->company,
            'rooms' => $rooms,
            'priceFrom' => $priceFrom,
            'gallery' => $hotel->gallery(),
            'checkIn' => today()->addDay(),
            'checkOut' => today()->addDays(3),
        ]);
    }

    private function cheapestNight(Room $room): float
    {
        $periods = $room->ratePeriods()->get();
        $min = (float) $room->base_price;
        $cursor = Carbon::today();

        for ($i = 0; $i < 90; $i++) {
            $min = min($min, $this->pricing->rateFor($room, $cursor, $periods));
            $cursor->addDay();
        }

        return $min;
    }
}
