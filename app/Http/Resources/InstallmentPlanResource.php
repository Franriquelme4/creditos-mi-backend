<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentPlanResource extends JsonResource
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
            'principal_amount' => $this->principal_amount,
            'installment_amount' => $this->installment_amount,
            'installment_count' => $this->installment_count,
            'total_amount' => $this->total_amount,
            'installment_type_id' => $this->installment_type_id,
            'installment_type' => new InstallmentTypeResource($this->whenLoaded('installmentType')),
            'expense_rate' => $this->expense_rate,
            'interest_amount' => $this->interest_amount,
            'adjustment' => $this->adjustment,
            'active' => $this->active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
