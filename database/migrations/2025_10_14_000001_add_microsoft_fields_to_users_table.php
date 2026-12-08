<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Only add columns if they do not exist to make migration idempotent on existing DBs
            if (! Schema::hasColumn('users', 'microsoft_id')) {
                $table->string('microsoft_id')->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('users', 'microsoft_token')) {
                $table->text('microsoft_token')->nullable()->after('remember_token');
            }
            if (! Schema::hasColumn('users', 'microsoft_refresh_token')) {
                $table->text('microsoft_refresh_token')->nullable()->after('microsoft_token');
            }
            if (! Schema::hasColumn('users', 'microsoft_token_expires_at')) {
                $table->timestamp('microsoft_token_expires_at')->nullable()->after('microsoft_refresh_token');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop only if columns exist
            if (Schema::hasColumn('users', 'microsoft_token_expires_at')) {
                $table->dropColumn('microsoft_token_expires_at');
            }
            if (Schema::hasColumn('users', 'microsoft_refresh_token')) {
                $table->dropColumn('microsoft_refresh_token');
            }
            if (Schema::hasColumn('users', 'microsoft_token')) {
                $table->dropColumn('microsoft_token');
            }
            if (Schema::hasColumn('users', 'microsoft_id')) {
                $table->dropColumn('microsoft_id');
            }
        });
    }
};
