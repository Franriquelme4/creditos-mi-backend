<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salary extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'salary_type_id',
        'base_amount',
        'pending_amount',
        'last_payment_date',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'last_payment_date' => 'date',
        'base_amount' => 'integer',
        'pending_amount' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salaryType(): BelongsTo
    {
        return $this->belongsTo(SalaryType::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(SalaryMovement::class);
    }

    public function employeeLoans(): HasMany
    {
        return $this->hasMany(EmployeeLoan::class);
    }
}

