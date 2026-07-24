<?php

namespace App\Livewire;

use App\Models\Task;
use App\Models\Employee;
use App\Models\TaskAssignment;
use App\Support\NotificationService;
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

    public function updateTitle($taskId, $title)
    {
        $title = trim($title);
        if (empty($title)) {
            return;
        }

        $task = Task::find($taskId);
        if ($task) {
            $task->update(['title' => $title]);
            session()->flash('success', 'Task title updated successfully.');
        }
    }

    public function updateDifficulty($taskId, $difficulty)
    {
        if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
            return;
        }

        $task = Task::find($taskId);
        if ($task) {
            $task->update(['difficulty' => $difficulty]);
            session()->flash('success', 'Task difficulty updated to ' . ucfirst($difficulty) . '.');
        }
    }

    public function assignEmployee($taskId, $employeeId)
    {
        if (!$employeeId) {
            return;
        }

        $task = Task::find($taskId);
        if ($task) {
            $exists = TaskAssignment::where('task_id', $taskId)
                ->where('employee_id', $employeeId)
                ->exists();

            if (!$exists) {
                $companyId = auth()->user()->company_id ?? 1;
                $assignment = TaskAssignment::create([
                    'company_id' => $companyId,
                    'task_id' => $taskId,
                    'employee_id' => $employeeId,
                    'status' => 'not_started',
                ]);

                $employee = Employee::find($employeeId);
                if ($employee && $employee->user) {
                    NotificationService::notify(
                        $employee->user,
                        'task_assigned',
                        'New Task Assigned',
                        "You've been assigned: \"{$task->title}\"",
                        route('employee.tasks.show', $assignment->id)
                    );
                }
                session()->flash('success', 'Employee assigned successfully.');
            }
        }
    }

    public function unassignEmployee($assignmentId)
    {
        $assignment = TaskAssignment::find($assignmentId);
        if ($assignment) {
            $assignment->delete();
            session()->flash('success', 'Assignee removed successfully.');
        }
    }

    public function deleteTask($taskId)
    {
        $task = Task::find($taskId);
        if ($task) {
            $task->delete();
            session()->flash('success', 'Task deleted successfully.');
        }
    }

    public function render()
    {
        $tasks = Task::query()
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->withCount([
                'assignments', 
                'assignments as not_started_count' => function ($query) {
                    $query->whereIn('status', ['not_started', 'assigned']);
                },
                'assignments as in_progress_count' => function ($query) {
                    $query->where('status', 'in_progress');
                },
                'assignments as in_review_count' => function ($query) {
                    $query->whereIn('status', ['in_review', 'submitted']);
                },
                'assignments as completed_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->with('assignments.employee')
            ->latest()
            ->paginate(10);

        $employees = Employee::where('status', 'active')->orderBy('full_name')->get();

        return view('livewire.task-list', [
            'tasks' => $tasks,
            'employees' => $employees,
        ]);
    }
}
