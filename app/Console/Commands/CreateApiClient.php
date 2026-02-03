<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ApiClient;
use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CreateApiClient extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api-client:create {company_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an API client';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $company_id = $this->argument('company_id');
        $company = Company::findOrFail($company_id);
        $client_id = Str::slug($company->name) . '-' . Str::random(6);
        $client_secret = Str::random(32);

        ApiClient::create([
            'id' => Str::uuid(),
            'company_id' => $company_id,
            'client_id' => $client_id,
            'client_secret' => Hash::make($client_secret),
            'scopes' => ['api_access'],
            'abilities' => ['api_access'],
            'is_active' => true,
        ]);

        $this->info('API Client created');
        $this->line('Client ID: ' . $client_id);
        $this->line('Client Secret (save it): ' . $client_secret);
    }
}
