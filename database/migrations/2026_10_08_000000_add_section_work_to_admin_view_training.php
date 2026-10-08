<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajoute les champs "Section" (training_section_id) et "Poste" (training_work_id)
     * au système de préférences d'affichage des formations (admin_view_training),
     * au même titre que "Département" (training_department_id).
     *
     * Les lignes avec company_id = NULL servent de modèle par défaut, répliqué
     * automatiquement par compagnie via App\Helper\TableView::is_visible_training().
     */
    public function up(): void
    {
        $now = now();

        $fields = [
            ['column_name' => 'training_section_id', 'full_name' => 'Section'],
            ['column_name' => 'training_work_id',    'full_name' => 'Job'],
        ];

        foreach ($fields as $field) {
            // Modèle par défaut (company_id = NULL)
            $exists = DB::table('admin_view_training')
                ->whereNull('company_id')
                ->where('column_name', $field['column_name'])
                ->exists();

            if (!$exists) {
                DB::table('admin_view_training')->insert([
                    'company_id'        => null,
                    'column_name'       => $field['column_name'],
                    'full_name'         => $field['full_name'],
                    'visible_trainings' => 1,
                    'visible_results'   => 1,
                    'visible_dashboard' => 1,
                    'visible_folder'    => 1,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);
            }

            // Compagnies déjà initialisées : on insère la préférence manquante
            $companyIds = DB::table('admin_view_training')
                ->whereNotNull('company_id')
                ->distinct()
                ->pluck('company_id');

            foreach ($companyIds as $companyId) {
                $companyExists = DB::table('admin_view_training')
                    ->where('company_id', $companyId)
                    ->where('column_name', $field['column_name'])
                    ->exists();

                if (!$companyExists) {
                    DB::table('admin_view_training')->insert([
                        'company_id'        => $companyId,
                        'column_name'       => $field['column_name'],
                        'full_name'         => $field['full_name'],
                        'visible_trainings' => 1,
                        'visible_results'   => 1,
                        'visible_dashboard' => 1,
                        'visible_folder'    => 1,
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        DB::table('admin_view_training')
            ->whereIn('column_name', ['training_section_id', 'training_work_id'])
            ->delete();
    }
};
