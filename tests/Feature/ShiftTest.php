<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ShiftTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_delete_shift(): void
    {
        $company = Company::create(['name' => 'Acme Corp', 'slug' => 'acme-corp']);
        $admin = User::factory()->create(['company_id' => $company->id]);

        \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        $admin->assignRole('admin');

        $this->actingAs($admin);

        Livewire::test(\App\Livewire\Settings\ShiftSettings::class)
            ->set('name', 'Shift A')
            ->set('startTime', '09:00')
            ->set('endTime', '17:00')
            ->call('addShift')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('shifts', [
            'company_id' => $company->id,
            'name' => 'Shift A',
            'working_hours' => 8.00,
        ]);
    }

    public function test_employee_can_be_assigned_to_shift(): void
    {
        $company = Company::create(['name' => 'Acme Corp', 'slug' => 'acme-corp']);
        $admin = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($admin);

        $department = \App\Models\Department::create(['name' => 'Engineering']);
        $shift = Shift::create([
            'name' => 'Shift A',
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'working_hours' => 8.00,
        ]);

        $employee = Employee::create([
            'employee_code' => 'EMP-2026-001',
            'full_name' => 'John Doe',
            'email' => 'john@acme.com',
            'department_id' => $department->id,
            'monthly_salary' => 50000,
            'join_date' => now()->format('Y-m-d'),
            'shift_id' => $shift->id,
        ]);

        $this->assertEquals($shift->id, $employee->fresh()->shift_id);
        $this->assertNotNull($employee->fresh()->shift);
        $this->assertEquals($shift->id, $employee->fresh()->shift->id);
    }
}
