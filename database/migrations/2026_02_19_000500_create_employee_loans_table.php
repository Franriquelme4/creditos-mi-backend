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
        Schema::create('employee_loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('salary_id')
                ->constrained('salaries')
                ->onDelete('cascade');

            // Usuario que registró el préstamo (opcional)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Monto entregado y saldo pendiente (sin interés)
            $table->unsignedBigInteger('principal_amount');
            $table->unsignedBigInteger('remaining_amount');

            // Fecha de desembolso
            $table->date('disbursed_at');

            // Cuotas pactadas (opcional, el dueño decide)
            $table->unsignedInteger('installments_count')->nullable();

            $table->foreignId('status_id')->constrained('status');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_loans');
    }
};

