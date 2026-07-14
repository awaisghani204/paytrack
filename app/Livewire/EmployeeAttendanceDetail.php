<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\Employee;
use App\Support\AttendanceStats;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Livewire\Component;

class EmployeeAttendanceDetail extends Component
{
    use AttendanceStats;

    public int $employeeId;
    public string $selectedMonth;

    public function mount(int $employeeId): void
    {
        // findOrFail respects the BelongsToCompany global scope — throws
        // a 404 (ModelNotFoundException) if the employee belongs to a
        // different tenant, preventing cross-tenant data leaks.
        Employee::findOrFail($employeeId);

        $this->employeeId    = $employeeId;
        $this->selectedMonth = now()->format('Y-m');
    }

    public function updatedSelectedMonth(): void
    {
        // Intentionally empty — Livewire re-renders automatically.
    }

    public function render()
    {
        $employee = Employee::with(['department', 'designation'])
            ->findOrFail($this->employeeId);

        [$year, $month] = explode('-', $this->selectedMonth);
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        $totalWorkingDays = $this->countWeekdays($startDate, $endDate);

        // Keyed by 'Y-m-d' for O(1) lookup when iterating the calendar.
        $attendanceRecords = Attendance::where('employee_id', $this->employeeId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get()
            ->keyBy(fn($r) => Carbon::parse($r->date)->format('Y-m-d'));

        // Build day-by-day weekday list for the month.
        $dailyBreakdown = collect();
        foreach (CarbonPeriod::create($startDate, $endDate) as $date) {
            if ($date->isWeekend()) {
                continue;
            }

            $key    = $date->format('Y-m-d');
            $record = $attendanceRecords->get($key);

            $dailyBreakdown->push([
                'date'      => $date->clone(),
                'status'    => $record?->status ?? null,   // null = "Not Marked"
                'check_in'  => $record?->check_in_time,
                'check_out' => $record?->check_out_time,
                'isToday'   => $date->isToday(),
            ]);
        }

        // Shared stats via AttendanceStats trait (single source of truth).
        $stats = $this->computeAttendanceStats($attendanceRecords, $totalWorkingDays);

        // Build period selector (last 12 months).
        $availablePeriods = collect();
        for ($i = 0; $i < 12; $i++) {
            $d = now()->subMonths($i);
            $availablePeriods->push([
                'value' => $d->format('Y-m'),
                'label' => $d->format('F Y'),
            ]);
        }

        return view('livewire.employee-attendance-detail', [
            'employee'         => $employee,
            'totalWorkingDays' => $totalWorkingDays,
            'dailyBreakdown'   => $dailyBreakdown,
            'availablePeriods' => $availablePeriods,
            'presentCount'     => $stats['presentCount'],
            'absentCount'      => $stats['absentCount'],
            'lateCount'        => $stats['lateCount'],
            'onLeaveCount'     => $stats['onLeaveCount'],
            'attendanceRate'   => $stats['attendanceRate'],
            'statusLabel'      => $stats['statusLabel'],
            'statusColor'      => $stats['statusColor'],
        ]);
    }
}
