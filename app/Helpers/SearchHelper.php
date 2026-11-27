<?php

namespace App\Helpers;

use Illuminate\Contracts\Database\Query\Expression;

class SearchHelper
{
    /**
     * Agrega un filtro "contiene" que no distingue mayúsculas ni acentos.
     *
     * En MySQL eso ya lo da LIKE con la collation utf8mb4_unicode_ci. En PostgreSQL
     * LIKE es exacto ("gonzalez" no encuentra "González"), así que se usa ILIKE con
     * unaccent(), que requiere la extensión habilitada por la migración
     * enable_unaccent_extension.
     *
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder  $query
     * @param  string|Expression  $column
     * @param  string  $pattern  Patrón ya armado, por ejemplo "%texto%".
     * @param  string  $boolean  "and" u "or".
     */
    public static function whereContains($query, $column, string $pattern, string $boolean = 'and')
    {
        if ($query->getConnection()->getDriverName() !== 'pgsql') {
            return $query->where($column, 'like', $pattern, $boolean);
        }

        $grammar = $query->getGrammar();
        $sql = $column instanceof Expression ? $column->getValue($grammar) : $grammar->wrap($column);

        return $query->whereRaw("unaccent(({$sql})::text) ilike unaccent(?)", [$pattern], $boolean);
    }

    public static function orWhereContains($query, $column, string $pattern)
    {
        return static::whereContains($query, $column, $pattern, 'or');
    }
}
