<?php

namespace App\Http\Resources;

use App\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{


    public function toArray(Request $request): array
    {
        $roles =  $this->roles->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
            ];
        })->all();

        return  [
            'id' => $this->id,
            'name' => $this->person->name,
            'last_name' => $this->person->last_name,
            'document' => $this->person->document,
            'phone' => $this->person->phone,
            'address' => $this->person->address,
            'city' => $this->person->city,
            'email' => $this->person->email,
            'roles' =>  $roles,
            'permissions' => $this->getAllPermissions()->pluck('name')
        ];
    }
}
