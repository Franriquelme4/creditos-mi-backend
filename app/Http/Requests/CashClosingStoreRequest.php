<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashClosingStoreRequest extends FormRequest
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
            'cash_box_id' => 'required|integer|exists:cash_boxes,id',
            'notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'cash_box_id.required' => 'El ID de la caja es requerido',
            'cash_box_id.integer' => 'El ID de la caja debe ser un número entero',
            'cash_box_id.exists' => 'La caja especificada no existe',
            'notes.string' => 'Las notas deben ser texto',
            'notes.max' => 'Las notas no pueden exceder 500 caracteres',
        ];
    }
}
