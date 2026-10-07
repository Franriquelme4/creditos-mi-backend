<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstallmentPlanStoreRequest extends FormRequest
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
            'principal_amount' => 'required|integer|min:1',
            'installment_amount' => 'required|integer|min:1',
            'installment_count' => 'required|integer|min:1',
            'installment_type_id' => 'required|exists:installment_types,id',
            'adjustment' => 'required|integer|min:0',
            'active' => 'boolean',
        ];
    }
}
