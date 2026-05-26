<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_training_group', function (Blueprint $table) {
            $table->boolean('contractor_assign')->default(false)->after('prefix');
        });
    }

    public function down(): void
    {
        Schema::table('job_training_group', function (Blueprint $table) {
            $table->dropColumn('contractor_assign');
        });
    }
};
