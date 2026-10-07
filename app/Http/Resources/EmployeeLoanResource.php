<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeLoanResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'salary_id' => $this->salary_id,
            'user_id' => $this->user_id,
            'principal_amount' => $this->principal_amount,
            'remaining_amount' => $this->remaining_amount,
            'disbursed_at' => $this->disbursed_at?->format('d/m/Y'),
            'installments_count' => $this->installments_count,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'salary' => new SalaryResource($this->whenLoaded('salary')),
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}

