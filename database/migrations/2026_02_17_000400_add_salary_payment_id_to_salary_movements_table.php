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
        Schema::table('salary_movements', function (Blueprint $table) {
            if (!Schema::hasColumn('salary_movements', 'salary_payment_id')) {
                $table->foreignId('salary_payment_id')
                    ->nullable()
                    ->after('salary_id')
                    ->constrained('salary_payments')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_movements', function (Blueprint $table) {
            if (Schema::hasColumn('salary_movements', 'salary_payment_id')) {
                $table->dropForeign(['salary_payment_id']);
                $table->dropColumn('salary_payment_id');
            }
        });
    }
};

