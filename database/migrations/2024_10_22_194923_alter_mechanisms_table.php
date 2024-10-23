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
        Schema::table('mechanisms', function (Blueprint $table) {
            $table->renameColumn('company_id', 'company');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mechanisms', function (Blueprint $table) {
            $table->renameColumn('company', 'company_id');
        });
    }
};
