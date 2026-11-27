<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Las búsquedas usan unaccent() en PostgreSQL para ignorar acentos, igual que
     * hacía la collation de MySQL. En otros motores no hace nada.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS unaccent');
        }
    }

    public function down(): void
    {
        // La extensión se deja instalada: otras bases del mismo servidor pueden usarla.
    }
};
