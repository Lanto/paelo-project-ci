<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajoute l'entrée de menu GESTION -> Strainer1_operator, visible uniquement
     * pour le rôle administrator (role_id = 7).
     */
    public function up(): void
    {
        $existing = DB::table('menus')
            ->where('menu_level1', 'management')
            ->where('menu_level2', 'strainer_operators')
            ->whereNull('menu_level3')
            ->first();

        // Auto-correction : une ancienne version plaçait ce menu en position TOP,
        // ce qui casse le rendu du menu horizontal. On force LEFT.
        if ($existing) {
            DB::table('menus')
                ->where('id', $existing->id)
                ->update([
                    'position' => 'LEFT',
                    'updated_at' => now(),
                ]);
        }

        if (!$existing) {
            $menuId = DB::table('menus')->insertGetId([
                'menu_level1' => 'management',
                'menu_level2' => 'strainer_operators',
                'menu_level3' => null,
                'position' => 'LEFT',
                'number' => 90,
                'icon' => 'solar:users-group-rounded-linear',
                'link' => '/{locale}/admin/strainer-operators',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Réservé au rôle administrator (7).
            DB::table('roles_menus')->insertOrIgnore([
                'role_id' => 7,
                'menu_id' => $menuId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $menu = DB::table('menus')
            ->where('menu_level1', 'management')
            ->where('menu_level2', 'strainer_operators')
            ->whereNull('menu_level3')
            ->first();

        if ($menu) {
            DB::table('roles_menus')->where('menu_id', $menu->id)->delete();
            DB::table('menus')->where('id', $menu->id)->delete();
        }
    }
};
