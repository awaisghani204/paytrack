<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use \App\Models\Concerns\BelongsToCompany;
    
    protected $fillable = [
        'company_id',
        'employee_id', 
        'start_date', 
        'end_date', 
        'reason', 
        'status', 
        'reviewed_by', 
        'reviewed_at', 
        'review_note'
    ];
    
    protected $casts = [
        'start_date' => 'date', 
        'end_date' => 'date', 
        'reviewed_at' => 'datetime'
    ];
    
    public function employee() { 
        return $this->belongsTo(Employee::class); 
    }
    
    public function reviewer() { 
        return $this->belongsTo(User::class, 'reviewed_by'); 
    }
    
    public function getDaysCountAttribute(): int {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}
