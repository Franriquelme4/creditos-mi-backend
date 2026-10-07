<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\SalaryTypeResource;
use App\Http\Resources\SalaryMovementResource;

class SalaryResource extends JsonResource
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
            'salary_type_id' => $this->salary_type_id,
            'base_amount' => $this->base_amount,
            'pending_amount' => $this->pending_amount,
            'last_payment_date' => $this->last_payment_date?->format('d/m/Y'),
            'notes' => $this->notes,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user' => new UserResource($this->whenLoaded('user')),
            'salary_type' => new SalaryTypeResource($this->whenLoaded('salaryType')),
            'movements' => SalaryMovementResource::collection($this->whenLoaded('movements')),
        ];
    }
}

