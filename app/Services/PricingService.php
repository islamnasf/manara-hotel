<?php

namespace App\Services;

use App\Models\RatePeriod;
use App\Models\Room;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PricingService
{
    /** The period that wins for one night: highest priority, then the newest start date. */
    public function periodFor(Room $room, CarbonInterface $night, ?Collection $periods = null): ?RatePeriod
    {
        $periods ??= $room->ratePeriods()->get();

        return $periods
            ->filter(fn (RatePeriod $p) => $p->starts_on->lte($night) && $p->ends_on->gte($night))
            ->sort(function (RatePeriod $a, RatePeriod $b) {
                return [$b->priority, $b->starts_on->timestamp, $b->id]
                    <=> [$a->priority, $a->starts_on->timestamp, $a->id];
            })
            ->first();
    }

    public function rateFor(Room $room, CarbonInterface $night, ?Collection $periods = null): float
    {
        $period = $this->periodFor($room, $night, $periods);

        return (float) ($period?->price ?? $room->base_price);
    }

    /**
     * Price of a stay, night by night, so the guest can see exactly what each night costs.
     *
     * @return array{nights: array<int, array{date: Carbon, price: float, label: ?string}>, total: float, count: int, min_nights: int, average: float}
     */
    public function quote(Room $room, CarbonInterface $checkIn, CarbonInterface $checkOut): array
    {
        $periods = $room->ratePeriods()->get();
        $nights = [];
        $total = 0.0;
        $minNights = 1;

        $cursor = Carbon::parse($checkIn->toDateString());

        while ($cursor->lt($checkOut)) {
            $period = $this->periodFor($room, $cursor, $periods);
            $price = (float) ($period?->price ?? $room->base_price);

            $nights[] = [
                'date' => $cursor->copy(),
                'price' => $price,
                'label' => $period?->label(),
            ];

            $total += $price;

            if ($period) {
                $minNights = max($minNights, (int) $period->min_nights);
            }

            $cursor->addDay();
        }

        $count = count($nights);

        return [
            'nights' => $nights,
            'total' => $total,
            'count' => $count,
            'min_nights' => $minNights,
            'average' => $count > 0 ? $total / $count : 0.0,
        ];
    }
}
