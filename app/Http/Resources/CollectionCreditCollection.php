<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CollectionCreditCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $credits = CollectionCreditResource::collection($this->collection);

        // Calcular resumen de totales
        $totalCredits = $credits->count();
        $totalTodayAmount = $credits->sum(function ($credit) {
            return $credit['installments']['today_amount'];
        });
        $totalOverdueAmount = $credits->sum(function ($credit) {
            return $credit['installments']['overdue_amount'];
        });
        $totalPendingAmount = $credits->sum(function ($credit) {
            return $credit['installments']['total_pending_amount'];
        });

        return [
            'data' => $credits,
            'summary' => [
                'total_credits' => $totalCredits,
                'total_today_amount' => $totalTodayAmount,
                'total_overdue_amount' => $totalOverdueAmount,
                'total_pending_amount' => $totalPendingAmount,
                'today_installments_count' => $credits->sum(function ($credit) {
                    return count($credit['installments']['today']);
                }),
                'overdue_installments_count' => $credits->sum(function ($credit) {
                    return count($credit['installments']['overdue']);
                }),
                'total_pending_installments_count' => $credits->sum(function ($credit) {
                    return $credit['installments']['total_pending'];
                }),
            ],
            'metadata' => [
                'generated_at' => now()->toISOString(),
                'timezone' => config('app.timezone'),
                'date' => now()->format('Y-m-d'),
            ]
        ];
    }
}
