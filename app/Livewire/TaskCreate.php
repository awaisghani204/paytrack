<?php

namespace App\Livewire;

use App\Models\Task;
use App\Models\TaskFile;
use App\Models\TaskAssignment;
use App\Models\Employee;
use App\Support\NotificationService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use App\Support\TaskFileRules;

class TaskCreate extends Component
{
    use WithFileUploads;

    public string $title = '';
    public string $description = '';
    public string $dueDate = '';
    public string $difficulty = 'medium';
    public array $selectedEmployeeIds = [];
    public $files = [];

    public function rules()
    {
        return array_merge([
            'title' => 'required|string|min:3|max:150',
            'description' => 'nullable|string|max:2000',
            'dueDate' => 'nullable|date|after_or_equal:today',
            'difficulty' => 'required|in:easy,medium,hard',
            'selectedEmployeeIds' => 'required|array|min:1',
            'selectedEmployeeIds.*' => 'exists:employees,id',
        ], TaskFileRules::rules());
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $companyId = auth()->user()->company_id ?? 1;

            $task = Task::create([
                'company_id' => $companyId,
                'created_by' => auth()->id(),
                'title' => $this->title,
                'description' => $this->description,
                'due_date' => $this->dueDate ?: null,
                'difficulty' => $this->difficulty,
            ]);

            foreach ($this->files as $file) {
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getMimeType();
                $size = $file->getSize();
                
                $path = $file->store("tasks/{$task->id}/brief", 'local');
                
                TaskFile::create([
                    'company_id' => $companyId,
                    'task_id' => $task->id,
                    'task_assignment_id' => null,
                    'type' => 'brief',
                    'uploaded_by' => auth()->id(),
                    'original_filename' => $originalName,
                    'stored_path' => $path,
                    'mime_type' => $mimeType,
                    'size_bytes' => $size,
                ]);
            }

            foreach ($this->selectedEmployeeIds as $employeeId) {
                $assignment = TaskAssignment::create([
                    'company_id' => $companyId,
                    'task_id' => $task->id,
                    'employee_id' => $employeeId,
                ]);
                
                $employee = Employee::find($employeeId);
                if ($employee && $employee->user) {
                    NotificationService::notify(
                        $employee->user,
                        'task_assigned',
                        'New Task Assigned',
                        "You've been assigned: \"{$task->title}\"" . 
                            ($task->due_date ? " — due {$task->due_date->format('M j')}" : ''),
                        route('employee.tasks.show', $assignment->id)
                    );
                }
            }
        });

        session()->flash('success', 'Task assigned successfully.');
        return redirect()->route('tasks.index');
    }

    public function removeFile($index)
    {
        if (isset($this->files[$index])) {
            unset($this->files[$index]);
            $this->files = array_values($this->files);
        }
    }

    public function render()
    {
        $employees = Employee::where('status', 'active')->orderBy('full_name')->get();
        return view('livewire.task-create', compact('employees'));
    }
}
