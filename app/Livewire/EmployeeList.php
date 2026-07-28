<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\User;
use App\Mail\EmployeeInviteMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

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
    public string $androidId = '';
    public ?int $shiftId = null;
    public string $status = 'active';
    protected $paginationTheme = 'tailwind';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openEmployeeModal(int $employeeId, string $mode = 'view'): void
    {
        $employee = Employee::with(['department', 'designation', 'shift'])->findOrFail($employeeId);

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
        $this->androidId = $employee->android_id ?? '';
        $this->shiftId = $employee->shift_id;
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
            'employeeCode' => ['required', 'string', Rule::unique('employees', 'employee_code')->where('company_id', auth()->user()->company_id)->ignore($this->selectedEmployeeId)],
            'departmentId' => ['required', 'exists:departments,id'],
            'designationTitle' => ['nullable', 'string', 'max:255'],
            'joinDate' => ['required', 'date'],
            'monthlySalary' => ['required', 'numeric', 'min:1'],
            'phoneNumber' => ['required', 'string', 'max:25'],
            'cnicNumber' => ['required', 'string', Rule::unique('employees', 'cnic_number')->where('company_id', auth()->user()->company_id)->ignore($this->selectedEmployeeId)],
            'androidId' => ['nullable', 'string', 'max:64'],
            'shiftId' => ['nullable', 'exists:shifts,id'],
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
            'android_id' => !empty($this->androidId) ? trim($this->androidId) : null,
            'shift_id' => $this->shiftId,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Employee updated successfully.');
        $this->resetEmployeeModalState();
        $this->resetPage();
    }

    /**
     * Invite an employee to the portal by creating a User account and sending
     * a signed invite email. Also handles resending for pending invites.
     */
    public function inviteEmployee(int $employeeId): void
    {
        $employee = Employee::findOrFail($employeeId);

        // If user already exists and is activated, block re-invite
        if ($employee->user && $employee->user->activated_at) {
            session()->flash('error', 'This employee already has portal access.');
            return;
        }

        DB::transaction(function () use ($employee) {
            // If the user already exists (pending invite), resend with a fresh signed URL
            $user = $employee->user;

            if (!$user) {
                $user = User::create([
                    'company_id' => $employee->company_id,
                    'employee_id' => $employee->id,
                    'name' => $employee->full_name,
                    'email' => $employee->email,
                    'password' => Hash::make(Str::random(32)),
                    'invited_at' => now(),
                ]);
                $user->assignRole('employee');
            } else {
                // Update invited_at timestamp for resend tracking
                $user->update(['invited_at' => now()]);
            }

            $signedUrl = URL::temporarySignedRoute(
                'invite.accept',
                now()->addHours(48),
                ['user' => $user->id]
            );

            Mail::to($employee->email)->send(
                new EmployeeInviteMail($employee, $signedUrl)
            );
        });

        session()->flash('success', "Invite sent to {$employee->full_name}.");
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
        $this->androidId = '';
        $this->shiftId = null;
        $this->status = 'active';
    }

    public function render()
    {
        $employees = Employee::query()
            ->with(['department', 'designation', 'shift', 'user'])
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
            'shifts' => \App\Models\Shift::orderBy('name')->get(),
            'totalEmployees' => Employee::count(),
            'activeEmployees' => Employee::where('status', 'active')->count(),
            'totalMonthlyPayroll' => Employee::where('status', 'active')->sum('monthly_salary'),
            'payrollTrendPercent' => null, // Could add historical trend logic later
            'complianceStatusPercent' => Employee::where('status', 'active')->count() > 0 
                ? round((Employee::where('status', 'active')->whereNotNull('cnic_number')->where('cnic_number', '!=', '')->whereNotNull('phone_number')->where('phone_number', '!=', '')->count() / Employee::where('status', 'active')->count()) * 100) 
                : 0,
            'pendingApprovalsCount' => \App\Models\LeaveRequest::where('status', 'pending')->count(),
        ]);
    }
}
