<?php

namespace App\Livewire\Settings;

use App\Models\EmployeeSalaryComponent;
use App\Models\SalaryComponent;
use Illuminate\Validation\Rule;
use Livewire\Component;

class SalaryComponentSettings extends Component
{
    public string $newComponentName = '';
    public string $newComponentType = 'earning';
    public ?int $editingId = null;
    public string $editingName = '';
    public string $editingType = 'earning';

    public function addComponent()
    {
        $this->validate([
            'newComponentName' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('salary_components', 'name')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                }),
            ],
            'newComponentType' => ['required', 'in:earning,deduction'],
        ]);

        SalaryComponent::create([
            'name' => $this->newComponentName,
            'type' => $this->newComponentType,
        ]);
        
        $this->newComponentName = '';
        $this->newComponentType = 'earning';
        session()->flash('success', 'Salary component added.');
    }

    public function startEdit($id)
    {
        $component = SalaryComponent::findOrFail($id);
        $this->editingId = $id;
        $this->editingName = $component->name;
        $this->editingType = $component->type;
    }

    public function saveEdit()
    {
        $this->validate([
            'editingName' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('salary_components', 'name')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                })->ignore($this->editingId),
            ],
            'editingType' => ['required', 'in:earning,deduction'],
        ]);

        SalaryComponent::findOrFail($this->editingId)->update([
            'name' => $this->editingName,
            'type' => $this->editingType,
        ]);
        
        $this->editingId = null;
        session()->flash('success', 'Salary component updated.');
    }

    public function cancelEdit()
    {
        $this->editingId = null;
    }

    public function deleteComponent($id)
    {
        $component = SalaryComponent::findOrFail($id);
        $inUseByEmployees = EmployeeSalaryComponent::where('salary_component_id', $id)->exists();
        
        if ($inUseByEmployees) {
            session()->flash('error', "Cannot delete '{$component->name}' — it's currently assigned to one or more employees. Remove those assignments first.");
            return;
        }
        
        $component->delete();
        session()->flash('success', 'Salary component deleted.');
    }

    public function render()
    {
        $components = SalaryComponent::orderBy('name')->get();

        return view('livewire.settings.salary-component-settings', [
            'salaryComponents' => $components
        ])->layout('layouts.app');
    }
}
