<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $user = \App\Models\User::find(10);
    auth()->login($user);

    $monthParam = '2026-07';
    $selectedMonth = \Carbon\Carbon::createFromFormat('Y-m', $monthParam);

    Illuminate\Support\Facades\DB::transaction(function () use ($monthParam, $selectedMonth) {
        $run = App\Models\PayrollRun::create([
            'month' => $monthParam,
            'period_start' => $selectedMonth->copy()->startOfMonth(),
            'period_end' => $selectedMonth->copy()->endOfMonth(),
            'status' => 'processing',
        ]);
        
        $workingDays = auth()->user()->company->working_days_per_month;

        App\Models\Employee::where('status', 'active')->each(function ($employee) use ($run, $workingDays) {
            $absences = App\Models\Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$run->period_start, $run->period_end])
                ->where('status', 'absent')
                ->count();
                
            $perDayRate = $employee->monthly_salary / $workingDays;
            $deductions = round($perDayRate * $absences, 2);

            $payslip = App\Models\Payslip::create([
                'employee_id' => $employee->id,
                'payroll_run_id' => $run->id,
                'base_salary' => $employee->monthly_salary,
                'deductions' => $deductions,
                'absences_count' => $absences,
                'overtime_hours' => 0,
                'overtime_amount' => 0,
                'manual_adjustment' => 0,
                'net_pay' => 0, // calculated below
            ]);
            
            $totalEarnings = 0;
            foreach ($employee->salaryComponents as $esc) {
                \App\Models\PayslipComponent::create([
                    'payslip_id' => $payslip->id,
                    'salary_component_id' => $esc->salary_component_id,
                    'name' => $esc->salaryComponent->name,
                    'type' => $esc->salaryComponent->type,
                    'amount' => $esc->amount,
                ]);
                
                if ($esc->salaryComponent->type === 'earning') {
                    $totalEarnings += $esc->amount;
                }
            }
            
            $payslip->update([
                'net_pay' => $employee->monthly_salary + $totalEarnings - $deductions,
            ]);
        });
    });
    echo "SUCCESS\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}
