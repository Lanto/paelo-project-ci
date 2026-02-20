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
            $table->integer('position')->default(0)->after('component_id');
            
            $table->index(['component_id', 'position']);
        });

        DB::statement('
            UPDATE inspection_details id_table
            INNER JOIN (
                SELECT id, ROW_NUMBER() OVER (PARTITION BY component_id ORDER BY id) as row_num
                FROM inspection_details
            ) ranked ON id_table.id = ranked.id
            SET id_table.position = ranked.row_num
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_details', function (Blueprint $table) {
            $table->dropIndex(['component_id', 'position']);
            $table->dropColumn('position');
        });
    }
};
