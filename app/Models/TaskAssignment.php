<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    protected $fillable = [
        'company_id', 'task_id', 'employee_id', 'status', 'employee_note', 'submitted_at'
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }
    
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function submissionFiles()
    {
        return $this->hasMany(TaskFile::class)->where('type', 'submission');
    }
    
    public function isLocked(): bool
    {
        return $this->status === 'submitted';
    }
}
