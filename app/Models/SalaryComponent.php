<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryComponent extends Model
{
    use \App\Models\Concerns\BelongsToCompany;
    
    protected $fillable = ['company_id', 'name', 'type'];
    
    public function employeeComponents()
    {
        return $this->hasMany(EmployeeSalaryComponent::class);
    }
}