<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Closure;

class GenericFilter extends BaseFilter
{
    protected ?array $filterValues;
    protected ?array $relationColumnMapping;

    public function __construct(array $filterValues, array $relationColumnMapping)
    {
        $this->filterValues = $filterValues;
        $this->relationColumnMapping = $relationColumnMapping;
    }

    public function handle(Builder $query, Closure $next)
    {
        foreach ($this->filterValues as $filterColumn => $value) {
            if (isset($this->relationColumnMapping[$filterColumn])) {
                $relationMapping = $this->relationColumnMapping[$filterColumn];
                $relationParts = explode('.', $relationMapping);
                $relationName = $this->extractRelationName($relationParts);
                $relationColumn = end($relationParts);

                $query->whereHas($relationName, function ($relationQuery) use ($relationColumn, $value, $relationName) {
                    $tableName = $relationQuery->getModel()->getTable();
                    $qualifiedColumnName = "{$tableName}.{$relationColumn}";
                    $relationQuery->where($qualifiedColumnName, $value);
                });
            } elseif ($this->columnExists($query, $filterColumn)) {
                $tableName = $query->getModel()->getTable();
                $qualifiedColumnName = "{$tableName}.{$filterColumn}";
                $query->where($qualifiedColumnName, $value);
            }
        }

        return $next($query);
    }

    protected function extractRelationName(array $relationParts): string
    {
        // Remove the last part which is the actual column name
        array_pop($relationParts);
        // Convert "dot" notation to "arrow" notation for nested relationships
        return implode('.', $relationParts);
    }
}
