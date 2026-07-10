<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Designation;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Employee;

class EmployeeList extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showEmployeeModal = false;
    public string $modalMode = 'view';
    public ?int $selectedEmployeeId = null;
    public string $fullName = '';
    public string $employeeCode = '';
    public ?int $departmentId = null;
    public ?string $designationTitle = null;
    public string $joinDate = '';
    public string $monthlySalary = '';
    public string $phoneNumber = '';
    public string $cnicNumber = '';
    public string $email = '';
    public string $status = 'active';
    protected $paginationTheme = 'tailwind';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openEmployeeModal(int $employeeId, string $mode = 'view'): void
    {
        $employee = Employee::with(['department', 'designation'])->findOrFail($employeeId);

        $this->selectedEmployeeId = $employee->id;
        $this->modalMode = $mode === 'edit' ? 'edit' : 'view';
        $this->fullName = $employee->full_name;
        $this->employeeCode = $employee->employee_code;
        $this->departmentId = $employee->department_id;
        $this->designationTitle = $employee->designation?->title;
        $this->joinDate = $employee->join_date?->format('Y-m-d') ?? '';
        $this->monthlySalary = (string) $employee->monthly_salary;
        $this->phoneNumber = $employee->phone_number ?? '';
        $this->cnicNumber = $employee->cnic_number ?? '';
        $this->email = $employee->email ?? '';
        $this->status = $employee->status ?? 'active';
        $this->showEmployeeModal = true;
    }

    public function closeEmployeeModal(): void
    {
        $this->resetEmployeeModalState();
    }

    public function saveEmployee(): void
    {
        if (!$this->selectedEmployeeId) {
            return;
        }

        $this->validate([
            'fullName' => ['required', 'string', 'min:2'],
            'employeeCode' => ['required', 'string', Rule::unique('employees', 'employee_code')->ignore($this->selectedEmployeeId)],
            'departmentId' => ['required', 'exists:departments,id'],
            'designationTitle' => ['nullable', 'string', 'max:255'],
            'joinDate' => ['required', 'date'],
            'monthlySalary' => ['required', 'numeric', 'min:1'],
            'phoneNumber' => ['required', 'string', 'max:25'],
            'cnicNumber' => ['required', 'string', Rule::unique('employees', 'cnic_number')->ignore($this->selectedEmployeeId)],
        ]);

        $designationId = null;
        $designationTitle = trim((string) $this->designationTitle);

        if ($designationTitle !== '') {
            $designation = Designation::firstOrCreate(['title' => $designationTitle]);
            $designationId = $designation->id;
        }

        $employee = Employee::findOrFail($this->selectedEmployeeId);
        $employee->update([
            'full_name' => $this->fullName,
            'employee_code' => $this->employeeCode,
            'department_id' => $this->departmentId,
            'designation_id' => $designationId,
            'join_date' => Carbon::createFromFormat('Y-m-d', $this->joinDate),
            'monthly_salary' => $this->monthlySalary,
            'phone_number' => $this->phoneNumber,
            'cnic_number' => $this->cnicNumber,
            'email' => $this->email,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Employee updated successfully.');
        $this->resetEmployeeModalState();
        $this->resetPage();
    }

    protected function resetEmployeeModalState(): void
    {
        $this->showEmployeeModal = false;
        $this->modalMode = 'view';
        $this->selectedEmployeeId = null;
        $this->fullName = '';
        $this->employeeCode = '';
        $this->departmentId = null;
        $this->designationTitle = null;
        $this->joinDate = '';
        $this->monthlySalary = '';
        $this->phoneNumber = '';
        $this->cnicNumber = '';
        $this->email = '';
        $this->status = 'active';
    }

    public function render()
    {
        $employees = Employee::query()
            ->with(['department', 'designation'])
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
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('title')->get(),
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
