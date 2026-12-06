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
        Schema::table('user_inspections', function (Blueprint $table) {
            $table->date('expiration_date')->nullable()->after('periodicity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_inspections', function (Blueprint $table) {
            $table->dropColumn('expiration_date');
        });
    }
};
