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
        $exists = DB::table('menus')
            ->where('menu_level1', 'trainings')
            ->where('menu_level2', 'formation_assignier')
            ->where('menu_level3', 'pending_queued_trainings')
            ->exists();

        if (!$exists) {
            $menuId = DB::table('menus')->insertGetId([
                'menu_level1' => 'trainings',
                'menu_level2' => 'formation_assignier',
                'menu_level3' => 'pending_queued_trainings',
                'position' => 'LEFT',
                'number' => 10,
                'icon' => 'fluent:book-compass-20-regular',
                'link' => '/{locale}/user-training-queue',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Rôles admin (1) et formateur/gestionnaire (5), comme les autres menus d'assignation
            foreach ([1, 5] as $roleId) {
                DB::table('roles_menus')->insertOrIgnore([
                    'role_id' => $roleId,
                    'menu_id' => $menuId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $menu = DB::table('menus')
            ->where('menu_level1', 'trainings')
            ->where('menu_level2', 'formation_assignier')
            ->where('menu_level3', 'pending_queued_trainings')
            ->first();

        if ($menu) {
            DB::table('roles_menus')->where('menu_id', $menu->id)->delete();
            DB::table('menus')->where('id', $menu->id)->delete();
        }
    }
};
