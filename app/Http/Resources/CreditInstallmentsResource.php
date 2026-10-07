<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreditInstallmentsResource extends JsonResource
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
            'credit_id' => $this->credit_id,
            'status' => new StatusResource($this->whenLoaded('status')),
            'amount' => $this->amount,
            'paid_amount' => $this->paid_amount,
            'expiration_date' => $this->expiration_date?->format('Y-m-d'),
            'number' => $this->number,
        ];
    }
}
