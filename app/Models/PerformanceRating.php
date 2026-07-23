<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCompany;

class PerformanceRating extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'employee_id',
        'year',
        'month',
        'hr_quality_rating',
        'hr_notes',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
