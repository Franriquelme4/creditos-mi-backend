<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class RoleUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        // return $this->user()->can('roles.update');
        return true;
    }

    public function rules(): array
    {

        return [
            'full_name' => ['sometimes','required' , 'string', 'max:255', Rule::unique('roles', 'full_name')->ignore($this->route('role')->id)],
            'permissions' => [
                'sometimes',
                'array',
            ],
            'permissions.*' => [
                'integer',
                Rule::exists('permissions', 'id'),
            ],
        ];
    }
}
