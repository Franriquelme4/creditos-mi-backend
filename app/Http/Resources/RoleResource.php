<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\PermissionResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\ResourceFilterColumnsTrait;
use Illuminate\Support\Arr;

class RoleResource extends JsonResource
{
    use ResourceFilterColumnsTrait;

    public function toArray(Request $request): array
    {
        $modelAttributes = [
            'id' => $this->id,
            'name' => $this->name,
            'full_name' => $this->full_name,
        ];

        $modelRelations = [
            // 'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
            'permissions' => $this->getAllPermissions()->pluck('name'),
        ];

        info($modelRelations);

        $data = Arr::collapse([$modelAttributes, $modelRelations]);

        return $this->filterColumns($request->columns, $data);
    }
}
