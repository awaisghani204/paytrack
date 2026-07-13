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

    public function register()
    {
        $this->validate([
            'companyName' => ['required', 'string', 'min:2', 'max:100'],
            'adminName' => ['required', 'string', 'min:2', 'max:255'],
            'adminEmail' => ['required', 'string', 'email', 'max:255'], // Cannot use global unique since it's per-tenant
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        DB::transaction(function () {
            // 1. Create the Company
            $company = Company::create([
                'name' => $this->companyName,
                'slug' => Str::slug($this->companyName) . '-' . Str::random(4),
            ]);

            // 2. Validate Email is unique within THIS company
            $existingUser = User::where('company_id', $company->id)
                ->where('email', $this->adminEmail)
                ->first();
                
            if ($existingUser) {
                $this->addError('adminEmail', 'This email is already registered within this company.');
                DB::rollBack();
                return;
            }

            // 3. Create the Admin User
            $user = User::create([
                'company_id' => $company->id,
                'name' => $this->adminName,
                'email' => $this->adminEmail,
                'password' => Hash::make($this->password),
            ]);

            // 4. Assign Admin Role
            $user->assignRole('admin');

            // 5. Seed default departments scoped to this company
            $defaultDepartments = ['Engineering', 'Marketing', 'Finance', 'Operations', 'HR'];
            foreach ($defaultDepartments as $deptName) {
                Department::create([
                    'company_id' => $company->id,
                    'name' => $deptName,
                ]);
            }

            // TODO: add a dedicated Designations CRUD page for company admins.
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

            // 6. Log the user in
            Auth::login($user);
        });

        // Redirect to dashboard
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.company-registration')->layout('layouts.guest');
    }
}
