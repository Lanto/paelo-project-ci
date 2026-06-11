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
        Schema::table('energies', function (Blueprint $table) {
            $table->string('label_fr')->nullable()->change();
            $table->string('label_en')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('energies', function (Blueprint $table) {
            $table->string('label_fr')->nullable(false)->change();
            $table->string('label_en')->nullable(false)->change();
        });
    }
};
