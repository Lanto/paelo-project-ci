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
        Schema::table('job_training_group', function (Blueprint $table) {
            $table->tinyInteger('contractor_assign')->default(0)->after('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_training_group', function (Blueprint $table) {
            $table->dropColumn('contractor_assign');
        });
    }
};
