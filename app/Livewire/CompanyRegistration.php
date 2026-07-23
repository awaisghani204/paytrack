<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Component;

class CompanyRegistration extends Component
{
    public string $companyName = '';
    public string $adminName = '';
    public string $adminEmail = '';
    public string $password = '';
    public string $password_confirmation = '';

    public bool $showAuthModal = false;
    public string $superadminEmail = '';
    public string $superadminPassword = '';

    public function openAuthModal()
    {
        $this->validate([
            'companyName' => ['required', 'string', 'min:2', 'max:100'],
            'adminName' => ['required', 'string', 'min:2', 'max:255'],
            'adminEmail' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $this->superadminEmail = '';
        $this->superadminPassword = '';
        $this->resetErrorBag('superadminEmail');
        $this->resetErrorBag('superadminPassword');

        $this->showAuthModal = true;
    }

    public function closeAuthModal()
    {
        $this->showAuthModal = false;
    }

    public function register()
    {
        // 1. Re-validate registration fields
        $this->validate([
            'companyName' => ['required', 'string', 'min:2', 'max:100'],
            'adminName' => ['required', 'string', 'min:2', 'max:255'],
            'adminEmail' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'superadminEmail' => ['required', 'email'],
            'superadminPassword' => ['required'],
        ]);

        // 2. Verify Superadmin Credentials
        $expectedEmail = config('app.superadmin.email', 'superadmin@company.com');
        $expectedPass = config('app.superadmin.password', 'superadmin123');

        $isValidSuperadmin = false;

        // Check configured .env credentials
        if (trim(strtolower($this->superadminEmail)) === strtolower($expectedEmail) && $this->superadminPassword === $expectedPass) {
            $isValidSuperadmin = true;
        } else {
            // Check against existing database user with admin role
            $existingAdmin = User::where('email', strtolower(trim($this->superadminEmail)))->first();
            if ($existingAdmin && $existingAdmin->hasRole('admin') && Hash::check($this->superadminPassword, $existingAdmin->password)) {
                $isValidSuperadmin = true;
            }
        }

        if (!$isValidSuperadmin) {
            $this->addError('superadminEmail', 'Invalid Superadmin credentials. Account creation unauthorized.');
            return;
        }

        // 3. Create Company and Tenant Data
        DB::transaction(function () {
            // Create Company
            $company = Company::create([
                'name' => $this->companyName,
                'slug' => Str::slug($this->companyName) . '-' . Str::random(4),
            ]);

            // Create Admin User
            $user = User::create([
                'company_id' => $company->id,
                'name' => $this->adminName,
                'email' => $this->adminEmail,
                'password' => Hash::make($this->password),
            ]);

            // Assign Admin Role
            $user->assignRole('admin');

            // Seed default departments
            $defaultDepartments = ['Engineering', 'Marketing', 'Finance', 'Operations', 'HR'];
            foreach ($defaultDepartments as $deptName) {
                Department::create([
                    'company_id' => $company->id,
                    'name' => $deptName,
                ]);
            }

            // Seed default designations
            collect(['Intern', 'Junior', 'Associate', 'Senior', 'Team Lead', 'Manager', 'Head'])
                ->each(fn ($title) => Designation::create([
                    'company_id' => $company->id,
                    'title' => $title,
                ]));
                
            // Seed default salary components
            collect(['Accommodation', 'Conveyance Allowance', 'Medical Allowance', 'Special Pay'])
                ->each(fn($name) => \App\Models\SalaryComponent::create([
                    'company_id' => $company->id,
                    'name' => $name,
                    'type' => 'earning',
                ]));
        });

        // 4. Flash success message and redirect to login page (no auto-login)
        session()->flash('status', 'Company and Admin account created successfully! Please sign in with your credentials below.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.company-registration')->layout('layouts.guest');
    }
}
