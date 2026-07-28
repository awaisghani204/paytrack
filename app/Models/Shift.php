<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\BelongsToCompany;
use Carbon\Carbon;

class Shift extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'name',
        'start_time',
        'end_time',
        'working_hours',
    ];

    protected function casts(): array
    {
        return [
            'working_hours' => 'decimal:2',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function getFormattedStartTimeAttribute(): string
    {
        return $this->start_time ? Carbon::parse($this->start_time)->format('h:i A') : '';
    }

    public function getFormattedEndTimeAttribute(): string
    {
        return $this->end_time ? Carbon::parse($this->end_time)->format('h:i A') : '';
    }

    public function getFormattedTimingAttribute(): string
    {
        if (!$this->start_time || !$this->end_time) {
            return 'N/A';
        }
        return $this->formatted_start_time . ' - ' . $this->formatted_end_time;
    }
}
