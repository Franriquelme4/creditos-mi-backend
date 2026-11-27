<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashClosing extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $fillable = [
        'cash_box_id',
        'user_id',
        'opening_balance',
        'closing_balance',
        'total_income',
        'total_expense',
        'final_balance',
        'opening_date',
        'closing_date',
        'notes',
        'status_id',
    ];

    protected $casts = [
        'opening_balance' => 'integer',
        'closing_balance' => 'integer',
        'total_income' => 'integer',
        'total_expense' => 'integer',
        'final_balance' => 'integer',
        'opening_date' => 'datetime',
        'closing_date' => 'datetime',
    ];

    /**
     * Relación con la caja
     */
    public function cashBox(): BelongsTo
    {
        return $this->belongsTo(CashBox::class);
    }

    /**
     * Relación con el usuario que realizó el cierre
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con las transacciones incluidas en este cierre
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class, 'cash_box_id', 'cash_box_id')
            ->whereBetween('transaction_date', [$this->opening_date, $this->closing_date]);
    }

    /**
     * Relación con los pagos incluidos en este cierre
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope para filtrar por estado
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope para filtrar por rango de fechas
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('closing_date', [$startDate, $endDate]);
    }

    /**
     * Accessor para mostrar el estado en español
     */
    public function getStatusInSpanishAttribute(): string
    {
        $statuses = [
            'open' => 'Abierto',
            'closed' => 'Cerrado',
            'cancelled' => 'Cancelado',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Calcular la diferencia entre balance esperado y real
     */
    public function getDifferenceAttribute(): int
    {
        return $this->final_balance - ($this->opening_balance + $this->total_income - $this->total_expense);
    }
}
