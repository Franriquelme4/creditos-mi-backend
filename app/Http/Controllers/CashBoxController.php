<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Helpers\TransactionHelper;
use App\Http\Requests\CashTransactionStoreRequest;
use App\Http\Requests\IndexRequest;
use App\Http\Resources\CashBoxCollection;
use App\Http\Resources\CashBoxResource;
use App\Http\Resources\PaymentCollection;
use App\Http\Resources\PaymentResource;
use App\Models\CashBox;
use App\Models\CashClosing;
use App\Models\CashTransaction;
use App\Models\Payment;
use App\Models\Status;
use App\Traits\ApiGeneralResponser;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashBoxController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return CashBox::class;
    }

    public function getResourceCollection()
    {
        return CashBoxCollection::class;
    }

    public function index(IndexRequest $request)
    {
        $query = CashBox::with('user.person')
            ->where('name', 'CAJA_COBRANZA')
            ->whereHas('user', fn ($q) => $q->role('cobranza'));

        return $this->indexGeneric($request, $query);
    }



    /**
     * Obtener información de la caja principal
     */
    public function getCashBoxInfo()
    {
        $cashBox = CashBox::where('is_active', true)->first();

        if (!$cashBox) {
            return $this->errorResponse('No se encontró una caja activa', 404);
        }

        // Estadísticas del día
        $today = Carbon::today();
        $todayTransactions = CashTransaction::where('cash_box_id', $cashBox->id)
            ->whereDate('transaction_date', $today)
            ->get();

        $todayIncome = $todayTransactions->where('type', 'income')->sum('amount');
        $todayExpense = $todayTransactions->where('type', 'expense')->sum('amount');
        $todayNet = $todayIncome - $todayExpense;

        return $this->successResponse([
            'cash_box' => [
                'id' => $cashBox->id,
                'name' => $cashBox->name,
                'current_balance' => $cashBox->current_balance,
                'description' => $cashBox->description,
                'responsible_user' => $cashBox->user->name ?? null,
            ],
            'today_summary' => [
                'date' => $today->format('Y-m-d'),
                'total_income' => $todayIncome,
                'total_expense' => $todayExpense,
                'net_movement' => $todayNet,
                'transactions_count' => $todayTransactions->count(),
            ]
        ]);
    }

    /**
     * Registrar una transacción manual de caja
     */
    public function registerTransaction(CashTransactionStoreRequest $request)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();


            $transactionHelper = new TransactionHelper();
            $transaction = $transactionHelper->registerTransaction($validated);

            DB::commit();

            return $this->successResponse([
                'message' => 'Transacción registrada correctamente',
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Error al registrar la transacción: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Obtener historial de transacciones
     */
    public function getTransactionHistory(Request $request)
    {
        $cashBoxId = $request->get('cash_box_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $type = $request->get('type'); // income, expense
        $concept = $request->get('concept');
        $perPage = $request->get('per_page', 15);

        $query = CashTransaction::with(['user', 'cashBox'])
            ->when($cashBoxId, function ($query, $cashBoxId) {
                return $query->where('cash_box_id', $cashBoxId);
            })
            ->when($startDate, function ($query, $startDate) {
                return $query->whereDate('transaction_date', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                return $query->whereDate('transaction_date', '<=', $endDate);
            })
            ->when($type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($concept, function ($query, $concept) {
                return $query->where('concept', $concept);
            })
            ->orderBy('transaction_date', 'desc');

        $transactions = $query->paginate($perPage);

        $summary = [
            'total_income' => $query->clone()->where('type', 'income')->sum('amount'),
            'total_expense' => $query->clone()->where('type', 'expense')->sum('amount'),
            'total_transactions' => $query->clone()->count(),
        ];
        $summary['net_movement'] = $summary['total_income'] - $summary['total_expense'];

        return $this->successResponse([
            'transactions' => $transactions->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'type_spanish' => $transaction->type_in_spanish,
                    'concept' => $transaction->concept,
                    'concept_spanish' => $transaction->concept_in_spanish,
                    'amount' => $transaction->amount,
                    'previous_balance' => $transaction->previous_balance,
                    'new_balance' => $transaction->new_balance,
                    'description' => $transaction->description,
                    'transaction_date' => $transaction->transaction_date->format('Y-m-d H:i:s'),
                    'user' => $transaction->user->name,
                    'reference_type' => $transaction->reference_type,
                    'reference_id' => $transaction->reference_id,
                ];
            }),
            'pagination' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ],
            'summary' => $summary,
        ]);
    }

    /**
     * Obtener estadísticas de caja por período
     */
    public function getCashStatistics(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        $cashBoxId = $request->get('cash_box_id');

        $query = CashTransaction::whereBetween('transaction_date', [$startDate, $endDate]);

        if ($cashBoxId) {
            $query->where('cash_box_id', $cashBoxId);
        }

        // Estadísticas por tipo
        $incomeStats = $query->clone()->where('type', 'income')->get();
        $expenseStats = $query->clone()->where('type', 'expense')->get();

        // Estadísticas por concepto
        $conceptStats = $query->clone()
            ->select('concept', 'type', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->groupBy('concept', 'type')
            ->get()
            ->groupBy('concept');

        // Estadísticas diarias
        $dailyStats = $query->clone()
            ->select(
                DB::raw('DATE(transaction_date) as date'),
                'type',
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy(DB::raw('DATE(transaction_date)'), 'type')
            ->orderBy('date')
            ->get()
            ->groupBy('date');

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'totals' => [
                'total_income' => $incomeStats->sum('amount'),
                'total_expense' => $expenseStats->sum('amount'),
                'net_movement' => $incomeStats->sum('amount') - $expenseStats->sum('amount'),
                'income_count' => $incomeStats->count(),
                'expense_count' => $expenseStats->count(),
            ],
            'by_concept' => $conceptStats->map(function ($items, $concept) {
                $income = $items->where('type', 'income')->first();
                $expense = $items->where('type', 'expense')->first();

                return [
                    'concept' => $concept,
                    'income' => [
                        'count' => $income->count ?? 0,
                        'total' => $income->total ?? 0,
                    ],
                    'expense' => [
                        'count' => $expense->count ?? 0,
                        'total' => $expense->total ?? 0,
                    ],
                ];
            })->values(),
            'daily_stats' => $dailyStats->map(function ($items, $date) {
                $income = $items->where('type', 'income')->first();
                $expense = $items->where('type', 'expense')->first();

                return [
                    'date' => $date,
                    'income' => $income->total ?? 0,
                    'expense' => $expense->total ?? 0,
                    'net' => ($income->total ?? 0) - ($expense->total ?? 0),
                    'transactions' => ($income->count ?? 0) + ($expense->count ?? 0),
                ];
            })->values(),
        ]);
    }

    /**
     * Registrar depósito (ingreso)
     */
    public function registerDeposit(Request $request)
    {
        $request->validate([
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        return $this->registerTransaction(new CashTransactionStoreRequest([
            'cash_box_id' => $request->cash_box_id,
            'type' => 'income',
            'concept' => 'deposit',
            'amount' => $request->amount,
            'description' => $request->description,
        ]));
    }

    /**
     * Registrar retiro (egreso)
     */
    public function registerWithdrawal(Request $request)
    {
        $request->validate([
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        return $this->registerTransaction(new CashTransactionStoreRequest([
            'cash_box_id' => $request->cash_box_id,
            'type' => 'expense',
            'concept' => 'withdrawal',
            'amount' => $request->amount,
            'description' => $request->description,
        ]));
    }

    public function getCobranzaPayment($id)
    {
        try {
            // Buscar la caja por ID
            $cashBox = CashBox::where('id', $id)
                ->first();

            $totalPayments = Payment::where('cash_closing_id', $cashBox->activeClosing()->id)->count();

            $response = [
                'cash_box' => new CashBoxResource($cashBox),
                'active_closing' => $cashBox->activeClosing(),
                'total_payments' => $totalPayments,
            ];
            return $this->successResponse($response);
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error al obtener la información de la caja: ' . $e->getMessage(),
                500
            );
        }
    }

    public function closeCobranza($id)
    {
        $cashBox = CashBox::find($id);
        $activeClosing = $cashBox->activeClosing();

        $activeClosing->update([
            'closing_balance' => $cashBox->current_balance,
            'closing_date' => now(),
            'status_id' => Status::where('slug', StatusEnum::CERRADO)->first()->id,
            'notes' => 'Caja cerrada',
        ]);

        $cashBox->update([
            'current_balance' => 0,
        ]);

        CashClosing::create([
            'user_id' => $cashBox->user_id,
            'opening_balance' => $cashBox->current_balance,
            'opening_date' => now(),
            'notes' => 'Caja abierta',
            'cash_box_id' => $cashBox->id,
            'status_id' => Status::where('slug', StatusEnum::ABIERTO)->first()->id,
        ]);

        return $this->successResponse($cashBox);
    }
}
