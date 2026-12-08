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
        Schema::table('inspection_details', function (Blueprint $table) {
            $table->renameColumn('is_column', 'is_conform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_details', function (Blueprint $table) {
            $table->renameColumn('is_conform', 'is_column');
        });
    }
};
