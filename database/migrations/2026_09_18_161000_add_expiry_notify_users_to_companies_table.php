<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->json('expiry_notify_user_ids')->nullable()->after('auto_reassign_training');
        });

        Schema::table('user_training', function (Blueprint $table) {
            $table->tinyInteger('trainer_expiry_notify_30')->default(0)->after('expired');
            $table->tinyInteger('trainer_expiry_notify_1')->default(0)->after('trainer_expiry_notify_30');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('expiry_notify_user_ids');
        });

        Schema::table('user_training', function (Blueprint $table) {
            $table->dropColumn(['trainer_expiry_notify_30', 'trainer_expiry_notify_1']);
        });
    }
};
