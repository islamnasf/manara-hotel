<?php

namespace App\Livewire\Dashboard;

use App\Models\Booking;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class Bookings extends Component
{
    use WithPagination;

    public string $status = 'all';

    public string $search = '';

    public function updating(string $property): void
    {
        if (in_array($property, ['status', 'search'], true)) {
            $this->resetPage();
        }
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function confirm(int $id): void
    {
        $booking = Booking::query()->findOrFail($id);
        $booking->update(['status' => 'confirmed']);
        session()->flash('status', __('dashboard.confirm').' ✓ — '.$booking->reference);
    }

    public function cancel(int $id): void
    {
        $booking = Booking::query()->findOrFail($id);
        $booking->update(['status' => 'cancelled']);
        session()->flash('status', __('dashboard.cancel_booking').' ✓ — '.$booking->reference);
    }

    public function complete(int $id): void
    {
        $booking = Booking::query()->findOrFail($id);
        $booking->update(['status' => 'completed']);
        session()->flash('status', __('dashboard.complete').' ✓ — '.$booking->reference);
    }

    public function delete(int $id): void
    {
        Booking::query()->findOrFail($id)->delete();
        session()->flash('status', __('ui.common.delete').' ✓');
    }

    public function render()
    {
        $hotelId = \App\Models\Hotel::current()->id;
        $query = Booking::query()->with('room')->whereHas('room', fn ($q) => $q->where('hotel_id', $hotelId))->orderByDesc('check_in');

        if (in_array($this->status, ['pending', 'confirmed', 'cancelled', 'completed'], true)) {
            $query->where('status', $this->status);
        }

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('guest_name', 'like', $term)
                    ->orWhere('reference', 'like', $term)
                    ->orWhere('guest_phone', 'like', $term);
            });
        }

        return view('livewire.dashboard.bookings', [
            'bookings' => $query->paginate(12),
            'counts' => [
                'all' => Booking::query()->whereHas('room', fn ($q) => $q->where('hotel_id', $hotelId))->count(),
                'pending' => Booking::query()->whereHas('room', fn ($q) => $q->where('hotel_id', $hotelId))->where('status', 'pending')->count(),
                'confirmed' => Booking::query()->whereHas('room', fn ($q) => $q->where('hotel_id', $hotelId))->where('status', 'confirmed')->count(),
                'cancelled' => Booking::query()->whereHas('room', fn ($q) => $q->where('hotel_id', $hotelId))->where('status', 'cancelled')->count(),
                'completed' => Booking::query()->whereHas('room', fn ($q) => $q->where('hotel_id', $hotelId))->where('status', 'completed')->count(),
            ],
        ])->title(__('dashboard.bookings'));
    }
}
