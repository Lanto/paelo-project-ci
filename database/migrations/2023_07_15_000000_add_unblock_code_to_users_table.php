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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'unblock_code')) {
                $table->string('unblock_code')->nullable()->after('security_answer');
            }
            if (!Schema::hasColumn('users', 'unblock_code_time')) {
                $table->timestamp('unblock_code_time')->nullable()->after('unblock_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'unblock_code')) {
                $table->dropColumn('unblock_code');
            }
            if (Schema::hasColumn('users', 'unblock_code_time')) {
                $table->dropColumn('unblock_code_time');
            }
        });
    }
}; 