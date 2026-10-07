<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryPayment extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'salary_id',
        'user_id',
        'total_amount',
        'period_start',
        'period_end',
        'payment_date',
        'description',
    ];

    protected $casts = [
        'total_amount' => 'integer',
        'period_start' => 'date',
        'period_end' => 'date',
        'payment_date' => 'date',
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

