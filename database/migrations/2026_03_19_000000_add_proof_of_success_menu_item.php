<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('menus')->updateOrInsert(
            [
                'menu_level1' => 'management',
                'menu_level2' => 'proof_of_success',
                'menu_level3' => null,
            ],
            [
                'position' => 'LEFT',
                'number' => 51,
                'icon' => 'icon-park-outline:doc-success',
                'link' => '/{locale}/management/proof_of_success',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};

