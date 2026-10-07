<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeLoan extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'salary_id',
        'user_id',
        'principal_amount',
        'remaining_amount',
        'disbursed_at',
        'installments_count',
        'status_id',
        'notes',
    ];

    protected $casts = [
        'principal_amount' => 'integer',
        'remaining_amount' => 'integer',
        'disbursed_at' => 'date',
        'installments_count' => 'integer',
    ];

    public function salary(): BelongsTo
    {
        return $this->belongsTo(Salary::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(SalaryMovement::class);
    }
}

