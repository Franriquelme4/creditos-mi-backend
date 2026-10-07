<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeLoanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'salary_id' => 'required|exists:salaries,id',
            'principal_amount' => 'required|integer|min:1',
            'disbursed_at' => 'required|date',
            'installments_count' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
        ];
    }
}

