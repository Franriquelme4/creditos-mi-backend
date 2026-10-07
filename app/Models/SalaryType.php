<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryType extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'periodicity',
        'is_active',
    ];

    public function salaries(): HasMany
    {
        return $this->hasMany(Salary::class);
    }
}

