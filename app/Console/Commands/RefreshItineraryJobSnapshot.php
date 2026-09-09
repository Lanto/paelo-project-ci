<?php

namespace App\Console\Commands;

use App\Services\ItineraryJobSnapshotService;
use Illuminate\Console\Command;

class RefreshItineraryJobSnapshot extends Command
{
    protected $signature = 'itinerary-job:refresh
                            {--company_id= : Limiter le remplissage à une compagnie}';

    protected $description = 'Remplit itinerary_job_snapshot à partir des assignations d\'itinéraires existantes';

    public function handle(ItineraryJobSnapshotService $service): int
    {
        $company_id = $this->option('company_id');
        $company_id = $company_id !== null && $company_id !== '' ? (int) $company_id : null;

        $this->info($company_id
            ? "Remplissage du snapshot pour la compagnie {$company_id}…"
            : 'Remplissage du snapshot pour toutes les compagnies…');

        $started = microtime(true);

        $result = $service->refresh($company_id, function (int $cid, int $inserted, int $total) {
            $this->line("  compagnie {$cid} : +{$inserted} lignes (total {$total})");
        });

        $seconds = round(microtime(true) - $started, 1);

        $this->info("Terminé : {$result['rows']} ligne(s) pour {$result['companies']} compagnie(s) en {$seconds}s.");

        return self::SUCCESS;
    }
}
