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

        // Shared stats via AttendanceStats trait (single source of truth).
        $stats = AttendanceStats::forEmployee($this->employeeId, $year, $month);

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
            'totalWorkingDays' => $stats['totalWorkingDays'],
            'dailyBreakdown'   => $stats['dailyBreakdown'],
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
