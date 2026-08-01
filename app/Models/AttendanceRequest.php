<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\BelongsToCompany;

class AttendanceRequest extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'employee_id',
        'date',
        'type', // 'check_in', 'check_out', 'both', 'missed_checkin', 'wrong_status', 'other'
        'requested_check_in',
        'requested_check_out',
        'reason',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_note',
    ];

    protected $casts = [
        'date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Approve the attendance request and automatically sync/update the employee's attendance record.
     */
    public function approveRequest(?int $reviewerId = null): void
    {
        $this->update([
            'status' => 'approved',
            'reviewed_by' => $reviewerId ?? auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Find or create Attendance for this employee on this date
        $attendance = Attendance::firstOrNew([
            'company_id' => $this->company_id,
            'employee_id' => $this->employee_id,
            'date' => $this->date->toDateString(),
        ]);

        if ($this->requested_check_in) {
            $attendance->check_in_time = $this->requested_check_in;
        }

        if ($this->requested_check_out) {
            $attendance->check_out_time = $this->requested_check_out;
        }

        // Default verification method if new
        if (!$attendance->exists) {
            $attendance->verification_method = 'manual_request';
        }

        // Set status to present or late depending on check-in time / shift
        $attendance->status = $attendance->status === 'on_leave' ? 'on_leave' : 'present';

        $attendance->save();
    }
}