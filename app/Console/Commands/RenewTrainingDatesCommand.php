<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\UserTraining;

/**
 * Ajout / correction massive des "dates de renouvellement" (refresh_date) sur
 * les assignations de formation COMPLÉTÉES.
 *
 * --------------------------------------------------------------------------
 * SUPPOSITIONS SUR LE SCHÉMA (à adapter si votre base diffère)
 * --------------------------------------------------------------------------
 * - Modèle : App\Models\UserTraining  (table : `user_training`)
 * - "Complété" (status completed / completed_at IS NOT NULL) est représenté
 *   dans ce schéma par une attestation OU une certification obtenue :
 *       (attestation > 0 AND attest_date IS NOT NULL)
 *    OR (certification > 0 AND cert_date IS NOT NULL)
 * - Date de complétion (= "completed_at") : `attest_date` sinon `cert_date`
 *   (colonnes de type DATE, format 'Y-m-d').
 * - Date de renouvellement (= "renewal_date") : colonne `refresh_date`
 *   (type DATE, format 'Y-m-d').
 * - Filtres : `company_id` et `training_id` existent sur `user_training`.
 *
 * >>> Pour mapper à VOTRE schéma, ajustez les constantes ci-dessous. <<<
 */
class RenewTrainingDatesCommand extends Command
{
    /**
     * Signature :
     *   php artisan renew:dates {company_id?} {training_id?} {duration=1} [--dry-run]
     */
    protected $signature = 'renew:dates
                            {company_id? : (optionnel) Filtrer par entreprise}
                            {training_id? : (optionnel) Filtrer par formation}
                            {duration=1 : Nombre d\'années à ajouter (défaut 1)}
                            {--dry-run : Simuler sans rien modifier en base}';

    protected $description = 'Ajout / correction massive des dates de renouvellement (refresh_date) sur les formations complétées.';

    // -------------------------------------------------------------------------
    // MAPPING COLONNES (adapter ici si votre schéma diffère)
    // -------------------------------------------------------------------------
    private const COL_RENEWAL   = 'refresh_date';   // "renewal_date"
    private const COL_COMPANY   = 'company_id';
    private const COL_TRAINING  = 'training_id';
    private const CHUNK_SIZE    = 500;

    public function handle(): int
    {
        $start = microtime(true);

        $companyId  = $this->argument('company_id');
        $trainingId = $this->argument('training_id');
        $duration   = (int) $this->argument('duration');
        $dryRun     = (bool) $this->option('dry-run');

        if ($duration <= 0) {
            $this->error('Le paramètre "duration" doit être un entier positif (nombre d\'années).');
            return self::FAILURE;
        }

        if ($dryRun) {
            $this->warn('MODE DRY-RUN : aucune donnée ne sera modifiée.');
        }
        $this->info("Durée de renouvellement : +{$duration} an(s).");

        // ---------------------------------------------------------------------
        // Requête de base : uniquement les formations COMPLÉTÉES.
        // (attestation+attest_date) OU (certification+cert_date).
        // ---------------------------------------------------------------------
        $query = UserTraining::query()
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->where('attestation', '>', 0)->whereNotNull('attest_date')->where('attest_date', '!=', '');
                })->orWhere(function ($q2) {
                    $q2->where('certification', '>', 0)->whereNotNull('cert_date')->where('cert_date', '!=', '');
                });
            });

        if ($companyId !== null) {
            $query->where(self::COL_COMPANY, $companyId);
        }
        if ($trainingId !== null) {
            $query->where(self::COL_TRAINING, $trainingId);
        }

        $total = (clone $query)->count();
        if ($total === 0) {
            $this->info('Aucune formation complétée ne correspond aux filtres.');
            return self::SUCCESS;
        }

        $this->info("Enregistrements complétés à traiter : {$total}");

        // Compteurs de résultats.
        $case1 = 0; // renewal_date était NULL -> ajoutée
        $case2 = 0; // renewal_date existait  -> étendue
        $skipped = 0;

        $this->output->progressStart($total);

        // ---------------------------------------------------------------------
        // Traitement par lots avec chunkById (évite les fuites mémoire).
        // Chaque lot est encapsulé dans une transaction pour l'intégrité.
        // ---------------------------------------------------------------------
        $query->orderBy('id')->chunkById(self::CHUNK_SIZE, function ($rows) use (
            $duration, $dryRun, &$case1, &$case2, &$skipped
        ) {
            if (!$dryRun) {
                DB::beginTransaction();
            }

            try {
                foreach ($rows as $row) {
                    $renewalCol = self::COL_RENEWAL;
                    $currentRenewal = $row->{$renewalCol};

                    if (empty($currentRenewal)) {
                        // CAS 1 : pas de date de renouvellement -> base = date de
                        // complétion (attest_date/cert_date), sinon date du jour.
                        $base = $this->completionDate($row) ?? date('Y-m-d');
                        $newDate = $this->addYears($base, $duration);
                        $case1++;
                    } else {
                        // CAS 2 : date existante -> on l'étend de $duration années.
                        $newDate = $this->addYears((string) $currentRenewal, $duration);
                        $case2++;
                    }

                    if ($newDate === null) {
                        $skipped++;
                        $this->output->progressAdvance();
                        continue;
                    }

                    if (!$dryRun) {
                        $row->{$renewalCol} = $newDate;
                        $row->save();

                        // SYNCHRONISATION : propager la date de renouvellement aux
                        // assigned_training liés, afin que TOUTES les pages (suivi des
                        // formations/résultats, etc.) affichent la même valeur.
                        DB::table('assigned_training')
                            ->where('user_training_id', $row->id)
                            ->update(['refresh_date' => $newDate]);
                    }

                    $this->output->progressAdvance();
                }

                if (!$dryRun) {
                    DB::commit();
                }
            } catch (\Throwable $e) {
                if (!$dryRun) {
                    DB::rollBack();
                }
                Log::error('renew:dates - échec sur un lot : ' . $e->getMessage());
                $this->newLine();
                $this->error('Erreur sur un lot : ' . $e->getMessage());
            }

            return true; // continuer avec le lot suivant
        }, 'id');

        $this->output->progressFinish();

        // ---------------------------------------------------------------------
        // Résumé.
        // ---------------------------------------------------------------------
        $elapsed = round(microtime(true) - $start, 2);

        $this->newLine();
        $this->table(
            ['Indicateur', 'Valeur'],
            [
                ['Cas 1 (renewal_date ajoutée)', $case1],
                ['Cas 2 (renewal_date étendue)', $case2],
                ['Ignorés (date invalide)', $skipped],
                ['Total traité', $case1 + $case2 + $skipped],
                ['Mode', $dryRun ? 'DRY-RUN (aucune écriture)' : 'EXÉCUTION'],
                ['Temps d\'exécution', $elapsed . ' s'],
            ]
        );

        if ($dryRun) {
            $this->warn('Dry-run terminé. Relancez sans --dry-run pour appliquer les changements.');
        } else {
            $this->info('Renouvellement des dates terminé.');
        }

        Log::info('renew:dates terminé', [
            'case1' => $case1, 'case2' => $case2, 'skipped' => $skipped,
            'dry_run' => $dryRun, 'duration' => $duration, 'elapsed_s' => $elapsed,
        ]);

        return self::SUCCESS;
    }

    /**
     * Retourne la date de complétion (attest_date sinon cert_date) au format Y-m-d.
     */
    private function completionDate(UserTraining $row): ?string
    {
        if ($row->attestation && !empty($row->attest_date)) {
            return date('Y-m-d', strtotime((string) $row->attest_date));
        }
        if ($row->certification && !empty($row->cert_date)) {
            return date('Y-m-d', strtotime((string) $row->cert_date));
        }
        return null;
    }

    /**
     * Ajoute $years années à une date 'Y-m-d' (ou parsable) et renvoie 'Y-m-d'.
     * Renvoie null si la date de base est invalide.
     */
    private function addYears(string $date, int $years): ?string
    {
        $ts = strtotime($date);
        if ($ts === false) {
            return null;
        }
        try {
            $dt = new \DateTime(date('Y-m-d', $ts));
            $dt->modify('+' . $years . ' year');
            return $dt->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
