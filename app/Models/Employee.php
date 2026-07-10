<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\BelongsToCompany;

class Employee extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'employee_code',
        'full_name',
        'email',
        'phone_number',
        'cnic_number',
        'department_id',
        'monthly_salary',
        'join_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'cnic_number' => 'encrypted',
            'monthly_salary' => 'decimal:2',
            'join_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function payslips(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payslip::class);
    }
}
