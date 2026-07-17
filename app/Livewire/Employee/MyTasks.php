<?php

namespace App\Livewire\Employee;

use App\Models\TaskAssignment;
use Livewire\Component;
use Livewire\WithPagination;

class MyTasks extends Component
{
    use WithPagination;

    public function mount()
    {
        if (!auth()->user()->employee) {
            abort(403, 'Employee profile not found.');
        }
    }

    public function render()
    {
        $assignments = TaskAssignment::where('employee_id', auth()->user()->employee->id)
            ->with('task')
            ->latest()
            ->paginate(6);

        return view('livewire.employee.my-tasks', [
            'assignments' => $assignments
        ])->layout('layouts.employee');
    }
}
