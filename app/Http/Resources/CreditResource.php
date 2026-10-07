<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreditResource extends JsonResource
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
            'user_id' => $this->user_id,
            'client_id' => $this->client_id,
            'installment_plan_id' => $this->installment_plan_id,
            'installment_type_id' => $this->installment_type_id,
            'status_id' => $this->status_id,
            'amount' => $this->amount,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'fee_amount' => $this->fee_amount,
            'start_date' => $this->start_date?->format('d/m/Y'),
            'end_date' => $this->end_date?->format('d/m/Y'),
            'description' => $this->description,
            'codebtor_name' => $this->codebtor_name,
            'codebtor_document' => $this->codebtor_document,
            'codebtor_address' => $this->codebtor_address,
            'remaining_amount' => $this->remaining_amount,
            'is_fully_paid' => $this->is_fully_paid,
            'payment_progress' => $this->payment_progress,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // Relationships
            'user' => new UserResource($this->whenLoaded('user')),
            'client' => new ClientResource($this->whenLoaded('client')),
            'installment_plan' => new InstallmentPlanResource($this->whenLoaded('installmentPlan')),
            'installment_type' => new InstallmentTypeResource($this->whenLoaded('installmentType')),
            'status' => new StatusResource($this->whenLoaded('status')),
        ];
    }
}
