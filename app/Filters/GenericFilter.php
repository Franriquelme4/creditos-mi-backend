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
                    $this->whereEquals($relationQuery, $qualifiedColumnName, $value);
                });
            } elseif ($this->columnExists($query, $filterColumn)) {
                $tableName = $query->getModel()->getTable();
                $qualifiedColumnName = "{$tableName}.{$filterColumn}";
                $this->whereEquals($query, $qualifiedColumnName, $value);
            }
        }

        return $next($query);
    }

    /**
     * Igualdad como la hacía MySQL: los textos se comparan sin distinguir mayúsculas ni acentos
     * ("asuncion" encuentra "Asunción") y un texto contra una columna numérica no da error,
     * simplemente no encuentra nada. En PostgreSQL eso hay que pedirlo de forma explícita.
     */
    protected function whereEquals($query, string $column, $value): void
    {
        if (is_string($value) && $value !== '' && ! is_numeric($value)
            && $query->getConnection()->getDriverName() === 'pgsql') {
            $wrapped = $query->getGrammar()->wrap($column);
            $query->whereRaw("lower(unaccent(({$wrapped})::text)) = lower(unaccent(?))", [$value]);

            return;
        }

        $query->where($column, $value);
    }

    protected function extractRelationName(array $relationParts): string
    {
        // Remove the last part which is the actual column name
        array_pop($relationParts);
        // Convert "dot" notation to "arrow" notation for nested relationships
        return implode('.', $relationParts);
    }
}
