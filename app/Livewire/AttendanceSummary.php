<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Department;
use App\Support\AttendanceStats;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Livewire\Component;
use Livewire\WithPagination;

class AttendanceSummary extends Component
{
    use WithPagination, AttendanceStats;

    public string $selectedMonth;
    public string $search = '';
    public ?string $departmentFilter = null;
    public ?int $selectedEmployeeId = null;

    public function mount()
    {
        $this->selectedMonth = now()->format('Y-m');
    }

    public function updatedSelectedMonth()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedDepartmentFilter()
    {
        $this->resetPage();
    }

    /**
     * Compute per-employee attendance stats for the given month.
     * Delegates to the shared AttendanceStats trait.
     */
    public function computeStats(Employee $employee, int $totalWorkingDays): array
    {
        $stats = $this->computeAttendanceStats($employee->attendances, $totalWorkingDays);
        // Remap keys for backward compat with the Blade template
        return [
            'present'        => $stats['presentCount'],
            'absent'         => $stats['absentCount'],
            'late'           => $stats['lateCount'],
            'onLeave'        => $stats['onLeaveCount'],
            'attendanceRate' => $stats['attendanceRate'],
            'statusLabel'    => $stats['statusLabel'],
            'statusColor'    => $stats['statusColor'],
        ];
    }

    /**
     * Export attendance summary as a CSV download.
     */
    public function exportSummary()
    {
        [$year, $month] = explode('-', $this->selectedMonth);
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $totalWorkingDays = $this->countWeekdays($startDate, $endDate);

        return response()->streamDownload(function () use ($startDate, $endDate, $totalWorkingDays) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Name', 'Employee ID', 'Department', 'Total Days',
                'Present', 'Absent', 'Late', 'Attendance Rate', 'Status',
            ]);

            Employee::query()
                ->where('status', 'active')
                ->when($this->search, fn($q) => $q->where('full_name', 'like', '%' . $this->search . '%'))
                ->when($this->departmentFilter, fn($q) => $q->where('department_id', $this->departmentFilter))
                ->with([
                    'department',
                    'attendances' => fn($q) => $q->whereBetween('date', [$startDate, $endDate]),
                ])
                ->orderBy('full_name')
                ->chunk(100, function ($employees) use ($handle, $totalWorkingDays) {
                    foreach ($employees as $employee) {
                        $stats = $this->computeStats($employee, $totalWorkingDays);
                        fputcsv($handle, [
                            $employee->full_name,
                            $employee->employee_code,
                            $employee->department?->name ?? '—',
                            $totalWorkingDays,
                            $stats['present'],
                            $stats['absent'],
                            $stats['late'],
                            $stats['attendanceRate'] . '%',
                            $stats['statusLabel'],
                        ]);
                    }
                });

            fclose($handle);
        }, "attendance-summary-{$this->selectedMonth}.csv");
    }

    // countWeekdays() is provided by the AttendanceStats trait.

    /**
     * Open the slide-over panel for a specific employee.
     */
    public function viewEmployeeDetail(int $employeeId): void
    {
        $this->selectedEmployeeId = $employeeId;
        $this->dispatch('open-employee-detail');
    }

    /**
     * Close the slide-over/detail view.
     */
    public function closeDetail(): void
    {
        $this->selectedEmployeeId = null;
    }

    /**
     * Build the daily breakdown + stats for the selected employee (slide-over panel).
     */
    private function getEmployeeDetailData(): ?array
    {
        if (!$this->selectedEmployeeId) {
            return null;
        }

        $employee = Employee::with(['department', 'designation'])
            ->find($this->selectedEmployeeId);

        if (!$employee) {
            return null;
        }

        [$year, $month] = explode('-', $this->selectedMonth);
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();
        $totalWorkingDays = $this->countWeekdays($startDate, $endDate);

        $attendanceRecords = Attendance::where('employee_id', $this->selectedEmployeeId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get()
            ->keyBy(fn($r) => Carbon::parse($r->date)->format('Y-m-d'));

        // Build weekday-by-weekday breakdown
        $dailyBreakdown = collect();
        foreach (CarbonPeriod::create($startDate, $endDate) as $date) {
            if ($date->isWeekend()) continue;

            $key    = $date->format('Y-m-d');
            $record = $attendanceRecords->get($key);

            $dailyBreakdown->push([
                'date'    => $date->clone(),
                'status'  => $record?->status ?? null,
                'isToday' => $date->isToday(),
            ]);
        }

        $stats = $this->computeAttendanceStats($attendanceRecords, $totalWorkingDays);

        return [
            'employee'         => $employee,
            'totalWorkingDays' => $totalWorkingDays,
            'dailyBreakdown'   => $dailyBreakdown,
            'stats'            => $stats,
        ];
    }

    public function render()
    {
        [$year, $month] = explode('-', $this->selectedMonth);
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $totalWorkingDays = $this->countWeekdays($startDate, $endDate);

        // --- Paginated employee query ---
        $employees = Employee::query()
            ->where('status', 'active')
            ->when($this->search, fn($q) => $q->where('full_name', 'like', '%' . $this->search . '%'))
            ->when($this->departmentFilter, fn($q) => $q->where('department_id', $this->departmentFilter))
            ->with([
                'department', 'designation',
                'attendances' => fn($q) => $q->whereBetween('date', [$startDate, $endDate]),
            ])
            ->orderBy('full_name')
            ->paginate(4);

        // --- Top stat cards (DB-level aggregates) ---

        // Get all active employee IDs for scoping (respecting filters)
        $activeEmployeeIds = Employee::query()
            ->where('status', 'active')
            ->when($this->search, fn($q) => $q->where('full_name', 'like', '%' . $this->search . '%'))
            ->when($this->departmentFilter, fn($q) => $q->where('department_id', $this->departmentFilter))
            ->pluck('id');

        // Late arrivals count
        $lateArrivals = Attendance::whereIn('employee_id', $activeEmployeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 'late')
            ->count();

        // Unplanned absences (excludes 'on_leave' — that's planned)
        $unplannedAbsences = Attendance::whereIn('employee_id', $activeEmployeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 'absent')
            ->count();

        // Overall presence: average attendance rate across all active employees
        $totalEmployees = $activeEmployeeIds->count();
        if ($totalEmployees > 0 && $totalWorkingDays > 0) {
            $totalPresentAndLate = Attendance::whereIn('employee_id', $activeEmployeeIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('status', ['present', 'late'])
                ->count();
            $overallPresence = round(($totalPresentAndLate / ($totalEmployees * $totalWorkingDays)) * 100, 1);
        } else {
            $overallPresence = 0;
        }

        // Avg work hours — only for records with BOTH check_in_time and check_out_time
        // TODO: Capturing real check_in/check_out times on the Daily Attendance page is a
        // future enhancement that would make this metric meaningful — not built in this task.
        $avgWorkHoursRaw = Attendance::whereIn('employee_id', $activeEmployeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->whereNotNull('check_in_time')
            ->whereNotNull('check_out_time')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, check_in_time, check_out_time)) as avg_minutes')
            ->value('avg_minutes');

        $avgWorkHours = $avgWorkHoursRaw ? round($avgWorkHoursRaw / 60, 1) : null;

        // --- Weekly attendance trend ---
        $weeklyTrend = $this->computeWeeklyTrend($activeEmployeeIds, $startDate, $endDate);

        // --- Departments for filter ---
        $departments = Department::orderBy('name')->get();

        // --- Available periods (last 12 months) ---
        $availablePeriods = collect();
        for ($i = 0; $i < 12; $i++) {
            $date = now()->subMonths($i);
            $availablePeriods->push([
                'value' => $date->format('Y-m'),
                'label' => $date->format('F Y'),
            ]);
        }

        // --- Slide-over detail data (only computed when panel is open) ---
        $employeeDetail = $this->getEmployeeDetailData();

        return view('livewire.attendance-summary', [
            'employees' => $employees,
            'totalWorkingDays' => $totalWorkingDays,
            'overallPresence' => $overallPresence,
            'lateArrivals' => $lateArrivals,
            'unplannedAbsences' => $unplannedAbsences,
            'avgWorkHours' => $avgWorkHours,
            'weeklyTrend' => $weeklyTrend,
            'departments' => $departments,
            'availablePeriods' => $availablePeriods,
            'employeeDetail' => $employeeDetail,
        ]);
    }

    /**
     * Compute weekly attendance trend data for the bar chart.
     * Returns present/absent counts aggregated by day-of-week (Mon–Sun).
     */
    private function computeWeeklyTrend($employeeIds, Carbon $startDate, Carbon $endDate): array
    {
        $dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        // MySQL DAYOFWEEK: 1=Sun, 2=Mon, ..., 7=Sat
        // We map to: Mon=2, Tue=3, Wed=4, Thu=5, Fri=6, Sat=7, Sun=1
        $rawData = Attendance::whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('DAYOFWEEK(date) as dow, status, COUNT(*) as cnt')
            ->groupBy('dow', 'status')
            ->get();

        // Build a lookup: dow => ['present' => X, 'absent' => Y]
        $lookup = [];
        foreach ($rawData as $row) {
            $dow = (int) $row->dow;
            if (!isset($lookup[$dow])) {
                $lookup[$dow] = ['present' => 0, 'absent' => 0, 'hasData' => true];
            }
            if (in_array($row->status, ['present', 'late'])) {
                $lookup[$dow]['present'] += $row->cnt;
            } elseif ($row->status === 'absent') {
                $lookup[$dow]['absent'] += $row->cnt;
            }
        }

        // Map MySQL dow to our Mon–Sun order
        // MySQL: Sun=1, Mon=2, Tue=3, Wed=4, Thu=5, Fri=6, Sat=7
        $mysqlDowMap = [2, 3, 4, 5, 6, 7, 1]; // Mon through Sun

        $result = [];
        foreach ($mysqlDowMap as $i => $dow) {
            $result[] = [
                'day' => $dayNames[$i],
                'present' => $lookup[$dow]['present'] ?? 0,
                'absent' => $lookup[$dow]['absent'] ?? 0,
                'hasData' => isset($lookup[$dow]),
            ];
        }

        return $result;
    }
}
