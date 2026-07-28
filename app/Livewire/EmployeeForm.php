<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class EmployeeForm extends Component
{
    use WithFileUploads;

    public string $fullName = '';
    public string $email = '';
    public string $employeeId = '';
    public ?int $departmentId = null;
    public ?string $designationTitle = null;
    public string $joinDate = '';
    public string $monthlySalary = '';
    public string $phoneNumber = '';
    public string $cnicNumber = '';
    public string $androidId = '';
    public ?int $shiftId = null;
    public ?string $profilePhotoCropped = null;
    public $profilePhoto = null;
    public bool $isSaving = false;
    public ?string $formError = null;
    
    public array $componentAmounts = [];

    public function mount()
    {
        $this->employeeId = 'EMP-' . date('Y') . '-' . str_pad(Employee::count() + 1, 3, '0', STR_PAD_LEFT);
    }

    protected function rules()
    {
        return [
            'fullName' => 'required|string|min:2|regex:/^[a-zA-Z\s]+$/',
            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->where('company_id', auth()->user()->company_id),
            ],
            'employeeId' => [
                'required',
                'string',
                \Illuminate\Validation\Rule::unique('employees', 'employee_code')->where('company_id', auth()->user()->company_id),
                'regex:/^EMP-\d{4}-\d{3}$/'
            ],
            'departmentId' => 'required|exists:departments,id',
            'designationTitle' => 'nullable|string|max:255',
            'joinDate' => 'required|date|before_or_equal:today',
            'monthlySalary' => 'required|numeric|min:1',
            'phoneNumber' => 'required|regex:/^03\d{2}-?\d{7}$/',
            'cnicNumber' => 'required|regex:/^\d{5}-\d{7}-\d{1}$/|unique:employees,cnic_number',
            'androidId' => 'nullable|string|max:64',
            'shiftId' => 'nullable|exists:shifts,id',
            'profilePhoto' => 'nullable|image|max:3072',
            'profilePhotoCropped' => 'nullable|string',
            'componentAmounts.*' => 'nullable|numeric|min:0',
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

            $designationId = null;
            $designationTitle = trim((string) ($validated['designationTitle'] ?? ''));
            $profilePhotoPath = null;

            if ($designationTitle !== '') {
                $designation = Designation::firstOrCreate([
                    'title' => $designationTitle,
                ]);

                $designationId = $designation->id;
            }

            if ($this->profilePhotoCropped) {
                $profilePhotoPath = $this->storeCroppedImage($this->profilePhotoCropped, 'employees/photos');
            } elseif ($this->profilePhoto) {
                $profilePhotoPath = $this->profilePhoto->store('employees/photos', 'public');
            }

            $employee = Employee::create([
                'employee_code' => $validated['employeeId'],
                'full_name' => $validated['fullName'],
                'email' => $validated['email'],
                'profile_photo_path' => $profilePhotoPath,
                'department_id' => $validated['departmentId'],
                'designation_id' => $designationId,
                'join_date' => $validated['joinDate'],
                'monthly_salary' => $validated['monthlySalary'],
                'phone_number' => $validated['phoneNumber'],
                'cnic_number' => $validated['cnicNumber'],
                'android_id' => !empty($validated['androidId']) ? trim($validated['androidId']) : null,
                'shift_id' => $validated['shiftId'] ?? null,
                'status' => 'active',
            ]);
            
            foreach ($this->componentAmounts as $componentId => $amount) {
                if ((float) $amount > 0) {
                    \App\Models\EmployeeSalaryComponent::create([
                        'employee_id' => $employee->id,
                        'salary_component_id' => $componentId,
                        'amount' => $amount,
                    ]);
                }
            }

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

    private function storeCroppedImage(string $dataUrl, string $directory): ?string
    {
        if (!preg_match('/^data:image\/(png|jpe?g|webp);base64,/', $dataUrl, $matches)) {
            return null;
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $base64 = substr($dataUrl, strpos($dataUrl, ',') + 1);
        $binary = base64_decode($base64, true);

        if ($binary === false) {
            return null;
        }

        $path = trim($directory, '/') . '/' . Str::uuid() . '.' . $extension;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    public function render()
    {
        return view('livewire.employee-form', [
            'departments' => Department::orderBy('name')->get(),
            'shifts' => \App\Models\Shift::orderBy('name')->get(),
            'salaryComponents' => \App\Models\SalaryComponent::where('type', 'earning')->orderBy('name')->get(),
        ]);
    }
}
