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
        Schema::table('contents', function (Blueprint $table) {
            if (!Schema::hasColumn('contents', 'qr_code_path')) {
                $table->string('qr_code_path')->nullable()->after('mime_type');
            }
            if (!Schema::hasColumn('contents', 'qr_code_url')) {
                $table->string('qr_code_url')->nullable()->after('qr_code_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn(['qr_code_path', 'qr_code_url']);
        });
    }
};
