<?php

namespace App\Livewire;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Support\NotificationService;
use Livewire\Component;

class TaskDetail extends Component
{
    public Task $task;

    public function mount(Task $task)
    {
        $this->loadTaskData($task);
    }

    protected function loadTaskData(Task $task)
    {
        $this->task = $task->load(['briefFiles', 'assignments.employee.user', 'assignments.submissionFiles']);
    }

    public function markCompleted(int $assignmentId)
    {
        $assignment = TaskAssignment::where('task_id', $this->task->id)->findOrFail($assignmentId);

        $assignment->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        if ($assignment->employee && $assignment->employee->user) {
            NotificationService::notify(
                $assignment->employee->user,
                'task_completed',
                'Task Approved & Completed',
                "Your submission for \"{$this->task->title}\" was reviewed, approved, and marked completed.",
                route('employee.tasks.show', $assignment->id)
            );
        }

        $this->loadTaskData($this->task);
        session()->flash('success', "Marked submission for {$assignment->employee->full_name} as Completed.");
    }

    public function requestRevision(int $assignmentId)
    {
        $assignment = TaskAssignment::where('task_id', $this->task->id)->findOrFail($assignmentId);

        $assignment->update([
            'status' => 'in_progress',
        ]);

        if ($assignment->employee && $assignment->employee->user) {
            NotificationService::notify(
                $assignment->employee->user,
                'task_revision_requested',
                'Revision Requested',
                "HR requested changes on \"{$this->task->title}\". Please review and resubmit.",
                route('employee.tasks.show', $assignment->id)
            );
        }

        $this->loadTaskData($this->task);
        session()->flash('success', "Requested revision for {$assignment->employee->full_name}. Task set back to In Progress.");
    }

    public function updateDifficulty(string $difficulty)
    {
        if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
            return;
        }

        $this->task->update(['difficulty' => $difficulty]);
        $this->loadTaskData($this->task);
        session()->flash('success', 'Task difficulty updated to ' . ucfirst($difficulty) . '.');
    }

    public function setClientReview(int $assignmentId, string $review, ?string $note = null)
    {
        $validReviews = ['excellent', 'successful', 'satisfactory', 'needs_improvement', 'rejected'];
        if (!in_array($review, $validReviews)) {
            return;
        }

        $assignment = TaskAssignment::where('task_id', $this->task->id)->findOrFail($assignmentId);
        $assignment->update([
            'client_review'      => $review,
            'client_review_note' => trim($note) ?: null,
            'client_reviewed_at' => now(),
        ]);

        $this->loadTaskData($this->task);
        session()->flash('success', "Client review recorded for {$assignment->employee->full_name}.");
    }

    public function deleteTask()
    {
        if ($this->task) {
            $this->task->delete();
            session()->flash('success', 'Task deleted successfully.');
            return redirect()->route('tasks.index');
        }
    }

    public function render()
    {
        return view('livewire.task-detail')->layout('layouts.app', ['title' => 'Task Details']);
    }
}
