<?php

namespace App\Models;

use App\Enum\StatusEnum;
use App\Observers\CashBoxObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\CashClosing;

class CashBox extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected static function booted(): void
    {
        static::observe(CashBoxObserver::class);
    }

    protected $fillable = [
        'name',
        'description',
        'user_id',
        'initial_balance',
        'current_balance',
        'is_active',
        'slug',
    ];

    protected $casts = [
        'initial_balance' => 'integer',
        'current_balance' => 'integer',
        'is_active' => 'boolean',
        'slug' => 'string',
    ];

    /**
     * Relación con el usuario responsable de la caja
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con las transacciones de la caja
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }

    /**
     * Relación con los cierres de caja
     */
    public function closings(): HasMany
    {
        return $this->hasMany(CashClosing::class);
    }

    /**
     * Obtener el último cierre de caja
     */
    public function lastClosing()
    {
        return $this->closings()->latest('closing_date')->first();
    }

    /**
     * Obtener el cierre activo (abierto)
     */
    public function activeClosing()
    {
        return $this->closings()->where('status_id', Status::where('slug', StatusEnum::ABIERTO->value)->first()->id)->first();
    }

    /**
     * Obtener el balance total (inicial + movimientos)
     */
    public function getTotalBalanceAttribute(): int
    {
        return $this->current_balance;
    }

    /**
     * Procesar una transacción en la caja
     */
    public function processTransaction(
        string $type,
        string $concept,
        int $amount,
        int $userId,
        ?string $description = null,
    ): CashTransaction {
        $previousBalance = $this->current_balance;

        if ($type === 'income') {
            $newBalance = $previousBalance + $amount;
        } else {
            $newBalance = $previousBalance - $amount;
        }

        // Actualizar el balance de la caja
        $this->update(['current_balance' => $newBalance]);

        // Crear la transacción
        return $this->transactions()->create([
            'user_id' => $userId,
            'type' => $type,
            'concept' => $concept,
            'amount' => $amount,
            'description' => $description,
            'transaction_date' => now(),
        ]);
    }

    /**
     * Registrar un pago (ingreso)
     */
    public function registerPayment(Payment $payment): CashTransaction
    {
        return $this->processTransaction(
            type: 'income',
            concept: 'payment',
            amount: $payment->amount,
            userId: $payment->user_id,
            description: "Pago de cuota - " . ($payment->description ?? ''),
        );
    }

    /**
     * Registrar un desembolso de crédito (egreso)
     */
    public function registerCreditDisbursement(Credit $credit): CashTransaction
    {
        return $this->processTransaction(
            type: 'expense',
            concept: 'credit_disbursement',
            amount: $credit->amount,
            userId: $credit->user_id,
            description: "Desembolso de crédito - " . ($credit->description ?? ''),
        );
    }

    /**
     * Registrar un ajuste manual
     */
    public function registerAdjustment(
        string $type,
        int $amount,
        int $userId,
        string $description
    ): CashTransaction {
        return $this->processTransaction(
            type: $type,
            concept: 'adjustment',
            amount: $amount,
            userId: $userId,
            description: $description
        );
    }

    /**
     * Abrir una nueva sesión de caja
     */
    public function openCashSession(int $userId, ?string $notes = null): CashClosing
    {
        // Verificar que no haya una sesión abierta
        if ($this->activeClosing()) {
            throw new \Exception('Ya existe una sesión de caja abierta');
        }

        return $this->closings()->create([
            'user_id' => $userId,
            'opening_balance' => $this->current_balance,
            'opening_date' => now(),
            'notes' => $notes,
            'status' => 'open',
        ]);
    }

    /**
     * Cerrar la sesión de caja actual
     */
    public function closeCashSession(
        int $userId,
        int $physicalBalance,
        ?string $notes = null
    ): CashClosing {
        $activeClosing = $this->activeClosing();

        if (!$activeClosing) {
            throw new \Exception('No hay una sesión de caja abierta');
        }

        // Calcular totales basándose en los pagos asignados a este cierre
        $totalIncomeFromPayments = $activeClosing->payments()->sum('amount');

        // Calcular totales del período de transacciones
        $periodTransactions = $this->transactions()
            ->where('transaction_date', '>=', $activeClosing->opening_date)
            ->where('transaction_date', '<=', now())
            ->get();

        $totalIncome = $periodTransactions->where('type', 'income')->sum('amount');
        $totalExpense = $periodTransactions->where('type', 'expense')->sum('amount');

        // Actualizar el cierre
        $activeClosing->update([
            'closing_balance' => $physicalBalance,
            'total_income' => $totalIncomeFromPayments, // Usar el total de pagos como ingreso principal
            'total_expense' => $totalExpense,
            'final_balance' => $physicalBalance,
            'closing_date' => now(),
            'notes' => $notes,
            'status' => 'closed',
        ]);

        // Resetear el balance de la caja para el nuevo día
        // crear una nueva instancia de cash closing
        $this->closings()->create([
            'user_id' => $userId,
            'opening_balance' => $this->current_balance,
            'opening_date' => now(),
            'notes' => $notes,
            'status' => 'open',
        ]);
        $this->update(['current_balance' => 0]);

        return $activeClosing->fresh();
    }

    /**
     * Obtener resumen de la sesión actual
     */
    public function getCurrentSessionSummary(): ?array
    {
        $activeClosing = $this->activeClosing();

        if (!$activeClosing) {
            return null;
        }

        // Obtener pagos del cierre activo
        $totalIncomeFromPayments = $activeClosing->payments()->sum('amount');
        $paymentsCount = $activeClosing->payments()->count();

        $periodTransactions = $this->transactions()
            ->where('transaction_date', '>=', $activeClosing->opening_date)
            ->get();

        $totalIncome = $periodTransactions->where('type', 'income')->sum('amount');
        $totalExpense = $periodTransactions->where('type', 'expense')->sum('amount');
        $expectedBalance = $activeClosing->opening_balance + $totalIncomeFromPayments - $totalExpense;

        return [
            'opening_balance' => $activeClosing->opening_balance,
            'total_income' => $totalIncomeFromPayments, // Usar pagos como ingreso principal
            'total_expense' => $totalExpense,
            'expected_balance' => $expectedBalance,
            'current_balance' => $this->current_balance,
            'difference' => $this->current_balance - $expectedBalance,
            'transactions_count' => $periodTransactions->count(),
            'payments_count' => $paymentsCount,
            'total_payments_amount' => $totalIncomeFromPayments,
            'opening_date' => $activeClosing->opening_date,
        ];
    }
}
