<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayslipComponent extends Model
{
    protected $fillable = ['payslip_id', 'salary_component_id', 'name', 'type', 'amount'];
    
    protected $casts = [
        'amount' => 'decimal:2'
    ];
    
    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }
}