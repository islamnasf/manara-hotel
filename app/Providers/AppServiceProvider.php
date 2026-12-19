<?php

namespace App\Providers;

use App\Models\Hotel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Carbon::setLocale('ar');
        setlocale(LC_TIME, 'ar_EG.UTF-8', 'ar');

        View::composer(['layouts.public', 'layouts.dashboard', 'auth.login'], function ($view) {
            $hotel = Hotel::single();

            $view->with('hotel', $hotel);
            $view->with('company', $hotel->company);
            $view->with('companyHotelCount', $hotel->company?->hotels()->where('is_active', true)->count() ?? 0);
        });
    }
}
