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
        Schema::create('salary_movements', function (Blueprint $table) {
            $table->id();

            // Relación con el salario principal
            $table->foreignId('salary_id')
                ->constrained('salaries')
                ->onDelete('cascade');

            // Relación opcional con un pago de salario (cuando ya fue liquidado)
            $table->foreignId('salary_payment_id')
                ->nullable()
                ->constrained('salary_payments')
                ->nullOnDelete();

            // Usuario que registró el movimiento (opcional)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Monto del movimiento (pago o adelanto)
            $table->unsignedBigInteger('amount');

            // Tipo de movimiento: pago, adelanto, ajuste, etc.
            $table->string('type', 50);

            // Fecha efectiva del movimiento
            $table->date('movement_date');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_movements');
    }
};

