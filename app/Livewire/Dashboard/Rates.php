<?php

namespace App\Livewire\Dashboard;

use App\Models\RatePeriod;
use App\Models\Room;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Rates extends Component
{
    public ?int $roomId = null;

    public ?int $periodId = null;

    public bool $showForm = false;

    public array $form = [];

    public function mount(): void
    {
        $requested = (int) request()->query('room');
        $this->roomId = $requested ?: (int) Room::query()->where('hotel_id', \App\Models\Hotel::current()->id)->orderBy('sort_order')->value('id');
        $this->blank();
    }

    private function blank(): void
    {
        $this->form = [
            'label_ar' => '',
            'label_en' => '',
            'starts_on' => now()->addMonth()->startOfMonth()->toDateString(),
            'ends_on' => now()->addMonth()->endOfMonth()->toDateString(),
            'price' => 0,
            'min_nights' => 1,
            'priority' => 0,
        ];
        $this->periodId = null;
    }

    public function selectRoom(int $id): void
    {
        $this->roomId = $id;
        $this->showForm = false;
        $this->blank();
    }

    public function create(): void
    {
        $this->blank();
        $room = Room::query()->find($this->roomId);
        $this->form['price'] = $room ? (float) $room->base_price : 0;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $period = RatePeriod::query()->findOrFail($id);
        $this->form = [
            'label_ar' => $period->label_ar,
            'label_en' => $period->label_en,
            'starts_on' => $period->starts_on->toDateString(),
            'ends_on' => $period->ends_on->toDateString(),
            'price' => $period->price,
            'min_nights' => $period->min_nights,
            'priority' => $period->priority,
        ];
        $this->periodId = $period->id;
        $this->showForm = true;
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->blank();
    }

    protected function rules(): array
    {
        return [
            'form.label_ar' => ['nullable', 'string', 'max:80'],
            'form.label_en' => ['nullable', 'string', 'max:80'],
            'form.starts_on' => ['required', 'date'],
            'form.ends_on' => ['required', 'date', 'after_or_equal:form.starts_on'],
            'form.price' => ['required', 'numeric', 'min:0', 'max:100000'],
            'form.min_nights' => ['required', 'integer', 'min:1', 'max:30'],
            'form.priority' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $period = $this->periodId ? RatePeriod::query()->findOrFail($this->periodId) : new RatePeriod;
        $period->fill($this->form);
        $period->room_id = $this->roomId;
        $period->save();

        $this->showForm = false;
        $this->blank();
        session()->flash('status', __('ui.common.saved').' ✓');
    }

    public function delete(int $id): void
    {
        RatePeriod::query()->findOrFail($id)->delete();
        session()->flash('status', __('ui.common.delete').' ✓');
    }

    public function render()
    {
        $rooms = Room::query()->where('hotel_id', \App\Models\Hotel::current()->id)->orderBy('sort_order')->orderBy('id')->get();
        $room = $rooms->firstWhere('id', $this->roomId) ?? $rooms->first();

        $periods = $room
            ? RatePeriod::query()->where('room_id', $room->id)->orderBy('starts_on')->get()
            : collect();

        $overlap = false;
        if ($room && $this->showForm) {
            $overlap = $periods
                ->when($this->periodId, fn ($c) => $c->where('id', '!=', $this->periodId))
                ->contains(function (RatePeriod $p) {
                    return $p->starts_on->toDateString() <= $this->form['ends_on']
                        && $p->ends_on->toDateString() >= $this->form['starts_on'];
                });
        }

        return view('livewire.dashboard.rates', [
            'rooms' => $rooms,
            'room' => $room,
            'periods' => $periods,
            'overlap' => $overlap,
        ])->title(__('dashboard.rates'));
    }
}
