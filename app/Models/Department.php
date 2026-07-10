<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\BelongsToCompany;

class Department extends Model
{
    use BelongsToCompany;

    protected $fillable = ['name', 'company_id'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public static function getColorMap(): array
    {
        return [
            'Engineering' => 'blue',
            'Marketing' => 'purple',
            'Finance' => 'green',
            'Operations' => 'amber',
            'HR' => 'pink',
        ];
    }
}
