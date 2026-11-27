<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstallmentPlan extends Model
{
    use \App\Models\Concerns\StableOrder;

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

    /**
     * MySQL guardaba esta columna como double(8,2) y redondeaba solo; PostgreSQL usa
     * double precision y conserva todos los decimales. Se redondea al escribir para
     * que el valor sea el mismo en ambos motores.
     */
    public function setInterestAmountAttribute($value): void
    {
        $this->attributes['interest_amount'] = is_null($value) ? null : round((float) $value, 2);
    }

    // Relationship with InstallmentType
    public function installmentType()
    {
        return $this->belongsTo(InstallmentType::class);
    }
}
