<?php
namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class OrderBy extends BaseFilter
{
    public function __construct(
        protected ?string $orderByColumn,
        protected ?string $orderByDirection,
        protected ?array $relationColumnMapping
    )
    {
        //
    }

    public function handle($query, $next)
    {
        if (isset($this->relationColumnMapping[$this->orderByColumn])) {
            $query->orderByPowerJoins($this->relationColumnMapping[$this->orderByColumn], $this->orderByDirection);
        } elseif ($this->columnExists($query, $this->orderByColumn)) {
            $query->orderBy($this->orderByColumn, $this->orderByDirection);
        }

        return $next($query);
    }
}
