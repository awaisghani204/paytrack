<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonPeriod;

trait AttendanceStats
{
    /**
     * Count weekdays (Monday–Friday) between two Carbon dates, inclusive.
     */
    public static function countWeekdays(Carbon $start, Carbon $end): int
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
    public static function computeAttendanceStats($attendances, int $totalWorkingDays): array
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

    /**
     * Compute comprehensive attendance statistics and breakdown for a specific employee.
     */
    public static function forEmployee(int $employeeId, string $year, string $month): array
    {
        $startDate = Carbon::createFromDate((int)$year, (int)$month, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        $totalWorkingDays = self::countWeekdays($startDate, $endDate);

        // Keyed by 'Y-m-d' for O(1) lookup when iterating the calendar.
        $attendanceRecords = \App\Models\Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get()
            ->keyBy(fn($r) => Carbon::parse($r->date)->format('Y-m-d'));

        // Build day-by-day weekday list for the month.
        $dailyBreakdown = collect();
        foreach (CarbonPeriod::create($startDate, $endDate) as $date) {
            $key    = $date->format('Y-m-d');
            $record = $attendanceRecords->get($key);

            $dailyBreakdown->push([
                'date'      => $date->clone(),
                'status'    => $record?->status ?? null,   // null = "Not Marked"
                'check_in'  => $record?->check_in_time,
                'check_out' => $record?->check_out_time,
                'isToday'   => $date->isToday(),
                'isWeekend' => $date->isWeekend(),
            ]);
        }

        $stats = self::computeAttendanceStats($attendanceRecords, $totalWorkingDays);

        return array_merge($stats, [
            'totalWorkingDays' => $totalWorkingDays,
            'dailyBreakdown'   => $dailyBreakdown,
        ]);
    }
}
