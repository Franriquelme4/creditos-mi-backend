<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientUpdateRequest extends FormRequest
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
            'name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string',
            'document' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'location_url' => 'nullable|url|max:500',
            'user_id' => 'nullable|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'El nombre debe ser un texto',
            'name.max' => 'El nombre no puede exceder 255 caracteres',
            'last_name.string' => 'El apellido debe ser un texto',
            'last_name.max' => 'El apellido no puede exceder 255 caracteres',
            'document.string' => 'El documento debe ser un texto',
            'document.max' => 'El documento no puede exceder 50 caracteres',
            'email.email' => 'El email debe ser un email válido',
            'phone.string' => 'El teléfono debe ser un texto',
            'address.string' => 'La dirección debe ser un texto',
            'address.max' => 'La dirección no puede exceder 500 caracteres',
            'city.string' => 'La ciudad debe ser un texto',
            'city.max' => 'La ciudad no puede exceder 255 caracteres',
        ];
    }

}
