<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;

class BookingController extends Controller
{
    public function show(Hotel $hotel, string $reference)
    {
        $booking = Booking::query()
            ->with('room')
            ->where('reference', $reference)
            ->whereHas('room', fn ($q) => $q->where('hotel_id', $hotel->id))
            ->firstOrFail();

        return view('pages.booking', [
            'hotel' => $hotel,
            'company' => $hotel->company,
            'booking' => $booking,
            'whatsappUrl' => $hotel->whatsappUrl($booking->whatsappMessage($hotel)),
        ]);
    }
}
