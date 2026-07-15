<?php

namespace App\Livewire;

use Livewire\Component;

class CompanyProfile extends Component
{
    public string $name;
    public int $workingDaysPerMonth;
    // TODO: logo upload

    public function mount()
    {
        $company = auth()->user()->company;
        $this->name = $company->name;
        $this->workingDaysPerMonth = $company->working_days_per_month;
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'workingDaysPerMonth' => ['required', 'integer', 'min:1', 'max:31'],
        ];
    }

    public function save()
    {
        $this->validate();

        auth()->user()->company->update([
            'name' => $this->name,
            'working_days_per_month' => $this->workingDaysPerMonth,
        ]);

        session()->flash('success', 'Company profile updated.');
    }

    public function render()
    {
        return view('livewire.company-profile')->layout('layouts.app');
    }
}
