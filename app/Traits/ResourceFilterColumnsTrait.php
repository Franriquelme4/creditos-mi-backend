<?php

namespace App\Traits;

trait ResourceFilterColumnsTrait
{
    public function filterColumns(?array $columns ,array $attributes) : array
    {
        return collect($attributes)->when(!empty($columns), function ($collection) use ($columns) {
            return $collection->only($columns);
        })->toArray();
    }

    public function filterPermissions(string $module, array $modelAttributes, array $modelRelations = []): array
    {
        $permissions = auth()->user()
            ->getAllPermissions()
            ->where('module', $module)
            ->filter(fn($item) => preg_match('/'.$module.'\.read\..*/', $item))
            ->pluck('name')
            ->map(fn($item) => str_replace($module.'.read.', '', $item))
            ->concat(['created_at', 'updated_at', 'deleted_at'])
            ->toArray();

        return collect($modelAttributes)
            ->only($permissions)
            ->merge($modelRelations)
            ->toArray();
    }
}
