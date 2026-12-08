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
        Schema::table('inspection_locations', function (Blueprint $table) {
            $table->integer('position')->default(0)->after('level_id');
                
            $table->index(['level_id', 'position']);
        });

        DB::statement('
            UPDATE inspection_locations il
            INNER JOIN (
                SELECT id, ROW_NUMBER() OVER (PARTITION BY level_id ORDER BY id) as row_num
                FROM inspection_locations
            ) ranked ON il.id = ranked.id
            SET il.position = ranked.row_num
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_locations', function (Blueprint $table) {
            $table->dropIndex(['level_id', 'position']);
            $table->dropColumn('position');
        });
    }
};
