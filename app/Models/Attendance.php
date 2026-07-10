<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\BelongsToCompany;

class Attendance extends Model
{
    use BelongsToCompany;

    protected $fillable = ['company_id', 'employee_id', 'date', 'check_in_time', 'check_out_time', 'status'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
