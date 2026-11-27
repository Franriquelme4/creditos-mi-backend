<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CashTransaction extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $fillable = [
        'cash_box_id',
        'user_id',
        'type',
        'concept',
        'amount',
        'description',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'integer',
        'transaction_date' => 'datetime',
    ];

    /**
     * Relación con la caja
     */
    public function cashBox(): BelongsTo
    {
        return $this->belongsTo(CashBox::class);
    }

    /**
     * Relación con el usuario que realizó la transacción
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación polimórfica con el objeto referenciado
     */
    public function reference(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'reference_type', 'reference_id');
    }

    /**
     * Scope para filtrar por tipo de transacción
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope para filtrar por concepto
     */
    public function scopeByConcept($query, string $concept)
    {
        return $query->where('concept', $concept);
    }

    /**
     * Scope para filtrar por rango de fechas
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    /**
     * Scope para ingresos
     */
    public function scopeIncomes($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope para egresos
     */
    public function scopeExpenses($query)
    {
        return $query->where('type', 'expense');
    }

    /**
     * Accessor para mostrar el tipo en español
     */
    public function getTypeInSpanishAttribute(): string
    {
        return $this->type === 'income' ? 'Ingreso' : 'Egreso';
    }

    /**
     * Accessor para mostrar el concepto en español
     */
    public function getConceptInSpanishAttribute(): string
    {
        $concepts = [
            'payment' => 'Pago de cuota',
            'credit_disbursement' => 'Desembolso de crédito',
            'employee_loan_disbursement' => 'Préstamo a empleado (desembolso)',
            'adjustment' => 'Ajuste',
            'withdrawal' => 'Retiro',
            'deposit' => 'Depósito',
            'other' => 'Otro',
        ];

        return $concepts[$this->concept] ?? $this->concept;
    }
}
