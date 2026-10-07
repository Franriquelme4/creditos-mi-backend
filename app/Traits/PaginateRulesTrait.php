<?php

namespace App\Traits;

trait PaginateRulesTrait
{
    protected $paginateRules = [
        'per_page' => 'nullable',
        'page' => 'nullable|integer',
        'search_text' => 'nullable|string',
        'search_columns' => 'nullable|array',
        'order_by_column' => 'nullable|string',
        'order_by_direction' => 'nullable|string|in:desc,asc',
        'paginate' => 'nullable|boolean',
        'columns' => 'nullable|array',
        'columns.*' => 'string',
        'filters' => 'nullable|array',
        'date_filters' => 'nullable|array',
        'date_filters.*' => 'nullable|array'
    ];
}
