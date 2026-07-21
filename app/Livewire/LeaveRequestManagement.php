<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Support\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;

class LeaveRequestManagement extends Component
{
    use WithPagination;

    public string $statusFilter = 'pending';
    public $rejectingId = null;
    public $rejectNote = '';

    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        
        $leaveRequest->update([
            'status' => 'approved', 
            'reviewed_by' => auth()->id(), 
            'reviewed_at' => now(),
        ]);
        
        // Notify the employee, IF they have portal access
        if ($leaveRequest->employee->user) {
            NotificationService::notify(
                $leaveRequest->employee->user,
                'leave_request_approved',
                'Leave Request Approved',
                "Your leave request for {$leaveRequest->start_date->format('M j')} - {$leaveRequest->end_date->format('M j')} was approved.",
                route('employee.leave-requests')
            );
        }
        
        // Mark the corresponding attendance days as 'on_leave'
        $period = \Carbon\CarbonPeriod::create($leaveRequest->start_date, $leaveRequest->end_date);
        
        foreach ($period as $date) {
            if ($date->isWeekday()) {
                Attendance::updateOrCreate(
                    ['employee_id' => $leaveRequest->employee_id, 'date' => $date->format('Y-m-d')],
                    ['status' => 'on_leave']
                );
            }
        }
        
        session()->flash('success', 'Leave request approved.');
    }

    public function openRejectModal($id)
    {
        $this->rejectingId = $id;
        $this->rejectNote = '';
    }

    public function closeRejectModal()
    {
        $this->rejectingId = null;
        $this->rejectNote = '';
    }

    public function confirmReject()
    {
        if (!$this->rejectingId) return;

        $this->validate([
            'rejectNote' => 'nullable|string|max:300',
        ]);

        $leaveRequest = LeaveRequest::findOrFail($this->rejectingId);
        
        $leaveRequest->update([
            'status' => 'rejected', 
            'reviewed_by' => auth()->id(), 
            'reviewed_at' => now(), 
            'review_note' => $this->rejectNote,
        ]);
        
        if ($leaveRequest->employee->user) {
            NotificationService::notify(
                $leaveRequest->employee->user,
                'leave_request_rejected',
                'Leave Request Rejected',
                "Your leave request for {$leaveRequest->start_date->format('M j')} - {$leaveRequest->end_date->format('M j')} was rejected." . ($this->rejectNote ? " Reason: {$this->rejectNote}" : ''),
                route('employee.leave-requests')
            );
        }
        
        $this->closeRejectModal();
        session()->flash('success', 'Leave request rejected.');
    }

    public function render()
    {
        $leaveRequests = LeaveRequest::with('employee')
            ->where('status', $this->statusFilter)
            ->latest()
            ->paginate(10);

        return view('leave-requests.index', compact('leaveRequests'))->layout('layouts.app', ['title' => 'Leave Requests']);
    }
}
