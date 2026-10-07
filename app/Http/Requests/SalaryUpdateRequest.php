<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalaryUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'sometimes|required|exists:users,id',
            'salary_type_id' => 'sometimes|required|exists:salary_types,id',
            'base_amount' => 'sometimes|required|integer|min:0',
            'pending_amount' => 'sometimes|nullable|integer|min:0',
            'last_payment_date' => 'sometimes|nullable|date',
            'notes' => 'sometimes|nullable|string',
            'is_active' => 'sometimes|boolean',
        ];
    }
}

