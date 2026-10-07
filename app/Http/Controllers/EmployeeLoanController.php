<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeLoanInstallmentStoreRequest;
use App\Http\Requests\EmployeeLoanStoreRequest;
use App\Http\Resources\EmployeeLoanCollection;
use App\Http\Resources\EmployeeLoanResource;
use App\Http\Resources\SalaryMovementResource;
use App\Models\CashBox;
use App\Enum\StatusEnum;
use App\Models\EmployeeLoan;
use App\Models\Status;
use App\Models\Salary;
use App\Models\SalaryMovement;
use App\Traits\ApiGeneralResponser;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeLoanController extends Controller
{
    use ApiGeneralResponser;

    /**
     * Listar préstamos para un salario específico.
     */
    public function index(Salary $salary)
    {
        $loans = EmployeeLoan::query()
            ->with(['salary.user', 'user'])
            ->where('salary_id', $salary->id)
            ->where('status_id', Status::where('slug', StatusEnum::ACTIVO->value)->first()->id)
            ->orderByDesc('disbursed_at')
            ->orderByDesc('id')
            ->get();

        return $this->successResponse(EmployeeLoanResource::collection($loans));
    }

    /**
     * Crear un préstamo sin interés para un salario específico.
     * Registra el desembolso como egreso en caja principal.
     */
    public function store(EmployeeLoanStoreRequest $request, Salary $salary)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();
        if (!$user) {
            abort(401, 'No autenticado.');
        }

        $disbursedAt = Carbon::parse($validated['disbursed_at'])->toDateString();

        $loan = DB::transaction(function () use ($salary, $validated, $user, $disbursedAt) {
            $loan = EmployeeLoan::create([

                'salary_id' => $salary->id,
                'user_id' => $user?->id,
                'principal_amount' => $validated['principal_amount'],
                'remaining_amount' => $validated['principal_amount'],
                'disbursed_at' => $disbursedAt,
                'installments_count' => $validated['installments_count'] ?? null,
                'status_id' => Status::where('slug', StatusEnum::ACTIVO->value)->first()->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            $cashBox = CashBox::query()->where('slug', 'caja-principal')->lockForUpdate()->first();
            if (!$cashBox) {
                abort(422, 'No existe la caja principal (slug: caja-principal).');
            }

            $cashBox->processTransaction(
                type: 'expense',
                concept: 'employee_loan_disbursement',
                amount: (int) $loan->principal_amount,
                userId: (int) $user->id,
                description: "Préstamo a empleado (salario #{$salary->id}) - préstamo #{$loan->id}" . ($loan->notes ? " - {$loan->notes}" : ''),
            );

            return $loan;
        });

        return $this->createdResponse(new EmployeeLoanResource($loan->load(['salary.user', 'user'])));
    }

    /**
     * Mostrar un préstamo específico.
     */
    public function show(EmployeeLoan $employeeLoan)
    {
        return $this->successResponse(new EmployeeLoanResource($employeeLoan->load(['salary.user', 'user'])));
    }

    /**
     * Registrar una cuota de un préstamo, descontándola del pago de salario.
     * NO registra movimiento en caja (es un descuento interno del neto).
     */
    public function storeInstallment(EmployeeLoanInstallmentStoreRequest $request, EmployeeLoan $employeeLoan)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();
        if (!$user) {
            abort(401, 'No autenticado.');
        }

        $result = DB::transaction(function () use ($employeeLoan, $validated, $user) {
            $loan = EmployeeLoan::query()->lockForUpdate()->findOrFail($employeeLoan->id);

            if ($loan->status_id !== Status::where('slug', StatusEnum::ACTIVO->value)->first()->id) {
                abort(422, 'El préstamo no está activo.');
            }

            $amount = (int) $validated['amount'];
            if (($loan->remaining_amount ?? 0) < $amount) {
                abort(422, 'La cuota supera el saldo pendiente del préstamo.');
            }

            $salary = Salary::query()->lockForUpdate()->findOrFail($loan->salary_id);

            $movement = SalaryMovement::create([
                'salary_id' => $salary->id,
                'salary_payment_id' => null,
                'employee_loan_id' => $loan->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => 'loan_installment',
                'movement_date' => Carbon::parse($validated['movement_date'])->toDateString(),
                'description' => $validated['description'] ?? 'Cuota de préstamo',
            ]);

            // Descuenta del neto del salario (pending_amount) sin afectar last_payment_date
            $salary->pending_amount = max(0, (int) $salary->pending_amount - $amount);
            $salary->save();

            // Actualiza saldo del préstamo
            $loan->remaining_amount = (int) $loan->remaining_amount - $amount;
            if ($loan->remaining_amount <= 0) {
                $loan->remaining_amount = 0;
                $loan->status_id = Status::where('slug', StatusEnum::PAGADO->value)->first()->id;
            }
            $loan->save();

            return $movement;
        });

        return $this->createdResponse(new SalaryMovementResource($result->load(['salary', 'user', 'employeeLoan'])));
    }
}

