<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_forms', function (Blueprint $table) {
            if (!Schema::hasColumn('user_forms', 'trainee_can_view')) {
                $table->boolean('trainee_can_view')->default(false)->after('is_submitted');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_forms', function (Blueprint $table) {
            if (Schema::hasColumn('user_forms', 'trainee_can_view')) {
                $table->dropColumn('trainee_can_view');
            }
        });
    }
};
