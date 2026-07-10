<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCompany;

class PayrollRun extends Model
{
    use BelongsToCompany;

    protected $fillable = ['company_id', 'month'];
}
