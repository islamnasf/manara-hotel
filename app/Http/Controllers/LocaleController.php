<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        abort_unless(in_array($locale, config('hotel.locales'), true), 404);

        $request->session()->put('locale', $locale);

        return back(fallback: route('home'));
    }
}
