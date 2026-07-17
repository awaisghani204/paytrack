<?php

namespace App\Livewire\Employee;

use App\Models\Payslip;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class MyPayslips extends Component
{
    use WithPagination;

    public function mount()
    {
        if (!auth()->user()->employee) {
            abort(403, 'No employee record is linked to this account. Contact your HR administrator.');
        }
    }


    public function render()
    {
        $employee = auth()->user()->employee;
        
        $payslips = Payslip::where('employee_id', $employee->id)
            ->with('payrollRun')
            ->orderByDesc('created_at')
            ->paginate(6);

        return view('livewire.employee.my-payslips', [
            'payslips' => $payslips
        ])->layout('layouts.employee', ['title' => 'My Payslips']);
    }
}
