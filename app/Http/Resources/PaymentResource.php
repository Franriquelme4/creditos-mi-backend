<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'credit_installments_id' => $this->credit_installments_id,
            'payment_types_id' => $this->payment_types_id,
            'amount' => $this->amount,
            'payment_method' => $this->paymentType?->name,
            'cash_closing_id' => $this->cash_closing_id,
            'payment_date' => $this->payment_date?->format('d/m/Y H:i:s'),
            'created_at' => optional($this->created_at)
                ?->clone()
                ->timezone('-03:00')
                ->format('d/m/Y H:i:s'),
            'credit' => new CreditResource($this->creditInstallment?->credit),
            'client' => new ClientResource($this->creditInstallment?->credit?->client),
            'user' => $this->user?->person,
            'installment' => new CreditInstallmentsResource($this->creditInstallment),
            'description' => $this->description,
        ];
    }
}
