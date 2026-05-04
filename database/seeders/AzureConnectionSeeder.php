<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\AzureConnection;
use App\Models\AzureEmailDomain;
use Illuminate\Support\Facades\Log;

class AzureConnectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Log::info('Starting Azure Connection Seeder');

        // Azure credentials from environment or config
        $clientId = env('AZURE_CLIENT_ID');
        $clientSecret = env('AZURE_CLIENT_SECRET');
        $tenantId = env('AZURE_TENANT_ID', 'common');
        $redirectUri = env('AZURE_REDIRECT_URI');

        if (!$clientId || !$clientSecret || !$redirectUri) {
            Log::warning('Azure credentials not found in environment, skipping seeding');
            return;
        }

        // Companies that previously had Azure SSO enabled
        $companiesToMigrate = [66, 69];

        foreach ($companiesToMigrate as $companyId) {
            $company = Company::find($companyId);

            if (!$company) {
                Log::warning("Company {$companyId} not found, skipping");
                continue;
            }

            // Check if already migrated
            $existing = AzureConnection::where('company_id', $companyId)->first();
            if ($existing) {
                Log::info("Azure connection already exists for company {$companyId}, skipping");
                continue;
            }

            // Create Azure connection
            $azureConnection = AzureConnection::create([
                'company_id' => $companyId,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'tenant_id' => $tenantId,
                'redirect_uri' => $redirectUri,
                'enabled' => true,
            ]);

            Log::info("Created Azure connection for company {$companyId}");
        }

        // Create email domain mappings
        $domainMappings = [
            'paelo.ca' => 1,
            'nsc-fd.com' => 15,
        ];

        foreach ($domainMappings as $domain => $companyId) {
            $company = Company::find($companyId);

            if (!$company) {
                Log::warning("Company {$companyId} not found for domain {$domain}, skipping");
                continue;
            }

            // Check if already migrated
            $existing = AzureEmailDomain::where('email_domain', $domain)->first();
            if ($existing) {
                Log::info("Email domain {$domain} already mapping to company {$existing->company_id}, skipping");
                continue;
            }

            // Create email domain mapping
            $emailDomain = AzureEmailDomain::create([
                'company_id' => $companyId,
                'email_domain' => $domain,
            ]);

            Log::info("Created email domain mapping: {$domain} -> company {$companyId}");
        }

        Log::info('Azure Connection Seeder completed successfully');
    }
}
