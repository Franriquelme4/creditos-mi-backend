<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalaryMovementStoreRequest extends FormRequest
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
            'salary_id' => 'required|exists:salaries,id',
            'amount' => 'required|integer|min:1',
            'type' => 'required|string|in:payment,advance,adjustment,loan_installment',
            'movement_date' => 'required|date',
            'description' => 'nullable|string',
            'employee_loan_id' => 'nullable|integer|exists:employee_loans,id|required_if:type,loan_installment',
        ];
    }
}

