<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Http\Resources\CreditResource;
use App\Models\CashBox;
use App\Models\Client;
use App\Models\Credit;
use App\Models\InstallmentType;
use App\Models\Payment;
use App\Models\Status;
use App\Traits\ApiGeneralResponser;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiGeneralResponser;
    public function getStatistics()
    {
        $credits = Credit::where('status_id', Status::where('slug', StatusEnum::ACTIVO->value)->first()->id)->get();

        $totalClients = Client::count();
        $totalCredits = $credits->count();
        $totalAmount = $credits->sum('amount');
        $totalTotalAmount = $credits->sum('total_amount');

        // Total pagado hoy desde la tabla payments

        $totalPaidAmount = CashBox::where('name', 'CAJA_COBRANZA')->get()->sum('current_balance');
        $totalPendingAmount = $totalTotalAmount - $credits->sum('paid_amount');

        $cashBox = CashBox::where('slug', 'caja-principal')->first()->current_balance;

        $totalCreditsByInstallmentType = InstallmentType::withCount('credits')->get()->map(function ($installmentType) {
            return [
                'installment_type' => $installmentType->name,
                'total_credits' => $installmentType->credits_count,
            ];
        });

        $totalAmountByInstallmentType = InstallmentType::withSum('credits', 'total_amount')->get()->map(function ($installmentType) {
            return [
                'installment_type' => $installmentType->name,
                'total_amount' => $installmentType->credits_sum_total_amount,
            ];
        });

        // ultimos 5 creditos
        $latestCredits = Credit::with('client', 'installmentType', 'status')->orderBy('created_at', 'desc')->take(5)->get();

        return $this->successResponse([
            'total_clients' => $totalClients,
            'total_credits' => $totalCredits,
            'total_amount' => $totalAmount,
            'total_paid_amount' => $totalPaidAmount,
            'total_pending_amount' => $totalPendingAmount,
            'total_credits_by_installment_type' => $totalCreditsByInstallmentType,
            'total_amount_by_installment_type' => $totalAmountByInstallmentType,
            'latest_credits' => CreditResource::collection($latestCredits),
            'current_balance' => $cashBox,
        ]);
    }
}
