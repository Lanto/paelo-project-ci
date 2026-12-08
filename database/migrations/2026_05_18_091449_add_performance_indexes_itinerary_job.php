<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Index de performance pour la page itinerary-job du dashboard.
     *
     * Problèmes corrigés :
     * - N+1 sur UserTrainingJob (user_id + job_training_group_id)
     * - Scan complet sur assigned_training (company_id + user_id)
     * - Join lent sur job_training_selection (training_id)
     * - Filtre lent sur users (location_id, company_id, is_deleted, status)
     */
    public function up(): void
    {
        // --- user_training_job ---
        // Utilisé dans la map pré-chargée : whereIn(user_id) + whereIn(job_training_group_id)
        $this->addIndexIfMissing('user_training_job', 'idx_utj_user_jtg', ['user_id', 'job_training_group_id']);

        // --- assigned_training ---
        // Filtre principal : company_id + user_id (très fréquent)
        $this->addIndexIfMissing('assigned_training', 'idx_at_company_user', ['company_id', 'user_id']);
        // Join sur training_id
        $this->addIndexIfMissing('assigned_training', 'idx_at_training_id', ['training_id']);

        // --- job_training_selection ---
        // Join : job_training_selection.training_id = assigned_training.training_id
        $this->addIndexIfMissing('job_training_selection', 'idx_jts_training_jtg', ['training_id', 'job_training_group_id']);

        // --- users ---
        // Filtre location_id (cas de la requête avec location_id=90)
        $this->addIndexIfMissing('users', 'idx_users_location_company', ['location_id', 'company_id', 'is_deleted', 'status']);

        // --- user_training ---
        // Chargé via eager loading depuis assigned_training
        $this->addIndexIfMissing('user_training', 'idx_ut_user_training', ['user_id', 'training_id']);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('user_training_job', 'idx_utj_user_jtg');
        $this->dropIndexIfExists('assigned_training', 'idx_at_company_user');
        $this->dropIndexIfExists('assigned_training', 'idx_at_training_id');
        $this->dropIndexIfExists('job_training_selection', 'idx_jts_training_jtg');
        $this->dropIndexIfExists('users', 'idx_users_location_company');
        $this->dropIndexIfExists('user_training', 'idx_ut_user_training');
    }

    // -------------------------------------------------------------------------

    private function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $exists = collect(DB::select("SHOW INDEX FROM `{$table}`"))
            ->pluck('Key_name')
            ->contains($indexName);

        if (! $exists) {
            Schema::table($table, function (Blueprint $table) use ($indexName, $columns) {
                $table->index($columns, $indexName);
            });
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $exists = collect(DB::select("SHOW INDEX FROM `{$table}`"))
            ->pluck('Key_name')
            ->contains($indexName);

        if ($exists) {
            Schema::table($table, function (Blueprint $table) use ($indexName) {
                $table->dropIndex($indexName);
            });
        }
    }
};
