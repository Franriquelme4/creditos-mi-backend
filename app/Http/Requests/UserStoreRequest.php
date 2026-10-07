<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $roles = $this->input('roles');
        if (!is_array($roles)) {
            return;
        }

        $normalized = array_values(array_filter(array_map(function ($role) {
            if (is_array($role)) {
                return $role['id'] ?? null;
            }
            return $role;
        }, $roles), static fn ($v) => $v !== null && $v !== ''));

        $this->merge(['roles' => $normalized]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'name' => 'required|string',
            'last_name' => 'required|string',
            'document' => 'required|string',
            'phone' => 'required|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'email' => 'nullable|string',
            'password' => 'required|string',
            'roles' => 'required|array|min:1',
            'roles.*' => 'required|integer|exists:roles,id',
        ];
    }
}
