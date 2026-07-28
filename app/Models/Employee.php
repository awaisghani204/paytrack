<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'android_id',
        'mac_address',
        'profile_photo_path',
        'phone_number',
        'cnic_number',
        'department_id',
        'designation_id',
        'shift_id',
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

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }

    public function salaryComponents(): HasMany
    {
        return $this->hasMany(EmployeeSalaryComponent::class);
    }

    public function taskAssignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class);
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (!$this->profile_photo_path) {
            return null;
        }

        return '/storage/' . ltrim($this->profile_photo_path, '/');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function performanceRatings(): HasMany
    {
        return $this->hasMany(PerformanceRating::class);
    }
}
