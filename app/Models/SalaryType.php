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

    // Sin este cast MySQL devuelve 0/1 y PostgreSQL true/false.
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function salaries(): HasMany
    {
        return $this->hasMany(Salary::class);
    }
}

