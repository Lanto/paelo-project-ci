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
            Schema::table('user_inspections', function (Blueprint $table) {
                $table->string('employee_name')->nullable()->after('company_id');
                $table->date('inspection_date')->nullable()->after('employee_name');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_inspections', function (Blueprint $table) {
            Schema::table('user_inspections', function (Blueprint $table) {
                $table->dropColumn('employee_name');
                $table->dropColumn('inspection_date');
            });
        });
    }
};
