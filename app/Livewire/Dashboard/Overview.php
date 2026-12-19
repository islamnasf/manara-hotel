<?php

namespace App\Livewire\Dashboard;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Overview extends Component
{
    public function render()
    {
        $hotel = Hotel::single();
        $today = today();

        $hotelId = $hotel->id;
        $roomIds = Room::query()->where('hotel_id', $hotelId)->pluck('id');
        $activeBookings = Booking::query()->active()->whereIn('room_id', $roomIds);

        $arrivals = (clone $activeBookings)->whereDate('check_in', $today)->count();
        $departures = (clone $activeBookings)->whereDate('check_out', $today)->count();
        $inHouse = (clone $activeBookings)->where('check_in', '<=', $today)->where('check_out', '>', $today)->count();
        $pending = Booking::query()->whereIn('room_id', $roomIds)->where('status', 'pending')->count();

        $monthRevenue = Booking::query()
            ->active()
            ->whereIn('room_id', $roomIds)
            ->whereBetween('check_in', [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()])
            ->sum('total');

        $nextArrivals = Booking::query()
            ->with('room')
            ->active()
            ->whereIn('room_id', $roomIds)
            ->where('check_in', '>=', $today)
            ->orderBy('check_in')
            ->limit(6)
            ->get();

        $totalUnits = max(1, (int) Room::query()->where('hotel_id', $hotelId)->active()->sum('total_units'));
        $occupancy = [];

        for ($i = 0; $i < 7; $i++) {
            $day = $today->copy()->addDays($i);
            $booked = Booking::query()
                ->active()
                ->whereIn('room_id', $roomIds)
                ->where('check_in', '<=', $day->toDateString())
                ->where('check_out', '>', $day->toDateString())
                ->count();

            $occupancy[] = [
                'date' => $day,
                'booked' => $booked,
                'total' => $totalUnits,
                'percent' => min(100, (int) round($booked / $totalUnits * 100)),
            ];
        }

        return view('livewire.dashboard.overview', [
            'hotel' => $hotel,
            'arrivals' => $arrivals,
            'departures' => $departures,
            'inHouse' => $inHouse,
            'pending' => $pending,
            'monthRevenue' => $monthRevenue,
            'nextArrivals' => $nextArrivals,
            'occupancy' => $occupancy,
        ])->title(__('dashboard.overview'));
    }
}
