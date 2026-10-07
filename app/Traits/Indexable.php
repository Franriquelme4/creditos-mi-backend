<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Pipeline;
use App\Http\Requests\IndexRequest;
use App\Filters\OrderBy;
use App\Filters\ByColumn;
use App\Filters\DateFilter;
use App\Filters\GenericFilter;

use App\Http\Resources\ModelCollection;
use Illuminate\Database\Eloquent\Builder;

trait Indexable
{
    public function indexGeneric($request, ?Builder $query = null, $resourceCollection = null,  $relationColumnMapping = []) // cambiar en los demas controladores , agregar campo para resourcecollection
    {
        if (!$resourceCollection) {
            $resourceCollection = $this->getResourceCollection();
        }
        if (!$query) {
            $query = $this->getModel()::query();
        }
        $per_page = $request->input('per_page', 10);
        $paginate = $request->validated('paginate', true);
        $searchText = $request->validated('search_text');
        $search_columns = $request->validated('search_columns');
        $orderByColumn = $request->validated('order_by_column');
        $orderByDirection = $request->validated('order_by_direction', 'asc');
        $filters = $request->validated('filters');
        $dateFilters = $request->validated('date_filters');
        $pipelines = [
            new ByColumn($searchText, $search_columns, $relationColumnMapping),
            new OrderBy($orderByColumn, $orderByDirection, $relationColumnMapping),
            new DateFilter($dateFilters ?? []),
            new GenericFilter($filters ?? [], $relationColumnMapping),

        ];
        $pipeline = Pipeline::send($query)
            ->through($pipelines)
            ->thenReturn()
            ->paginateOrAll($paginate, $per_page);
        return new $resourceCollection($pipeline);
    }

    abstract protected function getModel();
    abstract protected function getResourceCollection();
}
