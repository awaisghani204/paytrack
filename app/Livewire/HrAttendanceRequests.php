<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AttendanceRequest;
use App\Support\NotificationService;
use Livewire\WithPagination;

class HrAttendanceRequests extends Component
{
    use WithPagination;

    public $statusFilter = '';

    public bool $showRejectModal = false;
    public ?int $rejectingRequestId = null;
    public string $rejectReason = '';

    public function approve($id)
    {
        $request = AttendanceRequest::findOrFail($id);
        
        // Approve request and automatically update employee's attendance record
        $request->approveRequest(auth()->id());

        if ($request->employee->user) {
            NotificationService::notify(
                $request->employee->user,
                'attendance_request_approved',
                'Attendance Request Approved',
                "Your attendance request for {$request->date->format('M j')} was approved and your attendance record has been updated.",
                route('employee.attendance')
            );
        }
        session()->flash('success', 'Request approved and attendance record updated successfully.');
    }

    public function openRejectModal($id)
    {
        $this->rejectingRequestId = $id;
        $this->rejectReason = '';
        $this->showRejectModal = true;
    }

    public function confirmReject()
    {
        $this->validate([
            'rejectReason' => 'nullable|string|max:300',
        ]);

        $request = AttendanceRequest::findOrFail($this->rejectingRequestId);
        $request->update([
            'status' => 'rejected',
            'review_note' => $this->rejectReason ?: null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);
        
        if ($request->employee->user) {
            NotificationService::notify(
                $request->employee->user,
                'attendance_request_rejected',
                'Attendance Request Rejected',
                "Your attendance request for {$request->date->format('M j')} was rejected." . ($this->rejectReason ? " Reason: {$this->rejectReason}" : ''),
                route('employee.attendance')
            );
        }
        
        $this->showRejectModal = false;
        $this->rejectingRequestId = null;
        $this->rejectReason = '';
        
        session()->flash('success', 'Request rejected.');
    }

    public function render()
    {
        $companyId = auth()->user()->company_id;

        $query = AttendanceRequest::where('company_id', $companyId)
            ->with(['employee.user', 'reviewer']);

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('livewire.hr-attendance-requests', [
            'requests' => $requests,
        ])->layout('layouts.app', ['title' => 'Attendance Requests']);
    }
}
