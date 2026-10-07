<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryAdvanceRequest;
use App\Http\Requests\SalaryMovementStoreRequest;
use App\Http\Resources\SalaryMovementResource;
use App\Models\EmployeeLoan;
use App\Models\Salary;
use App\Models\SalaryMovement;
use App\Helpers\TransactionHelper;
use App\Traits\ApiGeneralResponser;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SalaryMovementController extends Controller
{
    use ApiGeneralResponser;

    /**
     * Listado de movimientos de salario.
     * Se puede filtrar por salary_id.
     */
    public function index(Request $request)
    {
        // tienen que ser todos los movimiento que estes despues del ultimo pago del salario
        $salary = Salary::findOrFail($request->input('salary_id'));
        $query = SalaryMovement::with(['salary', 'user'])
            ->where('movement_date', '>=', $salary->last_payment_date)
            ->orderByDesc('movement_date')
            ->orderByDesc('id');

        if ($request->filled('salary_id')) {
            $query->where('salary_id', $request->input('salary_id'));
        }

        $movements = $query->get();

        return $this->successResponse(SalaryMovementResource::collection($movements));
    }

    /**
     * Crear un nuevo movimiento de salario (pago, adelanto, ajuste).
     */
    public function store(SalaryMovementStoreRequest $request)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();

        return DB::transaction(function () use ($validated, $user) {
            $salary = Salary::findOrFail($validated['salary_id']);

            $employeeLoan = null;
            if (($validated['type'] ?? null) === 'loan_installment') {
                $employeeLoan = EmployeeLoan::query()
                    ->where('id', $validated['employee_loan_id'])
                    ->where('salary_id', $salary->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($employeeLoan->status !== 'active') {
                    abort(422, 'El préstamo no está activo.');
                }

                if (($employeeLoan->remaining_amount ?? 0) < (int) $validated['amount']) {
                    abort(422, 'La cuota supera el saldo pendiente del préstamo.');
                }
            }

            $movement = SalaryMovement::create([
                'salary_id' => $salary->id,
                'user_id' => $user?->id,
                'employee_loan_id' => $validated['employee_loan_id'] ?? null,
                'amount' => $validated['amount'],
                'type' => $validated['type'],
                'movement_date' => $validated['movement_date'],
                'description' => $validated['description'] ?? null,
            ]);

            // Actualizar saldo pendiente (reduce el neto a pagar)
            if (in_array($movement->type, ['payment', 'advance', 'loan_installment'], true)) {
                $salary->pending_amount = max(0, $salary->pending_amount - $movement->amount);
            }

            // Evitar que una cuota de préstamo afecte el rango de liquidación del salario
            if ($movement->type !== 'loan_installment') {
                $salary->last_payment_date = $movement->movement_date;
            }
            $salary->save();

            // Reflejar el pago de cuota en el préstamo (sin afectar caja directamente)
            if ($movement->type === 'loan_installment' && $employeeLoan) {
                $employeeLoan->remaining_amount = (int) $employeeLoan->remaining_amount - (int) $movement->amount;
                if ($employeeLoan->remaining_amount <= 0) {
                    $employeeLoan->remaining_amount = 0;
                    $employeeLoan->status = 'paid';
                }
                $employeeLoan->save();
            }

            // Registrar movimiento en caja SOLO si es un egreso real
            if (in_array($movement->type, ['payment', 'advance'], true)) {
                $transactionHelper = new TransactionHelper();
                $transactionHelper->registerSalaryMovement($movement);
            }

            return $this->createdResponse(new SalaryMovementResource($movement->load(['salary', 'user', 'employeeLoan'])));
        });
    }

    /**
     * Mostrar un movimiento específico.
     */
    public function show(SalaryMovement $salaryMovement)
    {
        return $this->successResponse(new SalaryMovementResource($salaryMovement->load(['salary', 'user'])));
    }

    /**
     * Registrar un adelanto de salario para un salario específico.
     */
    public function advance(SalaryAdvanceRequest $request, Salary $salary)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();

        $movement = SalaryMovement::create([
            'salary_id' => $salary->id,
            'user_id' => $user?->id,
            'amount' => $validated['amount'],
            'type' => 'advance',
            'movement_date' => $validated['movement_date'],
            'description' => $validated['description'] ?? null,
        ]);

        $transactionHelper = new TransactionHelper();
        $transactionHelper->registerSalaryMovement($movement);

        $salary->pending_amount = $salary->pending_amount - $movement->amount;
        $salary->save();

        return $this->createdResponse(new SalaryMovementResource($movement->load(['salary', 'user'])));
    }
}

