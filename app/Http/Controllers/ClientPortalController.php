<?php

namespace App\Http\Controllers;

use App\Enum\StatusEnum;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    public function index(Request $request)
    {
        $document = trim((string) $request->query('documento', ''));
        $client = null;
        $notFound = false;
        $totals = [
            'credits_count' => 0,
            'total_amount' => 0,
            'paid_amount' => 0,
            'remaining_amount' => 0,
            'overdue_count' => 0,
        ];

        if ($document !== '') {
            $client = Client::where('document', $document)
                ->with([
                    'credits' => function ($q) {
                        $q->whereHas('status', fn($s) => $s->whereIn('slug', [
                            StatusEnum::ACTIVO->value,
                            StatusEnum::COMPLETO->value,
                            StatusEnum::MOROSO->value,
                        ]))
                            ->with([
                                'status',
                                'installments' => fn($i) => $i->orderBy('number')->with([
                                    'status',
                                    'payments' => fn($p) => $p->orderBy('created_at'),
                                ]),
                            ])
                            ->orderBy('id', 'desc');
                    },
                ])
                ->first();

            if (!$client) {
                $notFound = true;
            } else {
                foreach ($client->credits as $credit) {
                    $totals['credits_count']++;
                    $totals['total_amount'] += $credit->total_amount;
                    $totals['paid_amount'] += $credit->paid_amount;
                    $totals['remaining_amount'] += $credit->total_amount - $credit->paid_amount;
                    foreach ($credit->installments as $installment) {
                        if ($installment->status?->slug === StatusEnum::VENCIDO->value) {
                            $totals['overdue_count']++;
                        }
                    }
                }
            }
        }

        return view('client-portal', [
            'document' => $document,
            'client' => $client,
            'notFound' => $notFound,
            'totals' => $totals,
        ]);
    }
}
