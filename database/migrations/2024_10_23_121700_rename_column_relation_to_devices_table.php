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
        Schema::table('devices', function (Blueprint $table) {
            $table->renameColumn('energy', 'energy_id');
            $table->renameColumn('mechanism', 'mechanism_id');
            $table->renameColumn('instruction', 'instruction_id');
            $table->renameColumn('position', 'position_id');
            $table->renameColumn('position_decad', 'position_decad_id');
            $table->renameColumn('company', 'company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->renameColumn('energy_id', 'energy');
            $table->renameColumn('mechanism_id', 'mechanism');
            $table->renameColumn('instruction_id', 'instruction');
            $table->renameColumn('position_id', 'position');
            $table->renameColumn('position_decad_id', 'position_decad');
            $table->renameColumn('company_id', 'company');
        });
    }
};
