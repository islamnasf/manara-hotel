<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function switchHotel(Request $request)
    {
        $data = $request->validate(['hotel_id' => ['required', 'integer']]);

        $hotel = Hotel::query()->findOrFail($data['hotel_id']);
        $request->session()->put('dashboard_hotel_id', $hotel->id);

        return redirect()->route('dashboard.overview');
    }
}
