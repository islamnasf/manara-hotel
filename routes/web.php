<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RoomController;
use App\Livewire\Dashboard\Bookings;
use App\Livewire\Dashboard\Calendar;
use App\Livewire\Dashboard\CompanyProfile;
use App\Livewire\Dashboard\HotelProfile;
use App\Livewire\Dashboard\Overview;
use App\Livewire\Dashboard\Rates;
use App\Livewire\Dashboard\Rooms;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompanyController::class, 'show'])->name('home');

Route::get('/h/{hotel:slug}', [PublicController::class, 'home'])->name('hotel.home');
Route::get('/h/{hotel:slug}/rooms', [RoomController::class, 'index'])->name('hotel.rooms');
Route::get('/h/{hotel:slug}/rooms/{room}', [RoomController::class, 'show'])->name('hotel.room');
Route::get('/h/{hotel:slug}/booking/{reference}', [BookingController::class, 'show'])->name('hotel.booking');

Route::post('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', Overview::class)->name('overview');
    Route::get('/bookings', Bookings::class)->name('bookings');
    Route::get('/calendar', Calendar::class)->name('calendar');
    Route::get('/rooms', Rooms::class)->name('rooms');
    Route::get('/rates', Rates::class)->name('rates');
    Route::get('/hotel', HotelProfile::class)->name('hotel');
    Route::get('/company', CompanyProfile::class)->name('company');
    Route::post('/switch-hotel', [DashboardController::class, 'switchHotel'])->name('switch-hotel');
});
