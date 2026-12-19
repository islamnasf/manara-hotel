# Al Manara Golden Hotel — hotel website with a real booking engine

A complete hotel website for one property, built with **Laravel 13 + Livewire 4 + Tailwind 4**.
Bilingual (Arabic / English, RTL and LTR), dark by default, and every piece of content is editable
from a dashboard with no code: the hotel's name, photos, rooms, seasonal prices, WhatsApp number and address.

The booking flow is the point: a guest picks dates and guests, sees the **exact price for those nights**
(seasonal rate periods included), books, and gets a reference number plus a ready WhatsApp message
with the whole booking. A room type cannot be double-booked: the site only offers rooms that are free
on every night of the stay, and the dashboard shows a month calendar of what is taken and what is free.

> **Demo site:** a fictional hotel («فندق المنارة الذهبية» / Al Manara Golden Hotel, Makkah) built to show
> the product. It is not a real property.

---

## What is inside

**Public site**

- Full-screen hero with the hotel's own photography, five-star typography (Amiri / Cormorant) and a calm reveal animation.
- Availability bar: check-in, check-out, adults, children → results with the total for the stay.
- Room pages with photo gallery, bed/size/view, amenities, and the coming nights' rates (so seasons are visible).
- **Live booking panel**: changing the dates or guests recalculates the price instantly (Livewire, no reload).
- Booking confirmation page with the reference, the full price, and **"send on WhatsApp"** with a prefilled message.
- Bilingual with a switch in the header; Arabic is the default and the layout flips to RTL.
- Dark mode by default with a light mode switch (remembered in the browser).
- Gallery lightbox, OpenStreetMap embed, hotel policies, floating WhatsApp button, Open Graph tags.

**Dashboard** (`/dashboard`, one owner account)

- Overview: arrivals today, guests in house, departures, pending bookings, revenue this month, occupancy for the next 7 days.
- Bookings: search, filter by status, confirm / cancel / complete / delete.
- Occupancy calendar: one row per room type, one cell per night, with the number of rooms taken; click a night to see who is in.
- Rooms: create and edit every field in both languages, upload the photo, set units, capacity and base price.
- Rates: seasonal periods per room (date range, price, minimum nights, priority) with an overlap warning.
- Hotel details: identity, contact, map coordinates, amenities, policies, hero image and gallery uploads.

## The pricing and availability model

- `rooms.base_price` is the normal nightly rate.
- `rate_periods` holds date ranges that override it (`starts_on`, `ends_on`, `price`, `min_nights`, `priority`).
  For any night the winning period is the one with the highest `priority`, then the latest start date.
- `bookings` hold a date range; a room type with `total_units` N is offered only while fewer than N active
  bookings cover **every** night of the requested stay.
- Booking creation runs inside a transaction with `lockForUpdate` on the room row, so two guests cannot take the
  last unit at the same time.

## Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 13 (PHP 8.4) |
| UI | Livewire 4, Blade, Tailwind 4, Vite 8 |
| Database | SQLite (any Laravel connection works: MySQL / Postgres) |
| Images | Uploaded files are resized and re-encoded to WebP with GD — no paid image service |
| Deploy | Dockerfile for Render (assets built in a Node stage, `php artisan serve` in the runtime stage) |

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Dashboard: `/login` — `admin@manara.test` / `manara2026`.

## Structure worth knowing

```
app/Services/PricingService.php      night-by-night pricing from rate periods
app/Services/AvailabilityService.php which rooms are free for a date range
app/Services/BookingService.php      transactional booking creation + reference
app/Livewire/Public/BookingForm.php  live quote and booking panel
app/Livewire/Dashboard/*             overview, bookings, calendar, rooms, rates, hotel
resources/css/app.css                the whole design system (tokens, hero, cards, dashboard)
database/seeders/HotelDemoSeeder.php the demo hotel, five room types, three seasons, sample bookings
```

Photos in the demo are AI-generated illustrations of hotel spaces, not photos of a real property.
