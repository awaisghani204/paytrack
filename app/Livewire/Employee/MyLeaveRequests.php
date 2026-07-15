<?php

namespace App\Livewire\Employee;

use App\Models\LeaveRequest;
use Livewire\Component;
use Livewire\WithPagination;

class MyLeaveRequests extends Component
{
    use WithPagination;

    public bool $showRequestModal = false;
    protected $listeners = ['leave-request-submitted' => 'closeModal'];

    public function closeModal()
    {
        $this->showRequestModal = false;
    }

    public function render()
    {
        $employee = auth()->user()->employee;
        
        $leaveRequests = LeaveRequest::where('employee_id', $employee->id ?? 0)
            ->latest()
            ->paginate(10);

        return view('livewire.employee.my-leave-requests', compact('leaveRequests'))
            ->layout('layouts.employee', ['title' => 'My Leave Requests']);
    }
}
