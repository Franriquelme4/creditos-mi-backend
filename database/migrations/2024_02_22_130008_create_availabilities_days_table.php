<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    // "name": "varchar",
    // "num": "unsignedBigInteger",

    public function up(): void
    {
        Schema::create('availabilities_days', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('num');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availabilities_days');
    }
};
