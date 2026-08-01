<?php

namespace App\Livewire\Employee;

use App\Support\AttendanceStats;
use App\Support\NotificationService;
use Livewire\Component;
use App\Models\Attendance;
use App\Models\AttendanceRequest;
use Carbon\Carbon;

class MyAttendance extends Component
{
    public string $selectedMonth;
    public bool $showRequestModal = false;
    public string $requestDate = '';
    public string $requestedCheckIn = '';
    public string $requestedCheckOut = '';
    public string $requestReason = '';

    public bool $isCheckoutDisabled = false;
    public ?string $existingCheckInTime = null;
    public ?string $existingCheckOutTime = null;

    public function mount()
    {
        if (!auth()->user()->employee) {
            abort(403, 'No employee record is linked to this account. Contact your HR administrator.');
        }

        $this->selectedMonth = now()->format('Y-m');
        $this->requestDate = now()->format('Y-m-d');
        $this->checkDateAttendanceStatus();
    }

    public function updatedRequestDate(): void
    {
        $this->checkDateAttendanceStatus();
    }

    public function openRequestModal(): void
    {
        $this->requestDate = now()->format('Y-m-d');
        $this->checkDateAttendanceStatus();
        $this->showRequestModal = true;
    }

    public function checkDateAttendanceStatus(): void
    {
        $employee = auth()->user()->employee;
        if (!$employee || !$this->requestDate) {
            return;
        }

        $requestCarbon = Carbon::parse($this->requestDate);
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $this->requestDate)
            ->first();

        $this->existingCheckInTime = $attendance?->check_in_time;
        $this->existingCheckOutTime = $attendance?->check_out_time;

        $hasCheckedIn = $attendance && (!empty($attendance->check_in_time) || in_array($attendance->status, ['present', 'late']));
        $hasCheckedOut = $attendance && !empty($attendance->check_out_time);

        // Lock check-out ONLY if employee checked in today AND current shift is still active/ongoing right now
        if ($hasCheckedIn && !$hasCheckedOut) {
            if ($requestCarbon->isToday()) {
                $employee->loadMissing('shift');
                $shiftEndTime = $employee->shift?->end_time ?? '18:00:00';
                $shiftEndCarbon = Carbon::createFromTimeString($shiftEndTime);

                if (now()->lt($shiftEndCarbon)) {
                    $this->isCheckoutDisabled = true;
                } else {
                    // Shift ended for today — unlock so employee can request missing check-out
                    $this->isCheckoutDisabled = false;
                }
            } else {
                // Past date — shift naturally completed, unlock so employee can request missing check-out for past date
                $this->isCheckoutDisabled = false;
            }
        } else {
            $this->isCheckoutDisabled = false;
        }

        if ($this->isCheckoutDisabled) {
            $this->requestedCheckOut = '';
        }
    }

    public function submitRequest()
    {
        $employee = auth()->user()->employee;
        $this->checkDateAttendanceStatus();

        if ($this->isCheckoutDisabled && !empty($this->requestedCheckOut)) {
            $this->addError('requestedCheckOut', 'Check-out request is locked while your shift is active.');
            return;
        }

        if (empty($this->requestedCheckIn) && empty($this->requestedCheckOut)) {
            $this->addError('requestedCheckIn', 'Please specify a requested Check-in time, Check-out time, or both.');
            return;
        }

        $this->validate([
            'requestDate' => 'required|date|before_or_equal:today',
            'requestedCheckIn' => 'nullable|date_format:H:i',
            'requestedCheckOut' => 'nullable|date_format:H:i',
            'requestReason' => 'required|string|max:300',
        ]);

        if (!empty($this->requestedCheckIn) && !empty($this->requestedCheckOut)) {
            $type = 'both';
        } elseif (!empty($this->requestedCheckIn)) {
            $type = 'check_in';
        } else {
            $type = 'check_out';
        }

        $attendanceRequest = AttendanceRequest::create([
            'company_id' => $employee->company_id,
            'employee_id' => $employee->id,
            'date' => $this->requestDate,
            'type' => $type,
            'requested_check_in' => $this->requestedCheckIn ?: null,
            'requested_check_out' => $this->requestedCheckOut ?: null,
            'reason' => $this->requestReason,
            'status' => 'pending',
        ]);

        NotificationService::notifyAllAdminsAndHR(
            $employee->company_id,
            'attendance_request_submitted',
            'New Attendance Request',
            "{$employee->full_name} submitted an attendance request for {$attendanceRequest->date->format('M j')}.",
            route('attendance-requests.index')
        );

        $this->showRequestModal = false;
        $this->reset(['requestedCheckIn', 'requestedCheckOut', 'requestReason']);
        $this->requestDate = now()->format('Y-m-d');
        
        session()->flash('success', 'Attendance request submitted successfully.');
    }

    public function render()
    {
        $employee = auth()->user()->employee;
        
        [$year, $month] = explode('-', $this->selectedMonth);
        
        $stats = AttendanceStats::forEmployee($employee->id, $year, $month);

        $attendanceRequests = AttendanceRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $availablePeriods = collect();
        for ($i = 0; $i < 12; $i++) {
            $d = now()->subMonths($i);
            $availablePeriods->push([
                'value' => $d->format('Y-m'),
                'label' => $d->format('F Y'),
            ]);
        }

        return view('livewire.employee.my-attendance', array_merge($stats, [
            'availablePeriods' => $availablePeriods,
            'attendanceRequests' => $attendanceRequests,
        ]))->layout('layouts.employee', ['title' => 'My Attendance']);
    }
}
