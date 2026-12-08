<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_training', function (Blueprint $table) {
            if (!Schema::hasColumn('user_training', 'booklet_attestor_trainer_id')) {
                $table->unsignedBigInteger('booklet_attestor_trainer_id')->nullable()->after('trainer_documents');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_training', function (Blueprint $table) {
            if (Schema::hasColumn('user_training', 'booklet_attestor_trainer_id')) {
                $table->dropColumn('booklet_attestor_trainer_id');
            }
        });
    }
};
