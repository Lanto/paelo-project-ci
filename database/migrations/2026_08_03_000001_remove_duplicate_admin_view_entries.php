<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Supprime les doublons dans la table admin_view.
     * Garde la première entrée pour chaque (company_id, column_name) et supprime les autres.
     */
    public function up(): void
    {
        // Trouver les doublons par company_id + column_name
        $duplicates = DB::table('admin_view')
            ->select('company_id', 'column_name', DB::raw('MIN(id) as keep_id'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('company_id', 'column_name')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($duplicates as $dup) {
            // Supprimer toutes les entrées sauf celle avec le plus petit ID
            DB::table('admin_view')
                ->where('company_id', $dup->company_id)
                ->where('column_name', $dup->column_name)
                ->where('id', '!=', $dup->keep_id)
                ->delete();
        }

        // Aussi pour les entrées sans company_id (defaults)
        $duplicatesNull = DB::table('admin_view')
            ->select('column_name', DB::raw('MIN(id) as keep_id'), DB::raw('COUNT(*) as cnt'))
            ->whereNull('company_id')
            ->groupBy('column_name')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($duplicatesNull as $dup) {
            DB::table('admin_view')
                ->whereNull('company_id')
                ->where('column_name', $dup->column_name)
                ->where('id', '!=', $dup->keep_id)
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Impossible de restaurer les doublons supprimés
    }
};
