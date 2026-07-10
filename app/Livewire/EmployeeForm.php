<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Support\Str;

class EmployeeForm extends Component
{
    public string $fullName = '';
    public string $employeeId = '';
    public ?int $departmentId = null;
    public string $joinDate = '';
    public string $monthlySalary = '';
    public string $phoneNumber = '';
    public string $cnicNumber = '';
    public bool $isSaving = false;
    public ?string $formError = null;

    public function mount()
    {
        $this->employeeId = 'EMP-' . date('Y') . '-' . str_pad(Employee::count() + 1, 3, '0', STR_PAD_LEFT);
    }

    protected function rules()
    {
        return [
            'fullName' => 'required|string|min:2|regex:/^[a-zA-Z\s]+$/',
            'employeeId' => 'required|string|unique:employees,employee_code|regex:/^EMP-\d{4}-\d{3}$/',
            'departmentId' => 'required|exists:departments,id',
            'joinDate' => 'required|date|before_or_equal:today',
            'monthlySalary' => 'required|numeric|min:1',
            'phoneNumber' => 'required|regex:/^03\d{2}-?\d{7}$/',
            'cnicNumber' => 'required|regex:/^\d{5}-\d{7}-\d{1}$/|unique:employees,cnic_number',
        ];
    }

    protected function messages()
    {
        return [
            'fullName.regex' => 'Full name can only contain letters and spaces.',
            'employeeId.regex' => 'Employee ID must follow the format EMP-YYYY-NNN.',
            'phoneNumber.regex' => 'Enter a valid phone number in the format 03XX-XXXXXXX.',
            'cnicNumber.regex' => 'Enter a valid CNIC in the format 00000-0000000-0.',
        ];
    }

    public function updated($propertyName)
    {
        // Strip visual commas before validating the numeric constraint
        if ($propertyName === 'monthlySalary') {
            $this->monthlySalary = str_replace(',', '', $this->monthlySalary);
        }
        
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $this->isSaving = true;
        $this->formError = null;

        // Clean formatting before final validation
        $this->monthlySalary = str_replace(',', '', $this->monthlySalary);

        try {
            $validated = $this->validate();

            Employee::create([
                'employee_code' => $validated['employeeId'],
                'full_name' => $validated['fullName'],
                // TODO: Replace with a real email input field if HR needs to set it manually
                'email' => Str::slug($validated['fullName']) . time() . '@paytrack.test',
                'department_id' => $validated['departmentId'],
                'join_date' => $validated['joinDate'],
                'monthly_salary' => $validated['monthlySalary'],
                'phone_number' => $validated['phoneNumber'],
                'cnic_number' => $validated['cnicNumber'],
                'status' => 'active',
            ]);

            session()->flash('success', 'Employee added successfully.');
            $this->redirect(route('employees.index'), navigate: true);

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->isSaving = false;
            throw $e;
        } catch (\Illuminate\Database\QueryException $e) {
            $this->isSaving = false;
            $this->formError = 'This Employee ID or CNIC is already registered. Please check and try again.';
        }
    }

    public function render()
    {
        return view('livewire.employee-form', [
            'departments' => Department::orderBy('name')->get(),
        ]);
    }
}
