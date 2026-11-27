<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Helpers\TransactionHelper;
use App\Http\Requests\AdvancedPaymentStoreRequest;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\PaymentStoreRequest;
use App\Http\Resources\CreditResource;
use App\Http\Resources\PaymentCollection;
use App\Http\Resources\PaymentResource;
use App\Models\CashBox;
use App\Models\CashTransaction;
use App\Models\CreditInstallment;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\Status;
use App\Models\User;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Credit;

class PaymentController extends Controller
{

    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return Payment::class;
    }

    public function getResourceCollection()
    {
        return PaymentCollection::class;
    }

    public function index(IndexRequest $request)
    {
        $query = Payment::query();

        $mapping = [
            'client_id' => 'creditInstallment.credit.client_id',
            'payment_method' => 'paymentType.slug',

        ];

        return $this->indexGeneric($request, $query, PaymentCollection::class, $mapping);
    }

    public function getCobranzaPayments(IndexRequest $request, $id)
    {
        $cashBox = CashBox::find($id);
        $query = Payment::where('cash_closing_id', $cashBox->activeClosing()->id);
        return $this->indexGeneric($request, $query);
    }


    public function store(PaymentStoreRequest $request)
    {
        $validated = $request->validated();

        $paymentType = PaymentType::where('slug', $validated['payment_method'])->first();

        $creditInstallment = CreditInstallment::find($validated['installment_id']);

        $credit = $creditInstallment->credit;

        if ($creditInstallment->paid_amount + $validated['amount'] > $creditInstallment->amount) {
            return $this->errorResponse('El monto a pagar excede el monto total de la cuota', 400);
        }

        $creditInstallment->paid_amount += $validated['amount'];


        // actualizar los estados de la cuota si amount y paid_amount son iguales
        if ($creditInstallment->amount == $creditInstallment->paid_amount) {
            $creditInstallment->status_id = Status::where('slug', StatusEnum::PAGADO->value)->first()->id;
        } else {
            $creditInstallment->status_id = Status::where('slug', StatusEnum::PARCIALMENTE_PAGADO->value)->first()->id;
        }

        $creditInstallment->save();

        $credit->paid_amount += $validated['amount'];
        $credit->save();

        // Obtener el cierre de caja activo del usuario
        $cashBox = CashBox::where('user_id', $credit->user->id)->where('name', 'CAJA_COBRANZA')->first();
        $activeCashClosing = $cashBox?->activeClosing();

        $payment = Payment::create([
            'credit_installment_id' => $validated['installment_id'],
            'payment_type_id' => $paymentType->id,
            'user_id' => $credit->user->id,
            'cash_closing_id' => $activeCashClosing?->id,
            'amount' => $validated['amount'],
            'payment_date' => now(),
            'description' => $validated['description'] ?? null,
        ]);

        $cashBox->current_balance += $validated['amount'];
        $cashBox->save();

        $transactionHelper = new TransactionHelper();
        $transactionHelper->registerPayment($payment);

        if ($credit->paid_amount == $credit->total_amount) {
            $credit->status_id = Status::where('slug', StatusEnum::CANCELADO->value)->first()->id;
            $credit->save();
        }

        return $this->successResponse(new PaymentResource($payment));
    }

    public function destroy($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return $this->errorResponse('Pago no encontrado', 404);
        }

        try {
            DB::beginTransaction();

            $amount = (int) $payment->amount;
            $installment = $payment->creditInstallment;
            $credit = $installment?->credit;

            if (!$installment || !$credit) {
                DB::rollback();
                return $this->errorResponse('No se puede eliminar el pago: cuota o crédito no encontrado', 400);
            }

            // Revertir cuota
            $installment->paid_amount = max(0, $installment->paid_amount - $amount);

            if ($installment->paid_amount <= 0) {
                $installment->status_id = Status::where('slug', StatusEnum::PENDIENTE->value)->first()->id;
            } elseif ($installment->paid_amount < $installment->amount) {
                $installment->status_id = Status::where('slug', StatusEnum::PARCIALMENTE_PAGADO->value)->first()->id;
            }
            $installment->save();

            // Revertir crédito
            $credit->paid_amount = max(0, $credit->paid_amount - $amount);

            $canceladoStatusId = Status::where('slug', StatusEnum::CANCELADO->value)->first()->id;
            if ($credit->status_id == $canceladoStatusId && $credit->paid_amount < $credit->total_amount) {
                $credit->status_id = Status::where('slug', StatusEnum::ACTIVO->value)->first()->id;
            }
            $credit->save();

            // Revertir caja del cobrador (la asociada al cierre del pago)
            $cashClosing = $payment->cashClosing;
            $cobradorCashBox = $cashClosing?->cashBox;
            if ($cobradorCashBox) {
                $cobradorCashBox->current_balance -= $amount;
                $cobradorCashBox->save();
            }

            // Revertir caja general (caja-principal) con una transacción de egreso
            $mainCashBox = CashBox::where('slug', 'caja-principal')->first();
            if ($mainCashBox) {
                CashTransaction::create([
                    'cash_box_id' => $mainCashBox->id,
                    'user_id' => Auth::user()->id,
                    'amount' => $amount,
                    'concept' => 'Reverso de pago de cuota #' . $installment->id,
                    'description' => 'Eliminación de pago #' . $payment->id,
                    'type' => 'expense',
                    'transaction_date' => now(),
                ]);
                $mainCashBox->current_balance -= $amount;
                $mainCashBox->save();
            }

            $payment->delete();

            DB::commit();

            return $this->successResponse(null, 200, null, 'Pago eliminado correctamente');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Error al eliminar el pago: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Obtener estadísticas de cartera por usuario
     * Cantidad de pagos registrados: semanal, mensual y total
     */
    public function getPortfolioStatistics(Request $request)
    {
        // Fechas de referencia
        $today = Carbon::now();
        $startOfDay = $today->copy()->startOfDay();
        $startOfWeek = $today->copy()->startOfWeek();
        $startOfMonth = $today->copy()->startOfMonth();

        // Obtener todos los usuarios con sus estadísticas de pagos
        $users = User::select([
            'id',
            'name',
            'email'
        ])
            ->withCount([
                'payments as total_payments' => function ($query) {
                    // Total de pagos registrados por el usuario
                },
                'payments as daily_payments' => function ($query) use ($startOfDay) {
                    $query->where('payment_date', '>=', $startOfDay);
                },
                'payments as weekly_payments' => function ($query) use ($startOfWeek) {
                    $query->where('payment_date', '>=', $startOfWeek);
                },
                'payments as monthly_payments' => function ($query) use ($startOfMonth) {
                    $query->where('payment_date', '>=', $startOfMonth);
                }
            ])
            ->withSum([
                'payments as total_amount' => function ($query) {
                    // Total de montos registrados por el usuario
                },
                'payments as daily_amount' => function ($query) use ($startOfDay) {
                    $query->where('payment_date', '>=', $startOfDay);
                },
                'payments as weekly_amount' => function ($query) use ($startOfWeek) {
                    $query->where('payment_date', '>=', $startOfWeek);
                },
                'payments as monthly_amount' => function ($query) use ($startOfMonth) {
                    $query->where('payment_date', '>=', $startOfMonth);
                }
            ], 'amount')
            ->has('payments') // Solo usuarios con al menos un pago (HAVING sobre un alias no es válido en PostgreSQL)
            ->orderBy('total_payments', 'desc')
            ->get();

        // Calcular totales generales
        $totalStats = [
            'total_payments' => $users->sum('total_payments'),
            'daily_payments' => $users->sum('daily_payments'),
            'weekly_payments' => $users->sum('weekly_payments'),
            'monthly_payments' => $users->sum('monthly_payments'),
            'total_amount' => $users->sum('total_amount'),
            'daily_amount' => $users->sum('daily_amount'),
            'weekly_amount' => $users->sum('weekly_amount'),
            'monthly_amount' => $users->sum('monthly_amount'),
        ];

        // Ranking de usuarios
        $userRanking = $users->map(function ($user, $index) {
            return [
                'rank' => $index + 1,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'statistics' => [
                    'total' => [
                        'payments_count' => $user->total_payments ?? 0,
                        'total_amount' => $user->total_amount ?? 0,
                        'average_payment' => $user->total_payments > 0
                            ? round(($user->total_amount ?? 0) / $user->total_payments, 2)
                            : 0
                    ],
                    'daily' => [
                        'payments_count' => $user->daily_payments ?? 0,
                        'total_amount' => $user->daily_amount ?? 0,
                        'average_payment' => $user->daily_payments > 0
                            ? round(($user->daily_amount ?? 0) / $user->daily_payments, 2)
                            : 0
                    ],
                    'monthly' => [
                        'payments_count' => $user->monthly_payments ?? 0,
                        'total_amount' => $user->monthly_amount ?? 0,
                        'average_payment' => $user->monthly_payments > 0
                            ? round(($user->monthly_amount ?? 0) / $user->monthly_payments, 2)
                            : 0
                    ],
                    'weekly' => [
                        'payments_count' => $user->weekly_payments ?? 0,
                        'total_amount' => $user->weekly_amount ?? 0,
                        'average_payment' => $user->weekly_payments > 0
                            ? round(($user->weekly_amount ?? 0) / $user->weekly_payments, 2)
                            : 0
                    ]
                ]
            ];
        });

        return $this->successResponse([
            'period_info' => [
                'current_date' => $today->format('Y-m-d'),
                'current_time' => $today->format('Y-m-d H:i:s'),
                'day_start' => $startOfDay->format('Y-m-d H:i:s'),
                'week_start' => $startOfWeek->format('Y-m-d'),
                'month_start' => $startOfMonth->format('Y-m-d'),
            ],
            'overall_statistics' => $totalStats,
            'user_portfolio' => $userRanking,
            'summary' => [
                'total_users_with_payments' => $users->count(),
                'best_performer_daily' => $userRanking->sortByDesc('statistics.daily.payments_count')->first(),
                'best_performer_weekly' => $userRanking->sortByDesc('statistics.weekly.payments_count')->first(),
                'best_performer_monthly' => $userRanking->sortByDesc('statistics.monthly.payments_count')->first(),
                'best_performer_total' => $userRanking->sortByDesc('statistics.total.payments_count')->first(),
            ]
        ], 200, null, 'Portfolio statistics retrieved successfully');
    }

    public function advancePayment(AdvancedPaymentStoreRequest $request)
    {
        $validated = $request->validated();
        $totalAmount = $validated['amount'];
        $creditId = $validated['credit_id'];

        // Obtener el crédito
        $credit = Credit::find($creditId);
        if (!$credit) {
            return $this->errorResponse('Crédito no encontrado', 404);
        }

        // Verificar que el crédito no esté completamente pagado
        if ($credit->is_fully_paid) {
            return $this->errorResponse('El crédito ya está completamente pagado', 400);
        }

        // Obtener IDs de estados para priorización
        $vencidoStatusId = Status::where('slug', StatusEnum::VENCIDO->value)->first()->id;
        $parcialmentePagadoStatusId = Status::where('slug', StatusEnum::PARCIALMENTE_PAGADO->value)->first()->id;
        $pendienteStatusId = Status::where('slug', StatusEnum::PENDIENTE->value)->first()->id;

        // Obtener las cuotas ordenadas por prioridad de estado y número de cuota
        $pendingInstallments = $credit->installments()
            ->whereIn('status_id', [$vencidoStatusId, $parcialmentePagadoStatusId, $pendienteStatusId])
            ->orderByRaw("CASE
                WHEN status_id = {$parcialmentePagadoStatusId} THEN 1
                WHEN status_id = {$vencidoStatusId} THEN 2
                WHEN status_id = {$pendienteStatusId} THEN 3
                ELSE 4
            END") // Prioridad: vencidos -> parcialmente pagados -> pendientes
            ->orderBy('number') // Dentro de cada grupo, ordenar por número de cuota (menor a mayor)
            ->get();

        if ($pendingInstallments->isEmpty()) {
            return $this->errorResponse('No hay cuotas pendientes para este crédito', 400);
        }

        // Verificar que el monto no exceda el saldo pendiente del crédito
        $remainingCreditAmount = $credit->remaining_amount;
        if ($totalAmount > $remainingCreditAmount) {
            return $this->errorResponse('El monto excede el saldo pendiente del crédito', 400);
        }

        $paymentType = PaymentType::where('slug', $validated['payment_method'])->first();
        $remainingAmount = $totalAmount;
        $paymentsCreated = [];
        $installmentsUpdated = [];

        // Obtener el cierre de caja activo del usuario
        $cashBox = CashBox::where('user_id', $credit->user->id)->where('name', 'CAJA_COBRANZA')->first();
        $activeCashClosing = $cashBox?->activeClosing();

        try {
            DB::beginTransaction();

            foreach ($pendingInstallments as $installment) {
                if ($remainingAmount <= 0) {
                    break;
                }

                // Calcular cuánto falta por pagar en esta cuota
                $installmentPendingAmount = $installment->amount - $installment->paid_amount;

                // Determinar cuánto pagar en esta cuota
                $paymentForThisInstallment = min($remainingAmount, $installmentPendingAmount);

                // Actualizar la cuota
                $installment->paid_amount += $paymentForThisInstallment;

                // Actualizar el estado de la cuota
                if ($installment->paid_amount >= $installment->amount) {
                    $installment->status_id = Status::where('slug', StatusEnum::PAGADO->value)->first()->id;
                } else {
                    $installment->status_id = Status::where('slug', StatusEnum::PARCIALMENTE_PAGADO->value)->first()->id;
                }

                $installment->save();
                $installmentsUpdated[] = $installment;



                // Crear el registro de pago
                $payment = Payment::create([
                    'credit_installment_id' => $installment->id,
                    'payment_type_id' => $paymentType->id,
                    'user_id' => $credit->user->id,
                    'cash_closing_id' => $activeCashClosing?->id,
                    'amount' => $paymentForThisInstallment,
                    'payment_date' => now(),
                    'description' => $validated['notes'] ?? "Pago avanzado - Cuota #{$installment->number}",
                ]);

                $cashBox->current_balance += $paymentForThisInstallment;
                $cashBox->save();

                $paymentsCreated[] = $payment;

                // Registrar en caja
                $transactionHelper = new TransactionHelper();
                $transactionHelper->registerPayment($payment);

                // Reducir el monto restante
                $remainingAmount -= $paymentForThisInstallment;
            }

            // Actualizar el crédito
            $credit->paid_amount += ($totalAmount - $remainingAmount);

            // Verificar si el crédito está completamente pagado y cambiar a CANCELADO
            if ($credit->paid_amount >= $credit->total_amount) {
                $credit->status_id = Status::where('slug', StatusEnum::CANCELADO->value)->first()->id;
            }

            $credit->save();

            DB::commit();

            return $this->successResponse(CreditResource::make($credit));
        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Error al procesar el pago avanzado: ' . $e->getMessage(), 500);
        }
    }
}
