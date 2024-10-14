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
        Schema::table('mechanisms', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_mechanisms_companies')->references(['id'])->on('companies')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mechanisms', function (Blueprint $table) {
            $table->dropForeign('fk_mechanisms_companies');
        });
    }
};
