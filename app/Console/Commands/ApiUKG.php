<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\UKGController;
use Illuminate\Console\Command;

class ApiUKG extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:api-ukg';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'API UKG';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ukgController = new UKGController();

        $ukgController->execute();
    }
}
