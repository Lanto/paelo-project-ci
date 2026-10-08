<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * schedule
     */
    protected function schedule(Schedule $schedule): void
    {
        // Assignation LMS (priorité 1) : à 00h00 de la date d'assignation
        $schedule->command('training:queue-assign 1')
            ->dailyAt('00:00')
            ->withoutOverlapping()
            ->sendOutputTo(storage_path('logs/training-queue-assign-p1.log'));

        // Assignation par lot (priorité 2) : à 20h de la date d'assignation
        $schedule->command('training:queue-assign 2')
            ->dailyAt('20:00')
            ->withoutOverlapping()
            ->sendOutputTo(storage_path('logs/training-queue-assign-p2.log'));

        // app/Commands/LiveReadingQueue
        $schedule->command('app:live-reading-queue')
            ->everyMinute()
            ->sendOutputTo(storage_path('logs/live-reading-queue.log'));
        
        // app/Commands/TrainingPurchaseQueue
        $schedule->command('app:training-purchase-queue')
            ->everyMinute()
            ->sendOutputTo(storage_path('logs/training-purchase-queue.log'));
        
        // app/Commands/TrainingMajorUpdateQueue
        $schedule->command('app:training-major-update-queue')
            ->everyFiveMinutes()
            ->sendOutputTo(storage_path('logs/training-major-update-queue.log'));
        
        // app/Console/Commands/ApiEvolia.php
        $schedule->command('app:api-evolia')
            ->dailyAt('20:00')
            ->sendOutputTo(storage_path('logs/api-evolia.log'));

        // app/Console/Commands/RenewUserInspections.php
        $renewalLogDirectory = storage_path('logs/renew-user-inspections');
        if (! is_dir($renewalLogDirectory)) {
            mkdir($renewalLogDirectory, 0755, true);
        }
        $schedule->command('app:renew-user-inspections')
            ->dailyAt('00:01')
            ->sendOutputTo($renewalLogDirectory.'/'.now()->format('Y-m-d_His').'.log');

        // Réassignation automatique des formations expirées (entreprises qui l'ont activé)
        $schedule->command('app:auto-reassign-expired-trainings')
            ->dailyAt('00:05')
            ->withoutOverlapping()
            ->sendOutputTo(storage_path('logs/auto-reassign-expired-trainings.log'));

        // Notification formateurs 1 mois / 1 jour avant expiration (réassignation auto désactivée)
        $schedule->command('app:notify-trainers-expiring-trainings')
            ->dailyAt('00:06')
            ->withoutOverlapping()
            ->sendOutputTo(storage_path('logs/notify-trainers-expiring-trainings.log'));

        // Rapports de formation programmés (envoi récurrent par email)
        // Vérification horaire : met en file les rapports dont l'échéance est atteinte.
        $schedule->command('app:dispatch-scheduled-reports')
            ->hourly()
            ->withoutOverlapping()
            ->sendOutputTo(storage_path('logs/dispatch-scheduled-reports.log'));
    }

    /**
     * commands
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
