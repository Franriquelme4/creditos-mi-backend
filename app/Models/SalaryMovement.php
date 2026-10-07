<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryMovement extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'salary_id',
        'salary_payment_id',
        'employee_loan_id',
        'user_id',
        'amount',
        'type',
        'movement_date',
        'description',
    ];

    protected $casts = [
        'movement_date' => 'date',
        'amount' => 'integer',
    ];

    public function salary(): BelongsTo
    {
        return $this->belongsTo(Salary::class);
    }

    public function salaryPayment(): BelongsTo
    {
        return $this->belongsTo(SalaryPayment::class);
    }

    public function employeeLoan(): BelongsTo
    {
        return $this->belongsTo(EmployeeLoan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

