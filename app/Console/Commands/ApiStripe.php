<?php

namespace App\Console\Commands;

use App\Http\Controllers\Training\TrainingPurchaseController;
use Illuminate\Console\Command;
use Illuminate\Http\Request;

class ApiStripe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:api-stripe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'API Stripe';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $request = new Request(['locale' => env('APP_LOCALE', 'en')]);
        $trainingPurchaseController = new TrainingPurchaseController($request);
        $trainingPurchaseController->retrieve_invoice();
    }
}
