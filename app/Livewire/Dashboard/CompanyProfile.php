<?php

namespace App\Livewire\Dashboard;

use App\Models\Company;
use App\Services\ImageService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class CompanyProfile extends Component
{
    use WithFileUploads;

    public array $form = [];

    public $logo = null;

    public $hero = null;

    public function mount(): void
    {
        $company = Company::current();
        $this->form = $company->only(['name_ar', 'name_en', 'tagline_ar', 'tagline_en', 'description_ar', 'description_en', 'phone', 'email']);
    }

    protected function rules(): array
    {
        return [
            'form.name_ar' => ['required', 'string', 'max:120'],
            'form.name_en' => ['required', 'string', 'max:120'],
            'form.tagline_ar' => ['nullable', 'string', 'max:180'],
            'form.tagline_en' => ['nullable', 'string', 'max:180'],
            'form.description_ar' => ['nullable', 'string', 'max:3000'],
            'form.description_en' => ['nullable', 'string', 'max:3000'],
            'form.phone' => ['nullable', 'string', 'max:32'],
            'form.email' => ['nullable', 'email', 'max:120'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'hero' => ['nullable', 'image', 'max:8192'],
        ];
    }

    public function save(ImageService $images): void
    {
        $this->validate();

        $company = Company::current();
        $company->fill($this->form);

        if ($this->logo) {
            $images->delete($company->logo);
            $company->logo = $images->store($this->logo, 'company', 600, 600);
        }

        if ($this->hero) {
            $images->delete($company->hero_image);
            $company->hero_image = $images->store($this->hero, 'company', 2200, 1400);
        }

        $company->save();

        $this->logo = null;
        $this->hero = null;
        session()->flash('status', __('ui.common.saved').' ✓');
    }

    public function render()
    {
        $company = Company::current();

        return view('livewire.dashboard.company-profile', [
            'company' => $company,
            'hotels' => $company->hotels()->withCount('rooms')->get(),
        ])->title(__('dashboard.company'));
    }
}
