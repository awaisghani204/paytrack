<?php

namespace App\Livewire\Settings;

use App\Models\Department;
use Illuminate\Validation\Rule;
use Livewire\Component;

class DepartmentSettings extends Component
{
    public string $newDepartmentName = '';
    public ?int $editingId = null;
    public string $editingName = '';

    public function addDepartment()
    {
        $this->validate([
            'newDepartmentName' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('departments', 'name')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                }),
            ],
        ]);

        Department::create(['name' => $this->newDepartmentName]);
        
        $this->newDepartmentName = '';
        session()->flash('success', 'Department added.');
    }

    public function startEdit($id)
    {
        $dept = Department::findOrFail($id);
        $this->editingId = $id;
        $this->editingName = $dept->name;
    }

    public function saveEdit()
    {
        $this->validate([
            'editingName' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('departments', 'name')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                })->ignore($this->editingId),
            ],
        ]);

        Department::findOrFail($this->editingId)->update(['name' => $this->editingName]);
        
        $this->editingId = null;
        session()->flash('success', 'Department updated.');
    }

    public function cancelEdit()
    {
        $this->editingId = null;
    }

    public function deleteDepartment($id)
    {
        $dept = Department::withCount('employees')->findOrFail($id);
        
        if ($dept->employees_count > 0) {
            session()->flash('error', "Cannot delete {$dept->name} — {$dept->employees_count} employee(s) are currently assigned to it. Reassign them first.");
            return;
        }
        
        $dept->delete();
        session()->flash('success', 'Department deleted.');
    }

    public function render()
    {
        $departments = Department::withCount('employees')
            ->orderBy('name')
            ->get();

        return view('livewire.settings.department-settings', compact('departments'))->layout('layouts.app');
    }
}
