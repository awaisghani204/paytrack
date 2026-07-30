<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class DailyAttendance extends Component
{
    use WithPagination;

    public string $selectedDate;
    public string $search = '';
    public bool $showEditModal = false;
    public ?int $editingEmployeeId = null;
    public string $editingEmployeeName = '';
    public string $editingEmployeeCode = '';
    public string $editingEmployeeDepartment = '';
    public string $editingEmployeeDesignation = '';
    public string $editingEmployeeJoinDate = '';
    public ?string $editingStatus = null;
    public ?string $editingCheckInTime = null;
    public ?string $editingCheckOutTime = null;

    public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
    }

    public function openEditModal(int $employeeId): void
    {
        $employee = Employee::with(['department', 'designation'])->findOrFail($employeeId);
        $record = Attendance::where('employee_id', $employeeId)->whereDate('date', $this->selectedDate)->first();

        $this->editingEmployeeId = $employee->id;
        $this->editingEmployeeName = $employee->full_name;
        $this->editingEmployeeCode = $employee->employee_code;
        $this->editingEmployeeDepartment = $employee->department?->name ?? 'Unknown';
        $this->editingEmployeeDesignation = $employee->designation?->title ?? '—';
        $this->editingEmployeeJoinDate = $employee->join_date?->format('M j, Y') ?? '—';
        $this->editingStatus = $record?->status;
        $this->editingCheckInTime = $record?->check_in_time
            ? Carbon::parse($record->check_in_time)->format('H:i')
            : (($record && in_array($record->status, ['present', 'late'], true))
                ? Carbon::parse($record->created_at)->format('H:i')
                : null);
        $this->editingCheckOutTime = $record?->check_out_time
            ? Carbon::parse($record->check_out_time)->format('H:i')
            : null;

        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->resetEditState();
    }

    public function updatedEditingStatus($value): void
    {
        if (in_array($value, ['present', 'late'], true) && empty($this->editingCheckInTime)) {
            $this->editingCheckInTime = now()->format('H:i');
        }

        if (in_array($value, ['absent', 'on_leave'], true)) {
            $this->editingCheckInTime = null;
            $this->editingCheckOutTime = null;
        }
    }

    public function updateAttendance(): void
    {
        $this->validate([
            'editingStatus' => ['required', 'in:present,absent,late,on_leave'],
            'editingCheckInTime' => ['nullable', 'date_format:H:i'],
            'editingCheckOutTime' => ['nullable', 'date_format:H:i'],
        ]);

        if (!$this->editingEmployeeId) {
            return;
        }

        $employee = Employee::with('shift')->find($this->editingEmployeeId);
        $status = $this->editingStatus;
        $checkInTime = in_array($status, ['present', 'late'], true)
            ? ($this->editingCheckInTime ?: now()->format('H:i'))
            : null;
        $checkOutTime = in_array($status, ['present', 'late'], true)
            ? $this->editingCheckOutTime
            : null;

        // Auto-calculate late vs present based on employee shift if check-in time is set
        if (in_array($status, ['present', 'late'], true) && $checkInTime && $employee) {
            $shiftStartTime = $employee->shift?->start_time ?? '09:00:00';
            $inTime = Carbon::createFromTimeString($checkInTime);
            $shiftStart = Carbon::createFromTimeString($shiftStartTime);

            if ($inTime->greaterThan($shiftStart)) {
                $status = 'late';
            } else {
                $status = 'present';
            }
        }

        DB::transaction(function () use ($status, $checkInTime, $checkOutTime) {
            Attendance::updateOrCreate(
                ['employee_id' => $this->editingEmployeeId, 'date' => $this->selectedDate],
                [
                    'status' => $status,
                    'check_in_time' => in_array($status, ['present', 'late'], true) ? $checkInTime : null,
                    'check_out_time' => in_array($status, ['present', 'late'], true) ? $checkOutTime : null,
                ]
            );
        });

        $this->resetEditState();
        session()->flash('success', 'Attendance updated successfully.');
        $this->resetPage();
    }

    protected function resetEditState(): void
    {
        $this->showEditModal = false;
        $this->editingEmployeeId = null;
        $this->editingEmployeeName = '';
        $this->editingEmployeeCode = '';
        $this->editingEmployeeDepartment = '';
        $this->editingEmployeeDesignation = '';
        $this->editingEmployeeJoinDate = '';
        $this->editingStatus = null;
        $this->editingCheckInTime = null;
        $this->editingCheckOutTime = null;
    }

    public function statusDetailsFor($employee): array
    {
        $attendance = $employee->attendances->first();
        $status = $attendance?->status;

        return match ($status) {
            'present' => ['label' => 'Present', 'class' => 'bg-green-50 text-green-700 ring-green-100'],
            'absent' => ['label' => 'Absent', 'class' => 'bg-red-50 text-red-700 ring-red-100'],
            'late' => ['label' => 'Late', 'class' => 'bg-gray-100 text-gray-800 ring-gray-200'],
            'on_leave' => ['label' => 'Leave', 'class' => 'bg-amber-50 text-amber-700 ring-amber-100'],
            default => ['label' => '—', 'class' => 'bg-gray-50 text-gray-400 ring-gray-200'],
        };
    }

    public function checkInTimeFor($employee): ?string
    {
        $attendance = $employee->attendances->first();

        if (!$attendance || !in_array($attendance->status, ['present', 'late'], true)) {
            return null;
        }

        $time = $attendance->check_in_time
            ? Carbon::parse($attendance->check_in_time)
            : Carbon::parse($attendance->created_at);

        return $time->format('h:i A');
    }

    public function checkOutTimeFor($employee): ?string
    {
        $attendance = $employee->attendances->first();

        if (!$attendance || !in_array($attendance->status, ['present', 'late'], true) || !$attendance->check_out_time) {
            return null;
        }

        return Carbon::parse($attendance->check_out_time)->format('h:i A');
    }

    public function updatedSelectedDate()
    {
        $this->resetEditState();
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Main Employee Query (Paginated)
        $employees = Employee::query()
            ->where('status', 'active')
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('full_name', 'like', '%' . $this->search . '%')
                        ->orWhere('employee_code', 'like', '%' . $this->search . '%')
                        ->orWhereHas('department', function ($dq) {
                            $dq->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->with(['attendances' => function ($q) {
                $q->whereDate('date', $this->selectedDate);
            }, 'department', 'designation'])
            ->orderBy('full_name')
            ->paginate(10);

        $totalActiveEmployees = Employee::where('status', 'active')->count();

        // Compute Counts using efficient DB queries
        $dbCounts = Attendance::whereDate('date', $this->selectedDate)
            ->whereHas('employee', fn($q) => $q->where('status', 'active'))
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $counts = [
            'present' => $dbCounts['present'] ?? 0,
            'absent' => $dbCounts['absent'] ?? 0,
            'late' => $dbCounts['late'] ?? 0,
            'on_leave' => $dbCounts['on_leave'] ?? 0,
        ];

        // Generate a small array of avatars for the decorative UI component
        $avatarEmployees = Employee::where('status', 'active')
            ->limit(4)
            ->get();
        $remainingCount = max(0, $totalActiveEmployees - 4);

        return view('livewire.daily-attendance', [
            'employees' => $employees,
            'totalActiveEmployees' => $totalActiveEmployees,
            'presentCount' => $counts['present'],
            'absentCount' => $counts['absent'],
            'lateCount' => $counts['late'],
            'leaveCount' => $counts['on_leave'],
            'avatarEmployees' => $avatarEmployees,
            'remainingCount' => $remainingCount,
        ]);
    }
}
