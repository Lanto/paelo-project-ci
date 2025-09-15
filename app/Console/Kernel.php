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
        $schedule->command('app:live-reading-queue')
            ->everyMinute()
            ->sendOutputTo(storage_path('logs/live-reading-queue.log'));
        
        $schedule->command('app:training-purchase-queue')
            ->everyMinute()
            ->sendOutputTo(storage_path('logs/training-purchase-queue.log'));
    }

    /**
     * commands
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
