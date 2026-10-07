<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_box_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_box_id')->constrained('cash_boxes')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event'); // created | updated | deleted
            $table->integer('previous_balance')->nullable();
            $table->integer('new_balance')->nullable();
            $table->integer('delta')->nullable(); // positivo = sumó, negativo = restó
            $table->string('direction')->nullable(); // increase | decrease | none
            $table->json('changed_fields')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->timestamps();

            $table->index(['cash_box_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_box_changes');
    }
};
