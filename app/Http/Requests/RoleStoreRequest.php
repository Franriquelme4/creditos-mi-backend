<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class RoleStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        // return $this->user()->can('roles.create');
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255' ,Rule::unique('roles', 'full_name') ],
            'permissions' => [
                'array',
              ],
              'permissions.*' => [
                'integer',
                Rule::exists('permissions', 'id'),
              ]
        ];
    }
}
