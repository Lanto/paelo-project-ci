<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('menus')->insert([
            [
                'menu_level1' => 'trainings', 
                'menu_level2' => 'training_management',
                'menu_level3' => 'traininig_copy', 
                'position' => 'LEFT',
                'number' => '109', 
                'icon' => 'material-symbols:content-copy-outline', 
                'link' => '/{locale}/training/copy', 
                'status' => '1'
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
