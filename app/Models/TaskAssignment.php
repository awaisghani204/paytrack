<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    protected $fillable = [
        'company_id', 'task_id', 'employee_id', 'status', 'employee_note', 'started_at', 'submitted_at', 'completed_at',
        'client_review', 'client_review_note', 'client_reviewed_at'
    ];

    protected function casts(): array
    {
        return [
            'started_at'         => 'datetime',
            'submitted_at'       => 'datetime',
            'completed_at'       => 'datetime',
            'client_reviewed_at' => 'datetime',
        ];
    }

    public function clientReviewLabel(): string
    {
        return match ($this->client_review) {
            'excellent'         => '⭐⭐⭐⭐⭐ Excellent',
            'successful'        => '⭐⭐⭐⭐ Successful',
            'satisfactory'      => '⭐⭐⭐ Satisfactory',
            'needs_improvement' => '⭐⭐ Needs Improvement',
            'rejected'          => '⭐ Rejected',
            default             => 'Pending Review',
        };
    }

    public function clientReviewBadgeClasses(): string
    {
        return match ($this->client_review) {
            'excellent'         => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'successful'        => 'bg-blue-50 text-blue-700 border-blue-200',
            'satisfactory'      => 'bg-amber-50 text-amber-700 border-amber-200',
            'needs_improvement' => 'bg-orange-50 text-orange-700 border-orange-200',
            'rejected'          => 'bg-rose-50 text-rose-700 border-rose-200',
            default             => 'bg-gray-50 text-gray-500 border-gray-200',
        };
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
        return in_array($this->status, ['in_review', 'completed']);
    }

    public function isNotStarted(): bool
    {
        return $this->status === 'not_started' || $this->status === 'assigned';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isInReview(): bool
    {
        return $this->status === 'in_review' || $this->status === 'submitted';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'in_progress' => 'In Progress',
            'in_review', 'submitted' => 'In Review',
            'completed'   => 'Completed',
            default        => 'Not Started',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'in_progress' => 'bg-blue-100 text-blue-800 border-blue-200',
            'in_review', 'submitted' => 'bg-amber-100 text-amber-800 border-amber-200',
            'completed'   => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            default        => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
