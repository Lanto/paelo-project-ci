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
        Schema::table('time_banks', function (Blueprint $table) {
            $table->foreignId('time_bank_group_id')
                  ->nullable()
                  ->after('company_id')
                  ->constrained('time_banks_groups')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_banks', function (Blueprint $table) {
            $table->dropForeign(['time_bank_group_id']);
            $table->dropColumn('time_bank_group_id');
        });
    }
};