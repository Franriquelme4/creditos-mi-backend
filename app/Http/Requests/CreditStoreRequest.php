<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreditStoreRequest extends FormRequest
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
            'client_id' => 'required|exists:clients,id',
            'installment_plan_id' => 'required|exists:installment_plans,id',
            'start_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'codebtor_name' => 'nullable|string|max:255',
            'codebtor_document' => 'nullable|string|max:255',
            'codebtor_address' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'client_id' => 'cliente',
            'installment_plan_id' => 'plan de cuotas',
            'start_date' => 'fecha de inicio',
            'description' => 'descripción',
            'codebtor_name' => 'nombre del codeudor',
            'codebtor_document' => 'cédula del codeudor',
            'codebtor_address' => 'domicilio del codeudor',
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
