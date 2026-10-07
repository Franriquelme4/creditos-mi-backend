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
        Schema::create('salary_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('salary_id')
                ->constrained('salaries')
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Monto total pagado en este periodo
            $table->unsignedBigInteger('total_amount');

            // Periodo de movimientos incluidos en este pago
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();

            // Fecha efectiva del pago
            $table->date('payment_date');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payments');
    }
};

