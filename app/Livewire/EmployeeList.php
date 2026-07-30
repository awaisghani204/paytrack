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
    public ?int $designationId = null;
    public string $joinDate = '';
    public string $monthlySalary = '';
    public string $phoneNumber = '';
    public string $cnicNumber = '';
    public string $email = '';
    public string $androidId = '';
    public ?int $shiftId = null;
    public string $status = 'active';
    public array $componentAmounts = [];
    protected $paginationTheme = 'tailwind';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openEmployeeModal(int $employeeId, string $mode = 'view'): void
    {
        $employee = Employee::with(['department', 'designation', 'shift', 'salaryComponents.salaryComponent'])->findOrFail($employeeId);

        $this->selectedEmployeeId = $employee->id;
        $this->modalMode = $mode === 'edit' ? 'edit' : 'view';
        $this->fullName = $employee->full_name;
        $this->employeeCode = $employee->employee_code;
        $this->departmentId = $employee->department_id;
        $this->designationId = $employee->designation_id;
        $this->joinDate = $employee->join_date?->format('Y-m-d') ?? '';
        $this->monthlySalary = (string) $employee->monthly_salary;
        $this->phoneNumber = $employee->phone_number ?? '';
        $this->cnicNumber = $employee->cnic_number ?? '';
        $this->email = $employee->email ?? '';
        $this->androidId = $employee->android_id ?? '';
        $this->shiftId = $employee->shift_id;
        $this->status = $employee->status ?? 'active';

        $this->componentAmounts = [];
        foreach ($employee->salaryComponents as $esc) {
            $this->componentAmounts[$esc->salary_component_id] = (string) $esc->amount;
        }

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
            'email' => ['required', 'email', Rule::unique('employees', 'email')->where('company_id', auth()->user()->company_id)->ignore($this->selectedEmployeeId)],
            'employeeCode' => ['required', 'string', Rule::unique('employees', 'employee_code')->where('company_id', auth()->user()->company_id)->ignore($this->selectedEmployeeId)],
            'departmentId' => ['required', 'exists:departments,id'],
            'designationId' => ['nullable', 'exists:designations,id'],
            'joinDate' => ['required', 'date'],
            'monthlySalary' => ['required', 'numeric', 'min:1'],
            'phoneNumber' => ['required', 'string', 'max:25'],
            'cnicNumber' => ['required', 'string', Rule::unique('employees', 'cnic_number')->where('company_id', auth()->user()->company_id)->ignore($this->selectedEmployeeId)],
            'androidId' => ['nullable', 'string', 'max:64'],
            'shiftId' => ['nullable', 'exists:shifts,id'],
            'componentAmounts.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $employee = Employee::with('user')->findOrFail($this->selectedEmployeeId);
        $employee->update([
            'full_name' => $this->fullName,
            'email' => $this->email,
            'employee_code' => $this->employeeCode,
            'department_id' => $this->departmentId,
            'designation_id' => $this->designationId,
            'join_date' => Carbon::createFromFormat('Y-m-d', $this->joinDate),
            'monthly_salary' => $this->monthlySalary,
            'phone_number' => $this->phoneNumber,
            'cnic_number' => $this->cnicNumber,
            'android_id' => !empty($this->androidId) ? trim($this->androidId) : null,
            'shift_id' => $this->shiftId,
            'status' => $this->status,
        ]);

        // Save / Update Salary Components / Allowances
        foreach ($this->componentAmounts as $componentId => $amount) {
            $amountVal = (float) str_replace(',', '', (string) $amount);
            if ($amountVal > 0) {
                \App\Models\EmployeeSalaryComponent::updateOrCreate(
                    ['employee_id' => $employee->id, 'salary_component_id' => $componentId],
                    ['amount' => $amountVal]
                );
            } else {
                \App\Models\EmployeeSalaryComponent::where('employee_id', $employee->id)
                    ->where('salary_component_id', $componentId)
                    ->delete();
            }
        }

        // Keep linked user portal email & name updated if portal user exists
        if ($employee->user) {
            $employee->user->update([
                'name' => $this->fullName,
                'email' => $this->email,
            ]);
        }

        session()->flash('success', 'Employee updated successfully.');
        $this->resetEmployeeModalState();
        $this->resetPage();
    }

    public function deleteEmployee(?int $employeeId = null): void
    {
        $targetId = $employeeId ?? $this->selectedEmployeeId;

        if (!$targetId) {
            return;
        }

        DB::transaction(function () use ($targetId) {
            $employee = Employee::with('user')->find($targetId);

            if ($employee) {
                if ($employee->user) {
                    $employee->user->delete();
                }
                $employee->delete();
            }
        });

        session()->flash('success', 'Employee deleted successfully.');
        $this->resetEmployeeModalState();
        $this->resetPage();
    }

    public function exportCsv()
    {
        $employees = Employee::query()
            ->with(['department', 'designation', 'shift', 'salaryComponents.salaryComponent'])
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
            ->get();

        $salaryComponents = \App\Models\SalaryComponent::where('type', 'earning')->orderBy('name')->get();

        $fileName = 'employees_export_' . now()->format('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($employees, $salaryComponents) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Build Header Row
            $csvHeaders = [
                'Employee ID',
                'Full Name',
                'Email Address',
                'Department',
                'Designation',
                'Shift',
                'Join Date',
                'Monthly Base Salary (PKR)',
            ];

            foreach ($salaryComponents as $sc) {
                $csvHeaders[] = $sc->name . ' (PKR)';
            }

            $csvHeaders[] = 'Total Allowances (PKR)';
            $csvHeaders[] = 'Total Gross Salary (PKR)';
            $csvHeaders[] = 'Phone Number';
            $csvHeaders[] = 'CNIC Number';
            $csvHeaders[] = 'Android ID';
            $csvHeaders[] = 'Status';

            fputcsv($file, $csvHeaders);

            foreach ($employees as $employee) {
                $compMap = $employee->salaryComponents->keyBy('salary_component_id');
                $totalAllowances = 0;
                $allowanceValues = [];

                foreach ($salaryComponents as $sc) {
                    $amt = (float) ($compMap->get($sc->id)?->amount ?? 0);
                    $totalAllowances += $amt;
                    $allowanceValues[] = $amt;
                }

                $baseSalary = (float) $employee->monthly_salary;
                $grossSalary = $baseSalary + $totalAllowances;

                $row = [
                    $employee->employee_code,
                    $employee->full_name,
                    $employee->email,
                    $employee->department?->name ?? '—',
                    $employee->designation?->title ?? '—',
                    $employee->shift?->name ?? 'Standard Shift',
                    $employee->join_date ? $employee->join_date->format('Y-m-d') : '—',
                    $baseSalary,
                ];

                foreach ($allowanceValues as $val) {
                    $row[] = $val;
                }

                $row[] = $totalAllowances;
                $row[] = $grossSalary;
                $row[] = $employee->phone_number ?? '—';
                $row[] = $employee->cnic_number ?? '—';
                $row[] = $employee->android_id ?? '—';
                $row[] = ucfirst($employee->status ?? 'active');

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fileName, $headers);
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
        $this->designationId = null;
        $this->joinDate = '';
        $this->monthlySalary = '';
        $this->phoneNumber = '';
        $this->cnicNumber = '';
        $this->email = '';
        $this->androidId = '';
        $this->shiftId = null;
        $this->status = 'active';
        $this->componentAmounts = [];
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
            'salaryComponents' => \App\Models\SalaryComponent::where('type', 'earning')->orderBy('name')->get(),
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
