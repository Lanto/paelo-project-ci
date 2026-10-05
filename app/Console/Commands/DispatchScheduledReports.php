<?php

namespace App\Console\Commands;

use App\Jobs\SendScheduledReport;
use App\Models\ReportV2Config;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Recherche les rapports programmés dont la date d'exécution est atteinte
 * et met en file (queue) l'envoi par email.
 *
 * Exécutée régulièrement par le scheduler (voir App\Console\Kernel).
 */
class DispatchScheduledReports extends Command
{
    protected $signature = 'app:dispatch-scheduled-reports';
    protected $description = 'Met en file les rapports de formation programmés dont l\'échéance est atteinte';

    public function handle(): int
    {
        $now = Carbon::now();

        $configs = ReportV2Config::where('mode', 'scheduled')
            ->where('is_active', true)
            ->whereNotNull('next_run_at')
            ->where('next_run_at', '<=', $now)
            ->get();

        if ($configs->isEmpty()) {
            $this->info('Aucun rapport programmé à exécuter.');
            return 0;
        }

        $count = 0;
        foreach ($configs as $config) {
            // Dispatch sur la file ; la date d'exécution sert au calcul de période.
            SendScheduledReport::dispatch($config->id, $now->toDateTimeString());
            $count++;
            $this->info("Rapport programmé #{$config->id} ({$config->name}) mis en file pour {$config->recipient}.");
        }

        $this->info("{$count} rapport(s) programmé(s) mis en file.");

        return 0;
    }
}
