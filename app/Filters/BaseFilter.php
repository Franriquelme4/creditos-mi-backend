<?php

namespace App\Filters;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Builder;

class BaseFilter
{
    protected function columnExists(Builder $query, ?string $columnName): bool
    {
        $tableName = $query->getModel()->getTable();
        return Schema::hasColumn($tableName, $columnName);
    }
}
