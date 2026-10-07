<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionCreditResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $pendingInstallments = $this->installments;

        $todayInstallments = $pendingInstallments->filter(function ($installment) {
            return $installment->expiration_date->isToday();
        });

        $overdueInstallments = $pendingInstallments->filter(function ($installment) {
            return $installment->expiration_date->isPast() && !$installment->expiration_date->isToday();
        });

        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'remaining_amount' => $this->remaining_amount,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'description' => $this->description,
            'client' => [
                'id' => $this->client->id,
                'name' => $this->client->name,
                'last_name' => $this->client->last_name,
                'full_name' => $this->client->full_name,
                'document' => $this->client->document,
                'phone' => $this->client->phone,
                'address' => $this->client->address,
                'city' => $this->client->city,
            ],
            'status' => [
                'id' => $this->status->id,
                'name' => $this->status->name,
                'slug' => $this->status->slug,
            ],
            'installment_type' => [
                'id' => $this->installmentType->id,
                'name' => $this->installmentType->name,
                'slug' => $this->installmentType->slug,
            ],
            'installment_plan' => [
                'id' => $this->installmentPlan->id,
                'principal_amount' => $this->installmentPlan->principal_amount,
                'installment_amount' => $this->installmentPlan->installment_amount,
                'installment_count' => $this->installmentPlan->installment_count,
                'total_amount' => $this->installmentPlan->total_amount,
            ],
            'installments' => [
                'total_pending' => $pendingInstallments->count(),
                'today' => $todayInstallments->map(function ($installment) {
                    return [
                        'id' => $installment->id,
                        'number' => $installment->number,
                        'amount' => $installment->amount,
                        'paid_amount' => $installment->paid_amount,
                        'expiration_date' => $installment->expiration_date->format('Y-m-d'),
                        'status' => [
                            'id' => $installment->status->id,
                            'name' => $installment->status->name,
                            'slug' => $installment->status->slug,
                        ],
                    ];
                })->values(),
                'overdue' => $overdueInstallments->map(function ($installment) {
                    return [
                        'id' => $installment->id,
                        'number' => $installment->number,
                        'amount' => $installment->amount,
                        'paid_amount' => $installment->paid_amount,
                        'expiration_date' => $installment->expiration_date->format('Y-m-d'),
                        'days_overdue' => $installment->expiration_date->diffInDays(now()),
                        'status' => [
                            'id' => $installment->status->id,
                            'name' => $installment->status->name,
                            'slug' => $installment->status->slug,
                        ],
                    ];
                })->values(),
                'today_amount' => $todayInstallments->sum('amount'),
                'overdue_amount' => $overdueInstallments->sum('amount'),
                'total_pending_amount' => $pendingInstallments->sum('amount'),
            ],
        ];
    }
}
