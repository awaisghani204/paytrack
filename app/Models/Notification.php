<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'company_id', 
        'user_id', 
        'type', 
        'title', 
        'message', 
        'link', 
        'read_at'
    ];
    
    protected $casts = [
        'read_at' => 'datetime'
    ];
    
    // Intentionally NOT using BelongsToCompany's auto-scoping trait 
    // here — notifications are scoped by user_id (the specific 
    // recipient), not broadly by company.
    
    public function user() { 
        return $this->belongsTo(User::class); 
    }
    
    public function markAsRead(): void {
        if (!$this->read_at) { 
            $this->update(['read_at' => now()]); 
        }
    }
}
