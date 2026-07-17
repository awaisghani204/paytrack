<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskFile extends Model
{
    protected $fillable = [
        'company_id', 'task_id', 'task_assignment_id', 'type', 'uploaded_by', 
        'original_filename', 'stored_path', 'mime_type', 'size_bytes'
    ];
    
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function assignment()
    {
        return $this->belongsTo(TaskAssignment::class, 'task_assignment_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    
    public function isPdfOrImage(): bool
    {
        return in_array($this->mime_type, [
            'application/pdf', 'image/png', 'image/jpeg', 'image/jpg', 'image/gif'
        ]);
    }
}
