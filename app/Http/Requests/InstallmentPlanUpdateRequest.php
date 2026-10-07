<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstallmentPlanUpdateRequest extends FormRequest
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
            'principal_amount' => 'sometimes|required|integer|min:1',
            'installment_amount' => 'sometimes|required|integer|min:1',
            'installment_count' => 'sometimes|required|integer|min:1',
            'total_amount' => 'sometimes|required|integer|min:1',
            'installment_type_id' => 'sometimes|required|exists:installment_types,id',
            'expense_rate' => 'sometimes|nullable|numeric|min:0',
            'interest_amount' => 'sometimes|nullable|numeric|min:0',
            'active' => 'sometimes|boolean',
        ];
    }
}
