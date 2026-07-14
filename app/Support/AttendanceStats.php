<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonPeriod;

trait AttendanceStats
{
    /**
     * Count weekdays (Monday–Friday) between two Carbon dates, inclusive.
     */
    protected function countWeekdays(Carbon $start, Carbon $end): int
    {
        $count = 0;
        foreach (CarbonPeriod::create($start, $end) as $date) {
            if ($date->isWeekday()) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Compute attendance statistics for a set of attendance records
     * (an Eloquent Collection already filtered to the desired period).
     *
     * Returns an array with:
     *   presentCount, absentCount, lateCount, onLeaveCount,
     *   attendanceRate (0–100 int), statusLabel, statusColor
     */
    protected function computeAttendanceStats($attendances, int $totalWorkingDays): array
    {
        $presentCount  = $attendances->where('status', 'present')->count();
        $absentCount   = $attendances->where('status', 'absent')->count();
        $lateCount     = $attendances->where('status', 'late')->count();
        $onLeaveCount  = $attendances->where('status', 'on_leave')->count();

        $attendanceRate = $totalWorkingDays > 0
            ? round(($presentCount + $lateCount) / $totalWorkingDays * 100)
            : 0;

        if ($totalWorkingDays === 0 || ($presentCount + $lateCount) === 0) {
            $statusLabel = 'No Data';
            $statusColor = 'gray';
        } elseif ($attendanceRate >= 95) {
            $statusLabel = 'Perfect';
            $statusColor = 'green';
        } elseif ($attendanceRate >= 85) {
            $statusLabel = 'Consistent';
            $statusColor = 'green';
        } else {
            $statusLabel = 'Needs Attention';
            $statusColor = 'gray';
        }

        return compact(
            'presentCount', 'absentCount', 'lateCount', 'onLeaveCount',
            'attendanceRate', 'statusLabel', 'statusColor'
        );
    }
}
