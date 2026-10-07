<?php

namespace App\Filters;

use Carbon\Carbon;
use Closure;
use Illuminate\Database\Eloquent\Builder;

class DateFilter extends BaseFilter
{
    protected ?array $dateFilters;

    public function __construct(?array $dateFilters = null)
    {
        $this->dateFilters = $dateFilters;
    }

    public function apply(Builder $query)
    {
        foreach ($this->dateFilters as $column => $dates) {
            if (is_array($dates) && isset($dates['start_date'], $dates['end_date'])) {
                $startDate = Carbon::parse($dates['start_date'])->startOfDay();
                $endDate = Carbon::parse($dates['end_date'])->endOfDay();

                $tableName = $query->getModel()->getTable();

                $query->whereBetween("{$tableName}.{$column}", [$startDate, $endDate]);
            }
        }
    }

    public function handle(Builder $query, Closure $next)
    {
        if (!empty($this->dateFilters)) {
            $this->apply($query);
        }

        return $next($query);
    }
}
