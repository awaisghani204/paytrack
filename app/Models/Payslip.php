<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCompany;

class Payslip extends Model
{
    use BelongsToCompany;

    protected $fillable = ['company_id', 'payroll_run_id', 'employee_id', 'net_pay'];
}
