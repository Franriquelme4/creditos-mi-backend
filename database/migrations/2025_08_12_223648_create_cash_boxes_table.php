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
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre de la caja (ej: "Caja Principal", "Caja Sucursal A")
            $table->string('description')->nullable();
            $table->foreignId('user_id')->constrained('users'); // Usuario responsable de la caja
            $table->string('slug')->unique();
            $table->integer('initial_balance')->default(0); // Balance inicial
            $table->integer('current_balance')->default(0); // Balance actual
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_boxes');
    }
};
