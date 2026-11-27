<?php

namespace App\Database;

use Illuminate\Database\Eloquent\Builder;

/**
 * Builder de Eloquent que garantiza un orden total y repetible en cada consulta de modelos.
 *
 * MySQL (InnoDB) devuelve las filas en orden de clave primaria cuando no hay ORDER BY, y el
 * código dependía de eso sin decirlo (por ejemplo `->first()` para "la primera caja").
 * PostgreSQL no garantiza ningún orden: tras un UPDATE la fila puede volver en otra posición.
 *
 * Regla: si la consulta no ordena por la clave primaria, se agrega al final como desempate,
 * en la misma dirección que el último ORDER BY (o ascendente si no había ninguno).
 */
class StableOrderBuilder extends Builder
{
    public function getModels($columns = ['*'])
    {
        $original = $this->query;
        $this->query = $this->withStableOrder(clone $original);

        try {
            return parent::getModels($columns);
        } finally {
            // Se restaura la consulta original: el mismo builder puede reutilizarse después
            // para un count()/sum(), y PostgreSQL rechaza un agregado con ORDER BY.
            $this->query = $original;
        }
    }

    protected function withStableOrder($query)
    {
        if ($query->groups || $query->distinct || $query->unions || $query->havings || $query->aggregate) {
            return $query;
        }

        $key = $this->model->getKeyName();
        if (! is_string($key) || $key === '') {
            return $query;
        }

        $qualified = $this->model->qualifyColumn($key);
        $direction = 'asc';

        foreach ((array) $query->orders as $order) {
            $column = $order['column'] ?? null;
            if (is_string($column) && ($column === $key || $column === $qualified)) {
                return $query;
            }
            $direction = $order['direction'] ?? 'asc';
        }

        return $query->orderBy($qualified, $direction);
    }
}
