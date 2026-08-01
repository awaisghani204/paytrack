<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LeaveRequest;
use App\Models\AttendanceRequest;
use Illuminate\Support\Facades\Auth;

class PendingApprovalsWidget extends Component
{
    public $activeTab = 'leaves';
    public $flashMessage = '';

    public function approveLeave($id)
    {
        $lr = LeaveRequest::where('company_id', Auth::user()->company_id)->find($id);
        if ($lr) {
            $lr->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
            $this->flashMessage = 'Leave request approved successfully.';
            $this->dispatch('leave-updated');
        }
    }

    public function rejectLeave($id)
    {
        $lr = LeaveRequest::where('company_id', Auth::user()->company_id)->find($id);
        if ($lr) {
            $lr->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
            $this->flashMessage = 'Leave request rejected.';
            $this->dispatch('leave-updated');
        }
    }

    public function approveAttendance($id)
    {
        $ar = AttendanceRequest::where('company_id', Auth::user()->company_id)->find($id);
        if ($ar) {
            $ar->approveRequest(Auth::id());
            $this->flashMessage = 'Attendance request approved and employee record updated.';
        }
    }

    public function rejectAttendance($id)
    {
        $ar = AttendanceRequest::where('company_id', Auth::user()->company_id)->find($id);
        if ($ar) {
            $ar->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
            $this->flashMessage = 'Attendance request rejected.';
        }
    }

    public function render()
    {
        $companyId = Auth::user()->company_id;

        $pendingLeaves = LeaveRequest::with(['employee.department'])
            ->where('company_id', $companyId)
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingAttendance = AttendanceRequest::with(['employee.department'])
            ->where('company_id', $companyId)
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.pending-approvals-widget', [
            'pendingLeaves' => $pendingLeaves,
            'pendingAttendance' => $pendingAttendance,
            'totalPending' => $pendingLeaves->count() + $pendingAttendance->count(),
        ]);
    }
}
