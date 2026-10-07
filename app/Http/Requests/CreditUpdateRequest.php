<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreditUpdateRequest extends FormRequest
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
            'user_id' => 'sometimes|exists:users,id',
            'client_id' => 'sometimes|exists:clients,id',
            'installment_plan_id' => 'sometimes|exists:installment_plans,id',
            'installment_type_id' => 'sometimes|exists:installment_types,id',
            'status_id' => 'sometimes|exists:status,id',
            'amount' => 'sometimes|integer|min:1',
            'total_amount' => 'sometimes|integer|min:1',
            'paid_amount' => 'sometimes|integer|min:0',
            'fee_amount' => 'sometimes|integer|min:0',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'description' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'usuario',
            'client_id' => 'cliente',
            'installment_plan_id' => 'plan de cuotas',
            'installment_type_id' => 'tipo de cuota',
            'status_id' => 'estado',
            'amount' => 'monto',
            'total_amount' => 'monto total',
            'paid_amount' => 'monto pagado',
            'fee_amount' => 'monto de comisión',
            'start_date' => 'fecha de inicio',
            'end_date' => 'fecha de fin',
            'description' => 'descripción',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'end_date.after' => 'La fecha de fin debe ser posterior a la fecha de inicio.',
        ];
    }
}
