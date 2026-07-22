<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use \App\Models\Concerns\BelongsToCompany;

    protected $fillable = ['company_id', 'created_by', 'title', 'description', 'due_date', 'difficulty'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function difficultyBadgeClasses(): string
    {
        return match (strtolower($this->difficulty ?? 'medium')) {
            'easy' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'hard' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }

    public function difficultyLabel(): string
    {
        return ucfirst($this->difficulty ?? 'medium');
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignments()
    {
        return $this->hasMany(TaskAssignment::class);
    }

    public function briefFiles()
    {
        return $this->hasMany(TaskFile::class)->where('type', 'brief');
    }
}
