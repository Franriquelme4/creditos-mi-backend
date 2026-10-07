<?php

namespace App\Services;

use App\Models\Salary;
use App\Models\SalaryMovement;
use App\Models\SalaryPayment;
use Carbon\Carbon;
use App\Helpers\TransactionHelper;
use Illuminate\Support\Facades\DB;

class SalaryPaymentService
{
    /**
     * Crea un pago de salario para un salario específico.
     * - Toma todos los movimientos desde el último pago (exclusive) hasta la fecha de pago (inclusive)
     * - Crea un registro en salary_payments
     * - Asocia esos movimientos al pago
     * - Crea un movimiento de tipo "payment" por el saldo pendiente actual
     * - Reinicia el pending_amount del salario y actualiza last_payment_date
     */
    public function createPayment(Salary $salary, Carbon $paymentDate, ?string $description, ?int $userId): SalaryPayment
    {
        return DB::transaction(function () use ($salary, $paymentDate, $description, $userId) {
            $paymentDateStr = $paymentDate->toDateString();

            // Determinar el inicio del periodo: desde el último pago o desde la creación del salario
            $periodStart = $salary->last_payment_date
                ? $salary->last_payment_date->toDateString()
                : $salary->created_at->toDateString();

            // Crear movimiento de pago por el saldo pendiente actual (si hay algo que pagar)
            $pendingAmount = $salary->pending_amount;

            if ($pendingAmount > 0) {
                $movement = SalaryMovement::create([
                    'salary_id' => $salary->id,
                    'salary_payment_id' => null,
                    'user_id' => $userId,
                    'amount' => $pendingAmount,
                    'type' => 'payment',
                    'movement_date' => $paymentDateStr,
                    'description' => $description ?? 'Pago de salario',
                ]);

                $transactionHelper = new TransactionHelper();
                $transactionHelper->registerSalaryMovement($movement);
            }

            // Tomar todos los movimientos sin pago asociado en el rango [periodStart, paymentDate]
            $movements = SalaryMovement::where('salary_id', $salary->id)
                ->whereNull('salary_payment_id')
                ->whereBetween('movement_date', [$periodStart, $paymentDateStr])
                ->orderBy('movement_date')
                ->orderBy('id')
                ->get();


            $totalAmount = $movements->sum('amount');

            // Crear el registro de pago de salario
            $salaryPayment = SalaryPayment::create([
                'salary_id' => $salary->id,
                'user_id' => $userId,
                'total_amount' => $salary->pending_amount,
                'period_start' => $periodStart,
                'period_end' => $paymentDateStr,
                'payment_date' => $paymentDateStr,
                'description' => $description,
            ]);

            // Asociar movimientos al pago
            if ($movements->isNotEmpty()) {
                SalaryMovement::whereIn('id', $movements->pluck('id'))
                    ->update(['salary_payment_id' => $salaryPayment->id]);
            }

            $salary->pending_amount = $salary->base_amount;
            $salary->last_payment_date = $paymentDateStr;
            $salary->save();

            return $salaryPayment->load(['salary', 'movements', 'user']);
        });
    }
}

