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
        Schema::table('inspection_components', function (Blueprint $table) {
            $table->integer('position')->default(0)->after('location_id');
            
            $table->index(['location_id', 'position']);
        });

        DB::statement('
            UPDATE inspection_components ic
            INNER JOIN (
                SELECT id, ROW_NUMBER() OVER (PARTITION BY location_id ORDER BY id) as row_num
                FROM inspection_components
            ) ranked ON ic.id = ranked.id
            SET ic.position = ranked.row_num
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_components', function (Blueprint $table) {
            $table->dropIndex(['location_id', 'position']);
            $table->dropColumn('position');
        });
    }
};
