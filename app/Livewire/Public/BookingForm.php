<?php

namespace App\Livewire\Public;

use App\Models\Hotel;
use App\Models\Room;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\PricingService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class BookingForm extends Component
{
    public Room $room;

    public string $checkIn = '';

    public string $checkOut = '';

    public int $adults = 2;

    public int $children = 0;

    public string $guestName = '';

    public string $guestPhone = '';

    public string $guestEmail = '';

    public string $notes = '';

    public function mount(Room $room, ?string $initialCheckIn = null, ?string $initialCheckOut = null, int $initialAdults = 2, int $initialChildren = 0): void
    {
        $this->room = $room;
        $this->checkIn = $initialCheckIn ?: today()->addDay()->toDateString();
        $this->checkOut = $initialCheckOut ?: today()->addDays(3)->toDateString();
        $this->adults = max(1, $initialAdults);
        $this->children = max(0, $initialChildren);
    }

    protected function rules(): array
    {
        return [
            'checkIn' => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'adults' => ['required', 'integer', 'min:1', 'max:'.$this->room->adults],
            'children' => ['required', 'integer', 'min:0', 'max:'.$this->room->children],
            'guestName' => ['required', 'string', 'min:3', 'max:120'],
            'guestPhone' => ['required', 'string', 'min:7', 'max:32'],
            'guestEmail' => ['nullable', 'email', 'max:160'],
            'notes' => ['nullable', 'string', 'max:600'],
        ];
    }

    protected function messages(): array
    {
        return [
            'checkIn.after_or_equal' => __('ui.booking.past_date'),
            'checkOut.after' => __('ui.booking.invalid_range'),
            'adults.max' => __('ui.rooms.capacity').': '.$this->room->adults,
            'children.max' => __('ui.rooms.capacity').': '.$this->room->children,
        ];
    }

    public function submit(BookingService $bookings)
    {
        $this->validate();

        try {
            $booking = $bookings->create($this->room, [
                'check_in' => $this->checkIn,
                'check_out' => $this->checkOut,
                'adults' => $this->adults,
                'children' => $this->children,
                'guest_name' => $this->guestName,
                'guest_phone' => $this->guestPhone,
                'guest_email' => $this->guestEmail ?: null,
                'notes' => $this->notes ?: null,
                'locale' => app()->getLocale(),
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                $key = match ($field) {
                    'check_in' => 'checkIn',
                    'check_out' => 'checkOut',
                    default => $field,
                };

                $this->addError($key, $messages[0]);
            }

            return null;
        }

        return redirect()->route('hotel.booking', ['hotel' => $this->room->hotel, 'reference' => $booking->reference]);
    }

    public function render(PricingService $pricing, AvailabilityService $availability)
    {
        $quote = null;
        $available = true;

        try {
            $checkIn = Carbon::createFromFormat('Y-m-d', $this->checkIn)->startOfDay();
            $checkOut = Carbon::createFromFormat('Y-m-d', $this->checkOut)->startOfDay();

            if ($checkOut->gt($checkIn)) {
                $quote = $pricing->quote($this->room, $checkIn, $checkOut);
                $available = $availability->isAvailable($this->room, $checkIn, $checkOut);
            }
        } catch (\Throwable $e) {
            \Log::error('booking quote: '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine());
            $quote = null;
        }

        return view('livewire.public.booking-form', [
            'quote' => $quote,
            'available' => $available,
            'hotel' => Hotel::single(),
        ]);
    }
}
