<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use \App\Models\Concerns\BelongsToCompany;

    protected $fillable = ['company_id', 'created_by', 'title', 'description', 'due_date'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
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
