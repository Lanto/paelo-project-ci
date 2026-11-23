<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Nettoyage des sondages personnels (category_id = 5) assignés en double.
 *
 * Bug corrigé : l'assignation d'un groupe de formations / itinéraire / département créait
 * un sondage par formation du lot (store_other, store_department_group).
 *
 * Un doublon = plusieurs lignes user_training de category_id 5 avec le même
 * (company_id, user_id, training_id, assigned_date), toutes référencées comme `survey_id`
 * par une formation parente (signature du bug : une assignation de sondage isolée n'est
 * jamais touchée).
 *
 * Phase de test : limité à la compagnie COMPANY_ID (1).
 *
 * Règle de conservation : le sondage terminé s'il existe, sinon un sondage commencé (score > 0
 * ou temps > 0), sinon le plus ancien (id le plus petit) : au moins un sondage reste toujours.
 * Les autres sont supprimés SEULEMENT s'ils sont non commencés (score 0 et temps 00:00:00),
 * sans formulaire et hors snapshot d'itinéraire. Un doublon commencé est conservé et journalisé. Les `survey_id` des formations parentes
 * sont réorientés vers le sondage conservé.
 *
 * Les lignes supprimées sont sauvegardées en JSON dans storage/app avant suppression.
 */
return new class extends Migration
{
    /** Phase de test : seule la compagnie 1 est nettoyée (mettre à null pour toutes les compagnies). */
    private const COMPANY_ID = 1;

    public function up(): void
    {
        $candidates = DB::table('user_training as s')
            ->where('s.category_id', 5)
            ->where('s.company_id', self::COMPANY_ID)
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))->from('user_training as p')->whereColumn('p.survey_id', 's.id');
            })
            ->select('s.id', 's.company_id', 's.user_id', 's.training_id', 's.assigned_date',
                's.attestation', 's.attest_date', 's.certification', 's.cert_date')
            ->orderBy('s.id')
            ->get();

        $groups = $candidates
            ->groupBy(fn ($r) => implode('|', [$r->company_id, $r->user_id, $r->training_id, $r->assigned_date]))
            ->filter(fn ($rows) => $rows->count() > 1);

        if ($groups->isEmpty()) {
            Log::info('Nettoyage sondages : aucun doublon détecté.');
            return;
        }

        $backup = [];
        $deleted = 0;
        $kept_touched = 0;

        DB::transaction(function () use ($groups, &$backup, &$deleted, &$kept_touched) {
            foreach ($groups as $rows) {
                $ids = $rows->pluck('id')->all();
                $completed = $rows->filter(fn ($r) => $this->isCompleted($r))->pluck('id')->all();
                $started = array_values(array_filter($ids, fn ($id) => in_array($id, $completed) || $this->isStarted($id)));

                // Conservé : terminé > commencé (score ou temps) > plus ancien (au moins un reste toujours)
                $keeper = $completed[0] ?? $started[0] ?? $ids[0];

                $to_delete = [];
                foreach ($ids as $id) {
                    if ($id === $keeper) {
                        continue;
                    }
                    // Seuls les sondages non commencés (score 0 et temps 00:00:00) sont supprimés
                    if (in_array($id, $started) || $this->isProtected($id)) {
                        $kept_touched++;
                        Log::warning('Nettoyage sondages : doublon conservé car utilisé', ['user_training_id' => $id, 'keeper' => $keeper]);
                        continue;
                    }
                    $to_delete[] = $id;
                }

                if (!$to_delete) {
                    continue;
                }

                $assigned_ids = DB::table('assigned_training')->whereIn('user_training_id', $to_delete)->pluck('id')->all();
                $record_ids = DB::table('track_record')->whereIn('user_training_id', $to_delete)->pluck('id')->all();

                $backup[] = [
                    'keeper' => $keeper,
                    'user_training' => DB::table('user_training')->whereIn('id', $to_delete)->get()->all(),
                    'assigned_training' => DB::table('assigned_training')->whereIn('id', $assigned_ids)->get()->all(),
                ];

                // Les formations parentes pointent désormais vers le sondage conservé
                DB::table('user_training')->whereIn('survey_id', $to_delete)->update(['survey_id' => $keeper]);
                DB::table('assigned_training')->whereIn('survey_id', $to_delete)->update(['survey_id' => $keeper]);

                // Enfants, puis lignes (même ordre que UserTrainingController::destroy_related)
                if ($record_ids) {
                    DB::table('track_record_answer')->whereIn('track_record_id', $record_ids)->delete();
                }
                DB::table('track_record')->whereIn('user_training_id', $to_delete)->delete();
                DB::table('user_training_modules')->whereIn('user_training_id', $to_delete)->delete();
                DB::table('supervisors')->whereIn('user_training_id', $to_delete)->delete();
                DB::table('instructors')->whereIn('user_training_id', $to_delete)->delete();
                if ($assigned_ids) {
                    DB::table('activities')->whereIn('assigned_training_id', $assigned_ids)->delete();
                    DB::table('assigned_training')->whereIn('id', $assigned_ids)->delete();
                }
                $deleted += DB::table('user_training')->whereIn('id', $to_delete)->delete();
            }

            // Sauvegarde écrite avant le commit : en cas d'échec d'écriture, tout est annulé
            if ($backup) {
                $path = storage_path('app/survey-dedup-backup-' . date('Ymd-His') . '.json');
                if (file_put_contents($path, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
                    throw new RuntimeException("Impossible d'écrire la sauvegarde : $path");
                }
            }
        });

        Log::info('Nettoyage sondages terminé', ['groupes' => $groups->count(), 'supprimes' => $deleted, 'conserves_utilises' => $kept_touched]);
    }

    /** Non réversible : restaurer depuis storage/app/survey-dedup-backup-*.json si nécessaire. */
    public function down(): void
    {
    }

    private function isCompleted($row): bool
    {
        return ($row->attestation && $row->attest_date) || ($row->certification && $row->cert_date);
    }

    /**
     * Commencé = score > 0 ou temps > 0, mêmes règles que UserTraining::score() et duration() :
     * score = somme des scores (négatifs ramenés à 0) des modules Exam, temps = somme de track_record.duration.
     */
    private function isStarted(int $user_training_id): bool
    {
        $score = DB::table('user_training_modules')
            ->where('user_training_id', $user_training_id)
            ->where('type', 'Exam')
            ->where('score', '>', 0)
            ->exists();

        $duration = DB::table('track_record')
            ->where('user_training_id', $user_training_id)
            ->where('duration', '>', 0)
            ->exists();

        return $score || $duration;
    }

    /** Formulaires remplis ou snapshot d'itinéraire : on ne supprime pas. */
    private function isProtected(int $user_training_id): bool
    {
        $assigned_ids = DB::table('assigned_training')->where('user_training_id', $user_training_id)->pluck('id');

        if ($assigned_ids->isNotEmpty() && Schema::hasTable('user_forms')
            && DB::table('user_forms')->whereIn('assigned_training_id', $assigned_ids)->exists()) {
            return true;
        }

        return Schema::hasTable('itinerary_job_snapshot')
            && DB::table('itinerary_job_snapshot')->where('user_training_id', $user_training_id)->exists();
    }
};
