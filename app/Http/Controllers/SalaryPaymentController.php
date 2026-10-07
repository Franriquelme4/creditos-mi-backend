<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryPaymentStoreRequest;
use App\Http\Resources\SalaryPaymentCollection;
use App\Http\Resources\SalaryPaymentResource;
use App\Models\Salary;
use App\Models\SalaryPayment;
use App\Services\SalaryPaymentService;
use App\Traits\ApiGeneralResponser;
use Carbon\Carbon;
use App\Traits\Indexable;
use App\Http\Requests\IndexRequest;

class SalaryPaymentController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return SalaryPayment::class;
    }

    public function getResourceCollection()
    {
        return SalaryPaymentCollection::class;
    }

    /**
     * Listar pagos de salario para un salario específico.
     */
    public function index(IndexRequest $request, Salary $salary)
    {
        $query = SalaryPayment::with(['salary', 'user'])
            ->where('salary_id', $salary->id)
            ->orderByDesc('payment_date')
            ->orderByDesc('id');

        return $this->indexGeneric($request, $query);

        return $this->indexGeneric($request, $query);
    }

    /**
     * Registrar un nuevo pago de salario para un salario específico.
     * Toma todos los movimientos desde el último pago hasta la fecha indicada,
     * los asocia al pago, crea el movimiento de pago final y reinicia el saldo pendiente.
     */
    public function store(SalaryPaymentStoreRequest $request, Salary $salary, SalaryPaymentService $salaryPaymentService)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();

        $paymentDate = Carbon::parse($validated['payment_date']);
        $description = $validated['description'] ?? null;

        $salaryPayment = $salaryPaymentService->createPayment(
            $salary,
            $paymentDate,
            $description,
            $user?->id
        );

        return $this->createdResponse(new SalaryPaymentResource($salaryPayment));
    }

    /**
     * Mostrar un pago de salario específico.
     */
    public function show(SalaryPayment $salaryPayment)
    {
        return $this->successResponse(
            new SalaryPaymentResource($salaryPayment->load(['salary', 'user', 'movements']))
        );
    }
}

