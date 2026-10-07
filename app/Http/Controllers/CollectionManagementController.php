<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Models\CashBox;
use App\Models\Client;
use App\Models\Credit;
use App\Models\CreditInstallment;
use App\Traits\ApiGeneralResponser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use Carbon\Carbon;

class CollectionManagementController extends Controller
{
    use ApiGeneralResponser;


    public function getCollectionsByDate(Request $request)
    {
        $user = Auth::user();

        // Supervisor/admin/secretaria pueden ver la cobranza de otro cobrador vía ?user_id=
        // Un cobrador normal solo ve la suya.
        $targetUserId = $user->id;
        if ($request->filled('user_id') && $user->hasRole(['admin', 'supervisor', 'secretaria'])) {
            $targetUserId = (int) $request->input('user_id');
        }

        $totalAmount = 0;
        $totalInstallments = 0;

        // Total cobrado hoy por el cobrador seleccionado
        $totalCollectedToday = Payment::where('user_id', $targetUserId)
            ->whereDate('payment_date', today())
            ->sum('amount');

        // Get all clients associated with the logged user and their active credits
        // $credits = Credit::whereHas('client', function ($query) use ($user) {
        //     $query->where('user_id', $user->id);
        // })
        //     ->whereHas('status', function ($query) {
        //         $query->where('slug', StatusEnum::ACTIVO->value);
        //     })
        //     ->with([
        //         'client',
        //         'installments' => function ($query) {
        //             // Filter installments that are overdue or partially paid
        //             $query->whereHas('status', function ($statusQuery) {
        //                 $statusQuery->whereIn('slug', [StatusEnum::VENCIDO->value, StatusEnum::PARCIALMENTE_PAGADO->value]);
        //             })
        //                 ->with('status');
        //         },
        //         'installments.payments'
        //     ])
        //     ->get();

        $hoy = Carbon::today(config('app.timezone'));

        $credits = Credit::query()
            ->whereHas('client', fn($q) => $q->where('user_id', $targetUserId))
            ->whereHas('status', fn($q) => $q->where('slug', StatusEnum::ACTIVO->value))
            ->with([
                'client',
                // Solo cargar cuotas vencidas o parcialmente pagadas con vencimiento hoy o anterior
                'installments' => function ($q) use ($hoy) {
                    $q->whereHas('status', fn($s) => $s->where('slug', StatusEnum::VENCIDO->value))
                        ->orWhere(function ($q2) use ($hoy) {
                            $q2->whereHas('status', fn($s) => $s->where('slug', StatusEnum::PARCIALMENTE_PAGADO->value))
                                ->whereDate('expiration_date', '<=', $hoy);
                        })
                        ->with(['status', 'payments']);
                },
            ])
            ->get();

        // Group credits by client
        $clientsData = [];

        $investmentTotalPaidAmount = 0;
        $investmentTotalAmount = 0;
        $paymentTotalAmount = 0;

        foreach ($credits as $credit) {
            $clientId = $credit->client_id;

            if (!isset($clientsData[$clientId])) {
                $clientsData[$clientId] = [
                    'total_amount' => 0,
                    'total_installments' => 0,
                    'client' => [
                        'id' => $credit->client->id,
                        'name' => $credit->client->name,
                        'last_name' => $credit->client->last_name,
                        'full_name' => $credit->client->full_name,
                        'document' => $credit->client->document,
                        'email' => $credit->client->email,
                        'phone' => $credit->client->phone,
                        'address' => $credit->client->address,
                        'city' => $credit->client->city,
                        'occupation' => $credit->client->occupation,
                        'location_url' => $credit->client->location_url,
                    ],
                    'credits' => []
                ];
            }

            // Prepare installments for this credit
            $creditInstallments = [];
            $creditTotalAmount = 0;
            $creditTotalInstallments = 0;


            $paymentTotalAmount += $credit->paid_amount;
            $investmentTotalAmount += $credit->amount;
            $investmentTotalPaidAmount += $credit->total_amount;

            foreach ($credit->installments as $installment) {
                $remainingAmount = $installment->amount - $installment->paid_amount;

                $creditInstallments[] = [
                    'id' => $installment->id,
                    'credit_id' => $installment->credit_id,
                    'number' => $installment->number,
                    'amount' => $installment->amount,
                    'paid_amount' => $installment->paid_amount,
                    'remaining_amount' => $remainingAmount,
                    'expiration_date' => $installment->expiration_date?->format('Y-m-d'),
                    'status' => [
                        'id' => $installment->status->id,
                        'name' => $installment->status->name,
                        'slug' => $installment->status->slug,
                    ],
                ];

                $creditTotalAmount += $remainingAmount;
                $creditTotalInstallments += 1;
            }

            // Add credit with its installments
            $clientsData[$clientId]['credits'][] = [
                'id' => $credit->id,
                'amount' => $credit->amount, // Monto del crédito
                'total_amount' => $credit->total_amount, // Total del crédito
                'paid_amount' => $credit->paid_amount, // Total pagado
                'remaining_amount' => $credit->total_amount - $credit->paid_amount, // Restante
                'start_date' => $credit->start_date?->format('Y-m-d'),
                'end_date' => $credit->end_date?->format('Y-m-d'),
                'description' => $credit->description,
                'installments' => $creditInstallments, // Cuotas del crédito
                'pending_amount' => $creditTotalAmount, // Total pendiente de cuotas vencidas/parciales
                'pending_installments_count' => $creditTotalInstallments, // Cantidad de cuotas vencidas/parciales
            ];

            // Add to client totals
            $clientsData[$clientId]['total_amount'] += $creditTotalAmount;
            $clientsData[$clientId]['total_installments'] += $creditTotalInstallments;
            // Add to global totals
            $totalAmount += $creditTotalAmount;
            $totalInstallments += $creditTotalInstallments;
        }

        // Convert associative array to indexed array - traer todos los clientes con créditos activos
        $clients = array_values($clientsData);

        $cashBox = CashBox::where('user_id', $targetUserId)->where('name', 'CAJA_COBRANZA')->first();

        $activeClosing = $cashBox?->activeClosing();



        return $this->successResponse([
            'total_amount' => $totalAmount,
            'investment_total_amount' => $investmentTotalAmount,
            'investment_total_paid_amount' => $investmentTotalPaidAmount,
            'payment_total_amount' => $investmentTotalPaidAmount - $paymentTotalAmount,
            'total_installments' => $totalInstallments,
            'cash_box' => $cashBox,
            'clients' => $clients
        ], 200, null, 'Collections data retrieved successfully');
    }
}
