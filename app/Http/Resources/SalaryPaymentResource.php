<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalaryPaymentResource extends JsonResource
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
            'salary_id' => $this->salary_id,
            'user_id' => $this->user_id,
            'total_amount' => $this->total_amount,
            'period_start' => $this->period_start?->format('d/m/Y'),
            'period_end' => $this->period_end?->format('d/m/Y'),
            'payment_date' => $this->payment_date?->format('d/m/Y'),
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'salary' => new SalaryResource($this->whenLoaded('salary')),
            'user' => new UserResource($this->whenLoaded('user')),
            'movements' => SalaryMovementResource::collection($this->whenLoaded('movements')),
        ];
    }
}

