<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class TaskDetail extends Component
{
    public Task $task;

    public function mount(Task $task)
    {
        // $task is route-model-bound. Company isolation is handled by BelongsToCompany global scope on Task.
        $this->task = $task->load(['briefFiles', 'assignments.employee', 'assignments.submissionFiles']);
    }

    public function render()
    {
        return view('livewire.task-detail')->layout('layouts.app'); // ensure it uses standard HR layout
    }
}
