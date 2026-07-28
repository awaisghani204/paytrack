<?php

namespace App\Livewire\Settings;

use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ShiftSettings extends Component
{
    public string $name = '';
    public string $startTime = '09:00';
    public string $endTime = '17:00';

    public ?int $editingId = null;
    public string $editingName = '';
    public string $editingStartTime = '';
    public string $editingEndTime = '';

    public function addShift()
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('shifts', 'name')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                }),
            ],
            'startTime' => 'required|date_format:H:i',
            'endTime' => 'required|date_format:H:i',
        ]);

        $workingHours = $this->calculateHours($this->startTime, $this->endTime);

        Shift::create([
            'name' => trim($this->name),
            'start_time' => $this->startTime . ':00',
            'end_time' => $this->endTime . ':00',
            'working_hours' => $workingHours,
        ]);

        $this->reset(['name', 'startTime', 'endTime']);
        $this->startTime = '09:00';
        $this->endTime = '17:00';

        session()->flash('success', 'Shift added successfully.');
    }

    public function startEdit(int $id)
    {
        $shift = Shift::findOrFail($id);
        $this->editingId = $id;
        $this->editingName = $shift->name;
        $this->editingStartTime = Carbon::parse($shift->start_time)->format('H:i');
        $this->editingEndTime = Carbon::parse($shift->end_time)->format('H:i');
    }

    public function saveEdit()
    {
        $this->validate([
            'editingName' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('shifts', 'name')->where(function ($query) {
                    return $query->where('company_id', auth()->user()->company_id);
                })->ignore($this->editingId),
            ],
            'editingStartTime' => 'required|date_format:H:i',
            'editingEndTime' => 'required|date_format:H:i',
        ]);

        $workingHours = $this->calculateHours($this->editingStartTime, $this->editingEndTime);

        Shift::findOrFail($this->editingId)->update([
            'name' => trim($this->editingName),
            'start_time' => $this->editingStartTime . ':00',
            'end_time' => $this->editingEndTime . ':00',
            'working_hours' => $workingHours,
        ]);

        $this->editingId = null;
        session()->flash('success', 'Shift updated successfully.');
    }

    public function cancelEdit()
    {
        $this->editingId = null;
    }

    public function deleteShift(int $id)
    {
        $shift = Shift::withCount('employees')->findOrFail($id);

        if ($shift->employees_count > 0) {
            session()->flash('error', "Cannot delete {$shift->name} — {$shift->employees_count} employee(s) are currently assigned to it. Reassign them first.");
            return;
        }

        $shift->delete();
        session()->flash('success', 'Shift deleted successfully.');
    }

    private function calculateHours(string $start, string $end): float
    {
        $startCarbon = Carbon::createFromFormat('H:i', $start);
        $endCarbon = Carbon::createFromFormat('H:i', $end);

        if ($endCarbon->lessThanOrEqualTo($startCarbon)) {
            $endCarbon->addDay();
        }

        return round($startCarbon->diffInMinutes($endCarbon) / 60.0, 2);
    }

    public function render()
    {
        $shifts = Shift::withCount('employees')
            ->orderBy('name')
            ->get();

        return view('livewire.settings.shift-settings', compact('shifts'))->layout('layouts.app');
    }
}
