<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\PricingService;
use Illuminate\Support\Carbon;

class CompanyController extends Controller
{
    public function __construct(private PricingService $pricing, private PublicController $public) {}

    public function show()
    {
        $company = Company::current();
        $hotels = $company->hotels()->where('is_active', true)->get();

        // A group with a single hotel shows that hotel's page at the root:
        // one hotel and ten hotels use the same pages, without an empty extra screen.
        if ($hotels->count() === 1) {
            return $this->public->home($hotels->first());
        }

        if ($hotels->isEmpty()) {
            return view('pages.company-empty', ['company' => $company]);
        }

        $priceFrom = [];
        $roomCounts = [];

        foreach ($hotels as $hotel) {
            $rooms = $hotel->rooms()->where('is_active', true)->get();
            $roomCounts[$hotel->id] = (int) $rooms->sum('total_units');

            $min = null;

            foreach ($rooms as $room) {
                $periods = $room->ratePeriods()->get();
                $cursor = Carbon::today();
                $roomMin = (float) $room->base_price;

                for ($i = 0; $i < 60; $i++) {
                    $roomMin = min($roomMin, $this->pricing->rateFor($room, $cursor, $periods));
                    $cursor->addDay();
                }

                $min = $min === null ? $roomMin : min($min, $roomMin);
            }

            $priceFrom[$hotel->id] = $min;
        }

        return view('pages.company', [
            'company' => $company,
            'hotels' => $hotels,
            'priceFrom' => $priceFrom,
            'roomCounts' => $roomCounts,
        ]);
    }
}
