<?php

namespace App\Livewire\Dashboard;

use App\Models\Room;
use App\Services\ImageService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class Rooms extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public bool $showForm = false;

    public array $form = [];

    public $photo = null;

    public function mount(): void
    {
        $this->blank();
    }

    private function blank(): void
    {
        $this->form = [
            'name_ar' => '',
            'name_en' => '',
            'description_ar' => '',
            'description_en' => '',
            'bed_ar' => '',
            'bed_en' => '',
            'view_ar' => '',
            'view_en' => '',
            'beds' => 1,
            'size_m2' => 32,
            'adults' => 2,
            'children' => 1,
            'total_units' => 5,
            'base_price' => 800,
            'is_active' => true,
            'sort_order' => (int) Room::query()->where('hotel_id', \App\Models\Hotel::current()->id)->max('sort_order') + 1,
        ];
        $this->photo = null;
        $this->editingId = null;
    }

    public function create(): void
    {
        $this->blank();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $room = Room::query()->findOrFail($id);

        $this->form = $room->only([
            'name_ar', 'name_en', 'description_ar', 'description_en',
            'bed_ar', 'bed_en', 'view_ar', 'view_en', 'size_m2', 'adults',
            'children', 'total_units', 'base_price', 'is_active', 'sort_order', 'beds',
        ]);
        $this->form['is_active'] = (bool) $room->is_active;
        $this->editingId = $room->id;
        $this->showForm = true;
        $this->photo = null;
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->blank();
    }

    protected function rules(): array
    {
        return [
            'form.name_ar' => ['required', 'string', 'max:120'],
            'form.name_en' => ['required', 'string', 'max:120'],
            'form.description_ar' => ['nullable', 'string', 'max:1200'],
            'form.description_en' => ['nullable', 'string', 'max:1200'],
            'form.bed_ar' => ['nullable', 'string', 'max:80'],
            'form.bed_en' => ['nullable', 'string', 'max:80'],
            'form.view_ar' => ['nullable', 'string', 'max:80'],
            'form.view_en' => ['nullable', 'string', 'max:80'],
            'form.size_m2' => ['required', 'integer', 'min:8', 'max:400'],
            'form.adults' => ['required', 'integer', 'min:1', 'max:12'],
            'form.children' => ['required', 'integer', 'min:0', 'max:8'],
            'form.total_units' => ['required', 'integer', 'min:1', 'max:500'],
            'form.base_price' => ['required', 'numeric', 'min:0', 'max:100000'],
            'form.is_active' => ['boolean'],
            'form.sort_order' => ['integer', 'min:0', 'max:999'],
            'form.beds' => ['required', 'integer', 'min:1', 'max:6'],
            'photo' => ['nullable', 'image', 'max:6144'],
        ];
    }

    public function save(ImageService $images): void
    {
        $this->validate();

        $room = $this->editingId ? Room::query()->findOrFail($this->editingId) : new Room;
        $room->hotel_id = \App\Models\Hotel::current()->id;
        $room->fill($this->form);

        if ($this->photo) {
            if ($room->image) {
                $images->delete($room->image);
            }
            $room->image = $images->store($this->photo, 'rooms', 1600, 1200);
        }

        $room->save();

        $this->showForm = false;
        $this->blank();
        session()->flash('status', __('ui.common.saved').' ✓');
    }

    public function toggle(int $id): void
    {
        $room = Room::query()->findOrFail($id);
        $room->update(['is_active' => ! $room->is_active]);
    }

    public function delete(int $id, ImageService $images): void
    {
        $room = Room::query()->findOrFail($id);

        if ($room->bookings()->exists()) {
            $room->update(['is_active' => false]);
            session()->flash('status', __('dashboard.inactive').' — '.$room->t('name'));

            return;
        }

        $images->delete($room->image);
        $room->delete();
        session()->flash('status', __('ui.common.delete').' ✓');
    }

    public function render()
    {
        return view('livewire.dashboard.rooms', [
            'rooms' => Room::query()->where('hotel_id', \App\Models\Hotel::current()->id)->orderBy('sort_order')->orderBy('id')->get(),
        ])->title(__('dashboard.rooms'));
    }
}
