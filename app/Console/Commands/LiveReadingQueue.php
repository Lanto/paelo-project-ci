<?php

namespace App\Console\Commands;

use App\Http\Controllers\Training\LiveReadingController;
use App\Models\LiveReading;
use Illuminate\Console\Command;
use Illuminate\Http\Request;

class LiveReadingQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:live-reading-queue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Live Reading Queue';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $live_readings = LiveReading::select('id')->where('queue', '>', 0)->where('completed', 1)->get();
        foreach ($live_readings as $live_reading)
        {
            $request = new Request(['locale' => env('APP_LOCALE', 'en')]);
            $liveReadingController = new LiveReadingController($request);
            $liveReadingController->attestation($request, $request->locale, $live_reading->id);
            $live_reading->queue = 0;
            $live_reading->save();
        }
    }
}
