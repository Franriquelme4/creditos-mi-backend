<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashClosingUpdateRequest extends FormRequest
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
            'physical_balance' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'physical_balance.required' => 'El balance físico es requerido',
            'physical_balance.integer' => 'El balance físico debe ser un número entero',
            'physical_balance.min' => 'El balance físico no puede ser negativo',
            'notes.string' => 'Las notas deben ser texto',
            'notes.max' => 'Las notas no pueden exceder 500 caracteres',
        ];
    }
}
