<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashTransactionStoreRequest extends FormRequest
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

            'type' => 'required|in:income,expense',
            'concept' => 'required|in:payment,credit_disbursement,adjustment,withdrawal,deposit,other',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'cash_box_id.required' => 'La caja es requerida.',
            'cash_box_id.exists' => 'La caja seleccionada no existe.',
            'type.required' => 'El tipo de transacción es requerido.',
            'type.in' => 'El tipo debe ser ingreso (income) o egreso (expense).',
            'concept.required' => 'El concepto es requerido.',
            'concept.in' => 'El concepto debe ser uno de los valores válidos.',
            'amount.required' => 'El monto es requerido.',
            'amount.numeric' => 'El monto debe ser un número.',
            'amount.min' => 'El monto debe ser mayor a 0.',
            'description.max' => 'La descripción no puede exceder 255 caracteres.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'cash_box_id' => 'caja',
            'type' => 'tipo',
            'concept' => 'concepto',
            'amount' => 'monto',
            'description' => 'descripción',
            'reference_type' => 'tipo de referencia',
            'reference_id' => 'ID de referencia',
        ];
    }
}
