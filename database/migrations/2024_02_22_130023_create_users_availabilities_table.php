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
        Schema::create('users_availabilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('availabilities_days_id');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('active');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('availabilities_days_id')->references('id')->on('availabilities_days');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_availabilities');
    }
};
