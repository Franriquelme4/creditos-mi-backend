<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalaryMovementResource extends JsonResource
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
            'employee_loan_id' => $this->employee_loan_id,
            'user_id' => $this->user_id,
            'amount' => $this->amount,
            'type' => $this->type,
            'movement_date' => $this->movement_date?->format('d/m/Y'),
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'salary' => new SalaryResource($this->whenLoaded('salary')),
            'user' => new UserResource($this->whenLoaded('user')),
            'employee_loan' => new EmployeeLoanResource($this->whenLoaded('employeeLoan')),
        ];
    }
}

