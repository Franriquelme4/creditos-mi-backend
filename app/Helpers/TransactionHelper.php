<?php

namespace App\Helpers;

use App\Models\CashBox;
use App\Models\CashTransaction;
use App\Models\Credit;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\SalaryMovement;

class TransactionHelper
{
    private $cashBox;
    private $user;
    private $amount;
    private $concept;
    private $description;

    public function __construct()
    {
        $this->cashBox = CashBox::where('slug', 'caja-principal')->first();
    }

    public function registerPayment(Payment $payment): void
    {
        try {
            CashTransaction::create([
                'cash_box_id' => $this->cashBox->id,
                'user_id' => Auth::user()->id,
                'amount' => $payment->amount,
                'concept' => 'Pago de cuota #' . $payment->creditInstallment->id,
                'description' => $payment->description,
                'type' => 'income',
                'transaction_date' => now(),
            ]);
            $this->cashBox->current_balance += $payment->amount;
            $this->cashBox->save();
        } catch (\Exception $e) {
            throw new \Exception('Error al registrar el pago');
        }
    }

    public function registerCreditDisbursement(Credit $credit): void
    {
        try {
            CashTransaction::create([
                'cash_box_id' => $this->cashBox->id,
                'user_id' => Auth::user()->id,
                'amount' => $credit->amount,
                'concept' => 'Desembolso de crédito #' . $credit->id,
                'description' => $credit->description,
                'type' => 'expense',
                'transaction_date' => now(),
            ]);

            $this->cashBox->current_balance -= $credit->amount;
            $this->cashBox->save();
        } catch (\Exception $e) {
            throw new \Exception('Error al registrar el desembolso de crédito');
        }
    }

    public function registerCreditReinvestment(Credit $credit, $amount): void
    {
        try {
            CashTransaction::create([
                'cash_box_id' => $this->cashBox->id,
                'user_id' => Auth::user()->id,
                'amount' => $amount,
                'concept' => 'Reinversión de crédito #' . $credit->id,
                'description' => $credit->description,
                'type' => 'expense',
                'transaction_date' => now(),
            ]);

            $this->cashBox->current_balance -= $amount;
            $this->cashBox->save();
        } catch (\Exception $e) {
            throw new \Exception('Error al registrar la reinversión de crédito');
        }
    }

    public function registerAdjustment(int $amount, string $description, string $type, string $concept): void
    {
        try {
            CashTransaction::create([
                'cash_box_id' => $this->cashBox->id,
                'user_id' => Auth::user()->id,
                'amount' => $amount,
                'concept' => $concept,
                'description' => $description,
                'type' => $type,
                'transaction_date' => now(),
            ]);

            if ($type === 'income') {
                $this->cashBox->current_balance += $amount;
            } else {
                $this->cashBox->current_balance -= $amount;
            }
            $this->cashBox->save();
        } catch (\Exception $e) {
            throw new \Exception('Error al registrar el ajuste');
        }
    }

    public function registerTransaction(array $validated): void
    {
        try {
            CashTransaction::create([
                'cash_box_id' => $this->cashBox->id,
                'user_id' => Auth::user()->id,
                'amount' => $validated['amount'],
                'concept' => $validated['concept'],
                'description' => $validated['description'],
                'type' => $validated['type'],
                'transaction_date' => now(),
            ]);

            if ($validated['type'] === 'income') {
                $this->cashBox->current_balance += $validated['amount'];
            } else {
                $this->cashBox->current_balance -= $validated['amount'];
            }

            $this->cashBox->save();
        } catch (\Exception $e) {
            throw new \Exception('Error al registrar la transacción');
        }
    }

    public function registerSalaryMovement(SalaryMovement $movement): void
    {
        try {
            CashTransaction::create([
                'cash_box_id' => $this->cashBox->id,
                'user_id' => Auth::user()->id,
                'amount' => $movement->amount,
                'concept' => 'salary_movement',
                'description' => 'Movimiento de salario',
                'type' => 'expense',
                'transaction_date' => now(),
            ]);
            $this->cashBox->current_balance -= $movement->amount;
            $this->cashBox->save();
        } catch (\Exception $e) {
            throw new \Exception('Error al registrar el movimiento de salario');
        }
    }
}
