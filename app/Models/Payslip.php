<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payslip extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'payroll_run_id', 'employee_id', 
        'base_salary', 'deductions', 'absences_count', 
        'overtime_hours', 'overtime_amount', 'manual_adjustment', 
        'adjustment_note', 'net_pay', 'pdf_path', 'generated_at'
    ];

    protected function casts(): array
    {
        return [
            'base_salary' => 'decimal:2',
            'deductions' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'overtime_amount' => 'decimal:2',
            'manual_adjustment' => 'decimal:2',
            'net_pay' => 'decimal:2',
            'generated_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function calculateNetPay(): void
    {
        $this->net_pay = $this->base_salary - $this->deductions + $this->overtime_amount + $this->manual_adjustment;
        $this->save();
    }
}
