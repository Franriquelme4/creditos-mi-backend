<?php

namespace App\Models\Concerns;

use App\Database\StableOrderBuilder;

/**
 * Hace que las consultas del modelo usen StableOrderBuilder (orden repetible por clave primaria).
 */
trait StableOrder
{
    public function newEloquentBuilder($query)
    {
        return new StableOrderBuilder($query);
    }
}
