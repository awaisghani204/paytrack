<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Employee;

class EmployeeList extends Component
{
    use WithPagination;

    public string $search = '';
    protected $paginationTheme = 'tailwind';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $employees = Employee::query()
            ->with('department')
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('full_name', 'like', '%' . $this->search . '%')
                          ->orWhere('employee_code', 'like', '%' . $this->search . '%')
                          ->orWhereHas('department', function ($subQuery) {
                              $subQuery->where('name', 'like', '%' . $this->search . '%');
                          });
                });
            })
            ->latest('join_date')
            ->paginate(5);

        return view('livewire.employee-list', [
            'employees' => $employees,
            'totalEmployees' => Employee::count(),
            'activeEmployees' => Employee::where('status', 'active')->count(),
            // TODO: replace with real aggregate queries once payroll/compliance tables exist
            'totalMonthlyPayroll' => 0,
            'payrollTrendPercent' => null,
            'complianceStatusPercent' => null,
            'pendingApprovalsCount' => 0,
        ]);
    }
}
