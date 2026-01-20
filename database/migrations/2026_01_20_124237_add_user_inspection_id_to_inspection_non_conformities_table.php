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
        Schema::table('inspection_non_conformities', function (Blueprint $table) {
            $table->foreignId('user_inspection_id')->nullable()->after('inspection_detail_id')->constrained('user_inspections')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_non_conformities', function (Blueprint $table) {
            $table->dropForeign(['user_inspection_id']);
            $table->dropColumn('user_inspection_id');
        });
    }
};
