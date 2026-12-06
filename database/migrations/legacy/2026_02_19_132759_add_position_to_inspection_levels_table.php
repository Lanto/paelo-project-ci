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
        Schema::table('inspection_levels', function (Blueprint $table) {
            $table->integer('position')->after('level_name')->default(0);

            $table->index(['inspection_id', 'position']);
        });

        DB::statement('
            UPDATE inspection_levels il
            INNER JOIN (
                SELECT id, ROW_NUMBER() OVER (PARTITION BY inspection_id ORDER BY id) as row_num
                FROM inspection_levels
            ) ranked ON il.id = ranked.id
            SET il.position = ranked.row_num
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_levels', function (Blueprint $table) {
            $table->dropIndex(['inspection_id', 'position']);
            $table->dropColumn('position');
        });
    }
};
