<?php

namespace App\Database;

use Illuminate\Validation\DatabasePresenceVerifier;

/**
 * Hace que las reglas de validación `unique` y `exists` comparen textos sin distinguir
 * mayúsculas en PostgreSQL, como hacía MySQL con su collation: sin esto, "ABC-1" y "abc-1"
 * pasarían como valores distintos. En MySQL no cambia nada.
 */
class CaseInsensitivePresenceVerifier extends DatabasePresenceVerifier
{
    public function getCount($collection, $column, $value, $excludeId = null, $idColumn = null, array $extra = [])
    {
        $query = $this->table($collection);

        if (! is_string($value) || is_numeric($value) || $query->getConnection()->getDriverName() !== 'pgsql') {
            return parent::getCount($collection, $column, $value, $excludeId, $idColumn, $extra);
        }

        $wrapped = $query->getGrammar()->wrap($column);
        $query->whereRaw("lower({$wrapped}::text) = lower(?)", [$value]);

        if (! is_null($excludeId) && $excludeId !== 'NULL') {
            $query->where($idColumn ?: 'id', '<>', $excludeId);
        }

        return $this->addConditions($query, $extra)->count();
    }
}
