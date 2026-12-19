<?php

namespace App\Livewire\Dashboard;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Calendar extends Component
{
    public string $month = '';

    public ?string $selectedDate = null;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    public function prevMonth(): void
    {
        $this->month = Carbon::createFromFormat('Y-m', $this->month)->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->month = Carbon::createFromFormat('Y-m', $this->month)->addMonth()->format('Y-m');
    }

    public function selectDay(string $date): void
    {
        $this->selectedDate = $this->selectedDate === $date ? null : $date;
    }

    public function render()
    {
        $start = Carbon::createFromFormat('Y-m-d', $this->month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $rooms = Room::query()->where('hotel_id', \App\Models\Hotel::current()->id)->orderBy('sort_order')->orderBy('id')->get();

        $bookings = Booking::query()
            ->with('room')
            ->active()
            ->whereIn('room_id', $rooms->pluck('id'))
            ->where('check_in', '<', $end->copy()->addDay()->toDateString())
            ->where('check_out', '>', $start->toDateString())
            ->get();

        // counts[roomId][Y-m-d] = number of rooms of that type taken that night
        $counts = [];
        foreach ($bookings as $booking) {
            $cursor = $booking->check_in->copy();
            while ($cursor->lt($booking->check_out)) {
                $counts[$booking->room_id][$cursor->toDateString()] = ($counts[$booking->room_id][$cursor->toDateString()] ?? 0) + 1;
                $cursor->addDay();
            }
        }

        $days = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $days[] = $d->copy();
        }

        $selectedBookings = collect();
        if ($this->selectedDate) {
            $selectedBookings = $bookings
                ->filter(fn (Booking $b) => $b->check_in->toDateString() <= $this->selectedDate && $b->check_out->toDateString() > $this->selectedDate)
                ->sortBy('room.sort_order');
        }

        return view('livewire.dashboard.calendar', [
            'start' => $start,
            'days' => $days,
            'rooms' => $rooms,
            'counts' => $counts,
            'selectedBookings' => $selectedBookings,
        ])->title(__('dashboard.calendar'));
    }
}
