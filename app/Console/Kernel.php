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
        $schedule->command('app:renew-user-inspections')
            ->dailyAt('00:01')
            ->sendOutputTo(storage_path('logs/renew-user-inspections.log'));
    }

    /**
     * commands
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
