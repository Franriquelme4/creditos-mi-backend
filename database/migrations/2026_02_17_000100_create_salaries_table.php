<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();

            // Referencia al usuario propietario del salario
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Tipo de salario (mensual, quincenal, etc.)
            $table->foreignId('salary_type_id')->constrained('salary_types')->onDelete('restrict');

            // Monto base del salario (en la misma unidad que el resto del sistema, normalmente enteros)
            $table->unsignedBigInteger('base_amount');

            // Saldo pendiente a cobrar (se puede recalcular a partir del historial si es necesario)
            $table->unsignedBigInteger('pending_amount')->default(0);

            // Última fecha de cobro
            $table->date('last_payment_date')->nullable();

            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};

