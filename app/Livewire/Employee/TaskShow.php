<?php

namespace App\Livewire\Employee;

use App\Models\TaskAssignment;
use App\Models\TaskFile;
use App\Support\NotificationService;
use App\Support\TaskFileRules;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class TaskShow extends Component
{
    use WithFileUploads;

    public TaskAssignment $assignment;
    public $files = [];
    public string $employeeNote = '';

    public function mount(TaskAssignment $assignment)
    {
        $this->assignment = $assignment->load(['task.briefFiles', 'submissionFiles']);
        
        if ($this->assignment->employee_id !== auth()->user()->employee->id) {
            abort(403);
        }
    }

    public function rules()
    {
        return array_merge([
            'employeeNote' => 'nullable|string|max:1000',
        ], TaskFileRules::rules());
    }

    public function submitWork()
    {
        if ($this->assignment->isLocked()) {
            session()->flash('error', 'This task has already been submitted.');
            return;
        }
        
        $this->validate();
        
        DB::transaction(function () {
            foreach ($this->files as $file) {
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getMimeType();
                $size = $file->getSize();

                $path = $file->store(
                    "tasks/{$this->assignment->task_id}/assignments/{$this->assignment->id}", 
                    'local'
                );
                
                TaskFile::create([
                    'company_id' => $this->assignment->company_id,
                    'task_id' => $this->assignment->task_id,
                    'task_assignment_id' => $this->assignment->id,
                    'type' => 'submission',
                    'uploaded_by' => auth()->id(),
                    'original_filename' => $originalName,
                    'stored_path' => $path,
                    'mime_type' => $mimeType,
                    'size_bytes' => $size,
                ]);
            }
            
            $this->assignment->update([
                'status' => 'submitted',
                'employee_note' => $this->employeeNote,
                'submitted_at' => now(),
            ]);
        });
        
        // Notify HR/Admin
        $employee = auth()->user()->employee;
        NotificationService::notifyAllAdminsAndHR(
            $employee->company_id,
            'task_submitted',
            'Task Submitted',
            "{$employee->full_name} submitted work for \"{$this->assignment->task->title}\".",
            route('tasks.detail', $this->assignment->task_id)
        );
        
        $this->reset(['files', 'employeeNote']);
        $this->assignment->refresh(); // Refresh relationship to show submitted files
        session()->flash('success', 'Your work has been submitted.');
    }

    public function render()
    {
        return view('livewire.employee.task-show')->layout('layouts.employee');
    }
}
