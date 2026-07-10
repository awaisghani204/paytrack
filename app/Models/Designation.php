<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Designation extends Model
{
    use BelongsToCompany;

    protected $fillable = ['company_id', 'title'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}