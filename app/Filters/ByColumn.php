<?php

namespace App\Filters;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class ByColumn extends BaseFilter
{
    public function __construct(
        protected ?string $searchText,
        protected ?array $searchColumns,
        protected ?array $relationColumnMapping
    )
    {
        //
    }

    public function handle(Builder $query, \Closure $next)
    {

        if ($this->searchText === null) {
            return $next($query);
        }

        if ($this->searchColumns !== null) {
            $table = $query->getModel()->getTable();
            $query->where(function ($q) use ($table) {
                $searchText = '%' . $this->searchText . '%';

                foreach ($this->searchColumns as $searchColumn) {
                    if (isset($this->relationColumnMapping[$searchColumn])) {
                        $relationColumnExplode = explode('.', $this->relationColumnMapping[$searchColumn]);
                        $relationName = implode('.', array_slice($relationColumnExplode, 0, -1));
                        $columnName = end($relationColumnExplode);

                        $q->orWhereHas($relationName, function ($join) use ($columnName, $searchText) {
                            $join->where($columnName, 'LIKE', $searchText);
                        });
                    } elseif ($this->columnExists($q, $searchColumn)) {
                        $q->orWhere($table . '.' . $searchColumn, 'LIKE', $searchText);
                    }
                }
            });
        } else {
            $this->filterAllQueryColumns($query);
        }

        return $next($query);
    }

    private function filterAllQueryColumns(Builder $query)
    {
        $columns = $query->getQuery()->getColumns();
        $query->where(function ($q) use ($columns) {
            $searchText = '%' . $this->searchText . '%';

            foreach ($columns as $searchColumn) {
                if ($this->columnExists($q, $searchColumn)) {
                    $q->orWhere($searchColumn, 'LIKE', $searchText);
                } elseif (strpos($searchColumn, '->')) {
                    $columnExplode = explode(' as ', $searchColumn);
                    $column = $columnExplode[0];
                    $q->orWhere($column, 'LIKE', $searchText);
                } else {
                    $columnExplode = explode(' as ', $searchColumn);
                    $column = $columnExplode[0];
                    $q->orWhere(DB::raw($column), 'LIKE', $searchText);
                }
            }
        });
    }

}
