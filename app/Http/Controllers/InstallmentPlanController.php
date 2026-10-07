<?php

namespace App\Http\Controllers;

use App\Enum\PlansTypeEnum;
use App\Http\Requests\CalculateAdjustmentRequest;
use App\Models\InstallmentPlan;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\InstallmentPlanResource;
use App\Http\Resources\InstallmentPlanCollection;
use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\InstallmentPlanStoreRequest;
use App\Http\Requests\InstallmentPlanUpdateRequest;
use App\Http\Requests\SearchPlanRequest;
use App\Models\InstallmentType;
use Illuminate\Support\Facades\Log;

class InstallmentPlanController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return InstallmentPlan::class;
    }

    public function getResourceCollection()
    {
        return InstallmentPlanCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = InstallmentPlan::with('installmentType')->orderBy('principal_amount', 'asc');
        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(InstallmentPlan $installmentPlan)
    {
        $installmentPlan->load('installmentType');
        return new InstallmentPlanResource($installmentPlan);
    }

    public function store(InstallmentPlanStoreRequest $request)
    {

        $validated = $request->validated();
        $totalAmount = $validated['installment_amount'] * $validated['installment_count'];
        $interestAmount = (($totalAmount - $validated['principal_amount']) / $validated['principal_amount']) * 100;

        $existingPlan = InstallmentPlan::where('principal_amount', $validated['principal_amount'])
            ->where('installment_type_id', $validated['installment_type_id'])
            ->first();
        if ($existingPlan) {
            return $this->errorResponse('Ya existe un plan con el mismo monto y el mismo tipo de plan', 400);
        }

        $installmentPlan = InstallmentPlan::create([
            'principal_amount' => $validated['principal_amount'],
            'installment_amount' => $validated['installment_amount'],
            'installment_count' => $validated['installment_count'],
            'total_amount' => $totalAmount,
            'installment_type_id' => $validated['installment_type_id'],
            'interest_amount' => $interestAmount,
            'adjustment' => $validated['adjustment'],
        ]);
        $installmentPlan->load('installmentType');
        return new InstallmentPlanResource($installmentPlan);
    }

    public function update(InstallmentPlan $installmentPlan, InstallmentPlanUpdateRequest $request)
    {
        info($installmentPlan);

        $validated = $request->validated();
        $totalAmount = $validated['installment_amount'] * $validated['installment_count'];
        $interestAmount = (($totalAmount - $validated['principal_amount']) / $validated['principal_amount']) * 100;
        $installmentPlan = InstallmentPlan::updateOrCreate([
            'id' => $installmentPlan->id
        ], [
            'principal_amount' => $validated['principal_amount'],
            'installment_amount' => $validated['installment_amount'],
            'installment_count' => $validated['installment_count'],
            'total_amount' => $totalAmount,
            'installment_type_id' => $validated['installment_type_id'],
            'interest_amount' => $interestAmount,
        ]);
        return new InstallmentPlanResource($installmentPlan);
    }

    public function destroy(InstallmentPlan $installmentPlan)
    {
        $installmentPlan->delete();
        return response()->json(['message' => 'Installment Plan deleted successfully']);
    }

    // obtener un array de todos los (principal_amount) no debe de existir repetidos
    public function getInstallmentPlans()
    {
        $installmentPlans = InstallmentPlan::select('principal_amount')->distinct()->orderBy('principal_amount', 'asc')->get();
        return $this->successResponse($installmentPlans);
    }

    public function searchPlan(SearchPlanRequest $request)
    {
        $validated = $request->validated();
        $installmentPlans = InstallmentPlan::where('principal_amount', $validated['amount'])->where('installment_type_id', $validated['installment_type_id'])->first();
        if (!$installmentPlans) {
            return $this->errorResponse('No se encontró un plan con el monto y el tipo de plan especificados', 404);
        }
        return $this->successResponse(InstallmentPlanResource::make($installmentPlans));
    }

    public function calculateAdjustment(CalculateAdjustmentRequest $request)
    {
        $validated = $request->validated();
        $installmentType = InstallmentType::where('slug', PlansTypeEnum::DIARIO->value)->first();
        $installmentPlans = InstallmentPlan::where('principal_amount', $validated['amount'])->where('installment_type_id', $installmentType->id)->first();
        if (!$installmentPlans) {
            return $this->errorResponse('No se puede calcular el ajuste', 404);
        } else {
            $adjustment = $installmentPlans->total_amount - ($validated['installment_amount'] * $validated['installment_count']);
            return $this->successResponse($adjustment);
        }
    }
}
