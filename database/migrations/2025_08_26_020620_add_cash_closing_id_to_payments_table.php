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
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('cash_closing_id')->nullable()->after('user_id')->constrained('cash_closings')->onDelete('set null');
            $table->index('cash_closing_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['cash_closing_id']);
            $table->dropIndex(['cash_closing_id']);
            $table->dropColumn('cash_closing_id');
        });
    }
};
