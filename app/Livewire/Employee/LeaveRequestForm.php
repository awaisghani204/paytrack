<?php

namespace App\Livewire\Employee;

use App\Models\LeaveRequest;
use App\Support\NotificationService;
use Livewire\Component;

class LeaveRequestForm extends Component
{
    public string $startDate = '';
    public string $endDate = '';
    public string $reason = '';

    protected function rules()
    {
        return [
            'startDate' => 'required|date|after_or_equal:today',
            'endDate' => 'required|date|after_or_equal:startDate',
            'reason' => 'required|string|min:10|max:500',
        ];
    }

    public function submit()
    {
        $this->validate();
        
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            session()->flash('error', 'No employee profile linked to this account.');
            return;
        }

        $leaveRequest = LeaveRequest::create([
            'company_id' => $employee->company_id,
            'employee_id' => $employee->id,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'reason' => $this->reason,
            'status' => 'pending',
        ]);

        NotificationService::notifyAllAdminsAndHR(
            $employee->company_id,
            'leave_request_submitted',
            'New Leave Request',
            "{$employee->full_name} requested leave from {$leaveRequest->start_date->format('M j')} to {$leaveRequest->end_date->format('M j')}.",
            route('leave-requests.index')
        );

        $this->reset(['startDate', 'endDate', 'reason']);
        session()->flash('success', 'Leave request submitted. HR will review it shortly.');
        $this->dispatch('leave-request-submitted');
    }

    public function render()
    {
        return view('livewire.employee.leave-request-form');
    }
}
