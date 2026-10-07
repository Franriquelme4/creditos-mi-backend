<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreditReinvestmentStore extends FormRequest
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
            'credit_id' => 'required|exists:credits,id',
            'installment_plan_id' => 'required|exists:installment_plans,id',
            'installment_type_id' => 'required|exists:installment_types,id',
            'start_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ];
    }
}
