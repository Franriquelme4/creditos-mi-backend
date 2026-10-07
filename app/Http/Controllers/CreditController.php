<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Helpers\CreditInstallmentHelper;
use App\Helpers\TransactionHelper;
use App\Http\Requests\CreditReinvestmentStore;
use App\Models\Credit;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\CreditResource;
use App\Http\Resources\CreditCollection;
use App\Http\Requests\CreditStoreRequest;
use App\Http\Requests\CreditUpdateRequest;
use App\Http\Requests\IndexRequest;
use App\Models\Client;
use App\Models\CreditInstallment;
use App\Models\InstallmentPlan;
use App\Models\Status;
use League\CommonMark\Normalizer\SlugNormalizer;

class CreditController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return Credit::class;
    }

    public function getResourceCollection()
    {
        return CreditCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $query = Credit::with(['user', 'client', 'installmentPlan', 'installmentType', 'status']);

        $relationColumnMapping = [
            'client_name' => 'client.name',
            'client_last_name' => 'client.last_name',
            'slug' => 'status.slug',
        ];

        return $this->indexGeneric($request, $query, CreditCollection::class, $relationColumnMapping);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreditStoreRequest $request)
    {
        $validated = $request->validated();

        $installmentPlan = InstallmentPlan::find($validated['installment_plan_id']);

        $client = Client::find($validated['client_id']);

        $credit = Credit::create([
            'user_id' => $client->user_id,
            'client_id' => $client->id,
            'installment_plan_id' => $validated['installment_plan_id'],
            'installment_type_id' => $installmentPlan->installment_type_id,
            'status_id' => Status::where('slug', StatusEnum::ACTIVO->value)->first()->id,
            'amount' => $installmentPlan->principal_amount,
            'total_amount' => $installmentPlan->total_amount + $installmentPlan->adjustment,
            'paid_amount' => 0,
            'fee_amount' => $installmentPlan->installment_amount,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['start_date'],
            'description' => $validated['description'] ?? null,
            'codebtor_name' => $validated['codebtor_name'] ?? null,
            'codebtor_document' => $validated['codebtor_document'] ?? null,
            'codebtor_address' => $validated['codebtor_address'] ?? null,
        ]);

        $creditInstallment = new CreditInstallmentHelper();
        $creditInstallment->createCreditInstallments($credit);

        $transactionHelper = new TransactionHelper();
        $transactionHelper->registerCreditDisbursement($credit);

        return $this->createdResponse(new CreditResource($credit->load(['user', 'client', 'installmentPlan', 'installmentType', 'status'])));
    }

    /**
     * Display the specified resource.
     */
    public function show(Credit $credit)
    {
        return $this->successResponse(new CreditResource($credit->load(['user', 'client', 'installmentPlan', 'installmentType', 'status'])));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreditUpdateRequest $request, Credit $credit)
    {
        $validated = $request->validated();

        $credit->update($validated);

        return $this->successResponse(new CreditResource($credit->load(['user', 'client', 'installmentPlan', 'installmentType', 'status'])));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Credit $credit)
    {
        $credit->delete();

        return $this->successResponse(['message' => 'Crédito eliminado con éxito']);
    }

    /**
     * Get credits by client
     */
    public function getByClient($clientId)
    {
        $credits = Credit::with(['user', 'installmentPlan', 'installmentType', 'status'])
            ->where('client_id', $clientId)
            ->get();

        return $this->successResponse(CreditResource::collection($credits));
    }

    /**
     * Get credits by user
     */
    public function getByUser($userId)
    {
        $credits = Credit::with(['client', 'installmentPlan', 'installmentType', 'status'])
            ->where('user_id', $userId)
            ->get();

        return $this->successResponse(CreditResource::collection($credits));
    }

    /**
     * Update payment amount
     */
    public function updatePayment(Request $request, Credit $credit)
    {
        $request->validate([
            'payment_amount' => 'required|numeric|min:0|max:' . $credit->remaining_amount
        ]);

        $credit->increment('paid_amount', $request->payment_amount);

        // Verificar si el crédito está completamente pagado y cambiar a CANCELADO
        if ($credit->paid_amount >= $credit->total_amount) {
            $credit->status_id = Status::where('slug', StatusEnum::CANCELADO->value)->first()->id;
            $credit->save();
        }

        return $this->successResponse(new CreditResource($credit->load(['user', 'client', 'installmentPlan', 'installmentType', 'status'])));
    }

    public function reinvestmentCredits(CreditReinvestmentStore $request)
    {

        $validated = $request->validated();

        $credit = Credit::find($validated['credit_id']);

        $installmentPlan = InstallmentPlan::find($validated['installment_plan_id']);

        // poner el credito como cancelado y todas las cuotas como pagadas
        $credit->status_id = Status::where('slug', StatusEnum::CANCELADO->value)->first()->id;
        $balance = $credit->total_amount - $credit->paid_amount;


        $credit->paid_amount = $credit->total_amount;
        $credit->description = $validated['description'] ?? null;

        $creditsInstallments = CreditInstallment::where('credit_id', $credit->id)->get();

        foreach ($creditsInstallments as $creditInstallment) {
            $creditInstallment->status_id = Status::where('slug', StatusEnum::PAGADO->value)->first()->id;
            $creditInstallment->paid_amount = $creditInstallment->amount;
            $creditInstallment->save();
        }

        $credit->save();

        $credit = Credit::create([
            'user_id' => $credit->user_id,
            'client_id' => $credit->client_id,
            'installment_plan_id' => $validated['installment_plan_id'],
            'installment_type_id' => $validated['installment_type_id'],
            'status_id' => Status::where('slug', StatusEnum::ACTIVO->value)->first()->id,
            'amount' => $installmentPlan->principal_amount,
            'total_amount' => $installmentPlan->total_amount + $installmentPlan->adjustment,
            'paid_amount' => 0,
            'fee_amount' => $installmentPlan->installment_amount,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['start_date'],
            'description' => $validated['description'] ?? null,
            'codebtor_name' => $credit->codebtor_name,
            'codebtor_document' => $credit->codebtor_document,
            'codebtor_address' => $credit->codebtor_address,
        ]);

        $creditInstallment = new CreditInstallmentHelper();
        $creditInstallment->createCreditInstallments($credit);

        $amount = $credit->amount - $balance;

        $transactionHelper = new TransactionHelper();
        $transactionHelper->registerCreditReinvestment($credit, $amount);

        return $this->createdResponse(new CreditResource($credit->load(['user', 'client', 'installmentPlan', 'installmentType', 'status'])));
    }

    public function getCreditStatistics()
    {

        $activeCredits = Credit::where('status_id', Status::where('slug', StatusEnum::ACTIVO->value)->first()->id)->get();

        $totalActiveCredits = $activeCredits->count();

        $totalActiveCreditsAmount = $activeCredits->sum('amount');

        $totalActiveCreditsTotalAmount = $activeCredits->sum('total_amount');

        $totalInterestAmount = $totalActiveCreditsTotalAmount - $totalActiveCreditsAmount;

        return $this->successResponse(['total_active_credits' => $totalActiveCredits, 'total_active_credits_amount' => $totalActiveCreditsAmount, 'total_active_credits_total_amount' => $totalActiveCreditsTotalAmount, 'total_interest_amount' => $totalInterestAmount]);
    }
}
