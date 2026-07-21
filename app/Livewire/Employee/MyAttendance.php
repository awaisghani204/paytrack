<?php

namespace App\Livewire\Employee;

use App\Support\AttendanceStats;
use App\Support\NotificationService;
use Livewire\Component;

class MyAttendance extends Component
{
    public string $selectedMonth;
    public bool $showRequestModal = false;
    public string $requestDate = '';
    public string $requestType = '';
    public string $requestReason = '';

    protected $rules = [
        'requestDate' => 'required|date|before_or_equal:today',
        'requestType' => 'required|in:missed_checkin,wrong_status,other',
        'requestReason' => 'required|string|max:300',
    ];

    public function mount()
    {
        if (!auth()->user()->employee) {
            abort(403, 'No employee record is linked to this account. Contact your HR administrator.');
        }

        $this->selectedMonth = now()->format('Y-m');
        $this->requestDate = now()->format('Y-m-d');
    }

    public function updatedSelectedMonth(): void
    {
        // Triggers re-render
    }

    public function submitRequest()
    {
        $this->validate();

        $employee = auth()->user()->employee;

        $attendanceRequest = \App\Models\AttendanceRequest::create([
            'company_id' => $employee->company_id,
            'employee_id' => $employee->id,
            'date' => $this->requestDate,
            'type' => $this->requestType,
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
        $this->reset(['requestType', 'requestReason']);
        $this->requestDate = now()->format('Y-m-d');
        
        session()->flash('success', 'Attendance request submitted successfully.');
    }

    public function render()
    {
        $employee = auth()->user()->employee;
        
        [$year, $month] = explode('-', $this->selectedMonth);
        
        $stats = AttendanceStats::forEmployee($employee->id, $year, $month);

        // Fetch requests
        $attendanceRequests = \App\Models\AttendanceRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Build period selector (last 12 months)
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
