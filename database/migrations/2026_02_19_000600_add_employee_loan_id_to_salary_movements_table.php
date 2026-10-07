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
            if (!Schema::hasColumn('salary_movements', 'employee_loan_id')) {
                $table->foreignId('employee_loan_id')
                    ->nullable()
                    ->after('salary_payment_id')
                    ->constrained('employee_loans')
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
            if (Schema::hasColumn('salary_movements', 'employee_loan_id')) {
                $table->dropForeign(['employee_loan_id']);
                $table->dropColumn('employee_loan_id');
            }
        });
    }
};

