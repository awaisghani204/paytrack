<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class DailyAttendance extends Component
{
    use WithPagination;

    public string $selectedDate;
    public string $search = '';
    public array $pendingChanges = []; // [employee_id => status]
    public bool $hasUnsavedChanges = false;

    public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
    }

    public function markStatus($employeeId, $status)
    {
        // Get the current status from DB or pending
        // If they already have this status (pending or DB), no-op
        $current = $this->pendingChanges[$employeeId] ?? null;
        if (!$current) {
            $record = Attendance::where('employee_id', $employeeId)->whereDate('date', $this->selectedDate)->first();
            $current = $record ? $record->status : null;
        }

        if ($current !== $status) {
            $this->pendingChanges[$employeeId] = $status;
            $this->hasUnsavedChanges = true;
        }
    }

    public function saveAttendance()
    {
        if (empty($this->pendingChanges)) return;

        DB::transaction(function () {
            foreach ($this->pendingChanges as $employeeId => $status) {
                // Relies on BelongsToCompany creating event
                Attendance::updateOrCreate(
                    ['employee_id' => $employeeId, 'date' => $this->selectedDate],
                    ['status' => $status]
                );
            }
        });

        $this->pendingChanges = [];
        $this->hasUnsavedChanges = false;
        session()->flash('success', 'Attendance saved successfully.');
    }

    public function cancelChanges()
    {
        $this->pendingChanges = [];
        $this->hasUnsavedChanges = false;
    }

    public function updatedSelectedDate()
    {
        // Alpine handles confirm dialogue before Livewire syncs this value.
        // If we reach here, it means the user either confirmed, or there were no unsaved changes.
        // We must reset pending changes to avoid carrying them over to the new date.
        $this->pendingChanges = [];
        $this->hasUnsavedChanges = false;
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function statusFor($employee)
    {
        if (isset($this->pendingChanges[$employee->id])) {
            return $this->pendingChanges[$employee->id];
        }

        // Attendance is eager loaded in render with the selected date filter
        $attendance = $employee->attendances->first();
        return $attendance ? $attendance->status : null;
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
            }, 'department'])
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

        // Adjust counts for pending changes
        if (!empty($this->pendingChanges)) {
            $originalStatuses = Attendance::whereDate('date', $this->selectedDate)
                ->whereIn('employee_id', array_keys($this->pendingChanges))
                ->pluck('status', 'employee_id')
                ->toArray();

            foreach ($this->pendingChanges as $empId => $newStatus) {
                // Determine if this pending change is for an active employee 
                // We assume UI only allows changes on active employees because of the query above
                if (isset($originalStatuses[$empId])) {
                    $oldStatus = $originalStatuses[$empId];
                    if (isset($counts[$oldStatus]) && $counts[$oldStatus] > 0) {
                        $counts[$oldStatus]--;
                    }
                }
                if (isset($counts[$newStatus])) {
                    $counts[$newStatus]++;
                }
            }
        }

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
            'avatarEmployees' => $avatarEmployees,
            'remainingCount' => $remainingCount,
        ]);
    }
}
