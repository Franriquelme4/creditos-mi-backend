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
        Schema::create('cash_closings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_box_id')->constrained('cash_boxes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('status_id')->constrained('status');
            $table->bigInteger('opening_balance')->default(0)->comment('Balance al abrir la caja');
            $table->bigInteger('closing_balance')->default(0)->comment('Balance al cerrar la caja (contado físicamente)');
            $table->timestamp('opening_date')->comment('Fecha y hora de apertura');
            $table->timestamp('closing_date')->nullable()->comment('Fecha y hora de cierre');
            $table->text('notes')->nullable()->comment('Observaciones del cierre');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_closings');
    }
};
