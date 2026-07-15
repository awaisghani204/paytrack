<?php

namespace App\Livewire\Settings;

use App\Models\Designation;
use Illuminate\Validation\Rule;
use Livewire\Component;

class DesignationSettings extends Component
{
    public string $newDesignationTitle = '';
    public ?int $editingId = null;
    public string $editingTitle = '';

    public function addDesignation()
    {
        $this->validate([
            'newDesignationTitle' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('designations', 'title')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                }),
            ],
        ]);

        Designation::create(['title' => $this->newDesignationTitle]);
        
        $this->newDesignationTitle = '';
        session()->flash('success', 'Designation added.');
    }

    public function startEdit($id)
    {
        $designation = Designation::findOrFail($id);
        $this->editingId = $id;
        $this->editingTitle = $designation->title;
    }

    public function saveEdit()
    {
        $this->validate([
            'editingTitle' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('designations', 'title')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                })->ignore($this->editingId),
            ],
        ]);

        Designation::findOrFail($this->editingId)->update(['title' => $this->editingTitle]);
        
        $this->editingId = null;
        session()->flash('success', 'Designation updated.');
    }

    public function cancelEdit()
    {
        $this->editingId = null;
    }

    public function deleteDesignation($id)
    {
        $designation = Designation::withCount('employees')->findOrFail($id);
        
        if ($designation->employees_count > 0) {
            session()->flash('error', "Cannot delete {$designation->title} — {$designation->employees_count} employee(s) are currently assigned to it. Reassign them first.");
            return;
        }
        
        $designation->delete();
        session()->flash('success', 'Designation deleted.');
    }

    public function render()
    {
        $designations = Designation::withCount('employees')
            ->orderBy('title')
            ->get();

        return view('livewire.settings.designation-settings', compact('designations'))->layout('layouts.app');
    }
}
