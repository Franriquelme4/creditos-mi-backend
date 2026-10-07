<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_box_id')->constrained('cash_boxes');
            $table->foreignId('user_id')->constrained('users'); // Usuario que realiza la transacción
            $table->enum('type', ['income', 'expense']); // ingreso o egreso
            $table->string('concept')->nullable();
            $table->integer('amount'); // monto (siempre positivo)
            $table->string('description')->nullable(); // descripción adicional
            $table->timestamp('transaction_date')->default(now()); // fecha y hora de la transacción
            $table->timestamps();

            // Índices para mejorar performance
            $table->index(['cash_box_id', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};
