<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstallmentPlan extends Model
{
    use HasFactory;

    protected $table = "installment_plans";

    protected $fillable = [
        'principal_amount',
        'installment_amount',
        'installment_count',
        'total_amount',
        'installment_type_id',
        'expense_rate',
        'interest_amount',
        'adjustment',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'principal_amount' => 'integer',
        'installment_amount' => 'integer',
        'installment_count' => 'integer',
        'total_amount' => 'integer',
        'expense_rate' => 'float',
        'interest_amount' => 'float',
        'adjustment' => 'integer',
    ];

    // Relationship with InstallmentType
    public function installmentType()
    {
        return $this->belongsTo(InstallmentType::class);
    }
}
