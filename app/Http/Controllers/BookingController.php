<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;

class BookingController extends Controller
{
    public function show(string $reference)
    {
        $booking = Booking::query()
            ->with('room')
            ->where('reference', $reference)
            ->firstOrFail();

        $hotel = Hotel::single();

        return view('pages.booking', [
            'hotel' => $hotel,
            'booking' => $booking,
            'whatsappUrl' => $hotel->whatsappUrl($booking->whatsappMessage($hotel)),
        ]);
    }
}
