<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('credits', function (Blueprint $table) {
            // ponytail: codeudor es un snapshot 1:1 opcional que queda fijado en el contrato; columnas en credits, sin tabla aparte
            $table->string('codebtor_name')->nullable()->after('description');
            $table->string('codebtor_document')->nullable()->after('codebtor_name');
            $table->string('codebtor_address')->nullable()->after('codebtor_document');
        });
    }

    public function down(): void
    {
        Schema::table('credits', function (Blueprint $table) {
            $table->dropColumn(['codebtor_name', 'codebtor_document', 'codebtor_address']);
        });
    }
};
