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
        Schema::table('user_training', function (Blueprint $table) {
            if (!Schema::hasColumn('user_training', 'trainer_documents')) {
                $table->text('trainer_documents')->nullable()->after('documents');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_training', function (Blueprint $table) {
            if (Schema::hasColumn('user_training', 'trainer_documents')) {
                $table->dropColumn('trainer_documents');
            }
        });
    }
};
