<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class TaskList extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $tasks = Task::query()
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->withCount([
                'assignments', 
                'assignments as submitted_count' => function ($query) {
                    $query->where('status', 'submitted');
                }
            ])
            ->with('assignments.employee')
            ->latest()
            ->paginate(10);

        return view('livewire.task-list', [
            'tasks' => $tasks
        ]);
    }
}
