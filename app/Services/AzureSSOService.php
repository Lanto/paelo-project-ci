<?php

namespace App\Services;

use App\Models\Company;
use App\Models\AzureConnection;
use App\Models\AzureEmailDomain;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Exception;

class AzureSSOService
{
    /**
     * Reconfigure Socialite dynamically with company's Azure credentials
     *
     * @param AzureConnection $config
     * @return void
     */
    public function configureSocialiteForCompany(AzureConnection $config): void
    {
        config([
            'services.azure.client_id'     => $config->client_id,
            'services.azure.client_secret' => $config->client_secret,
            'services.azure.redirect'      => $config->redirect_uri,
            'services.azure.tenant'        => $config->tenant_id,
        ]);

        Log::info('Azure SSO: Socialite reconfigured for company', [
            'company_id' => $config->company_id,
            'tenant_id'  => $config->tenant_id,
        ]);
    }

    /**
     * Find company by login_code and verify Azure SSO is enabled
     *
     * @param string $loginCode
     * @return Company|null
     */
    public function getCompanyByLoginCode(string $loginCode): ?Company
    {
        $company = Company::where('login_code', $loginCode)
            ->whereHas('azureConnection', fn($q) => $q->where('enabled', true))
            ->first();

        if (!$company) {
            Log::warning('Azure SSO: No company found for login_code or SSO disabled', [
                'login_code' => $loginCode,
            ]);
        }

        return $company;
    }
    public function getCompanyByEmailDomain(string $email): ?Company
    {
        // Extract domain from email
        $domain = strtolower(substr(strrchr($email, "@"), 1));

        if (empty($domain)) {
            Log::warning('Azure SSO: Invalid email domain', ['email' => $email]);
            return null;
        }

        Log::info('Azure SSO: Looking for company by email domain', ['domain' => $domain]);

        // Find company by email domain
        $emailDomain = AzureEmailDomain::where('email_domain', $domain)->first();

        if ($emailDomain) {
            Log::info('Azure SSO: Company found by email domain', [
                'domain' => $domain,
                'company_id' => $emailDomain->company_id,
            ]);
            return $emailDomain->company;
        }

        Log::warning('Azure SSO: No company found for email domain', ['domain' => $domain]);
        return null;
    }

    /**
     * Get Azure config for company
     *
     * @param Company|int $company
     * @return AzureConnection|null
     */
    public function getAzureConfigForCompany($company): ?AzureConnection
    {
        if (is_int($company)) {
            $company = Company::find($company);
            if (!$company) {
                Log::error('Azure SSO: Company not found', ['company_id' => $company]);
                return null;
            }
        }

        $azureConnection = $company->azureConnection;

        if (!$azureConnection) {
            Log::warning('Azure SSO: No Azure connection configured', [
                'company_id' => $company->id,
                'company_name' => $company->name,
            ]);
            return null;
        }

        if (!$azureConnection->enabled) {
            Log::warning('Azure SSO: Azure connection is disabled', [
                'company_id' => $company->id,
                'company_name' => $company->name,
            ]);
            return null;
        }

        Log::info('Azure SSO: Azure config retrieved', [
            'company_id' => $company->id,
            'tenant_id' => $azureConnection->tenant_id,
        ]);

        return $azureConnection;
    }

    /**
     * Build Azure OAuth URL for company
     *
     * @param Company $company
     * @return string|null
     */
    public function getAzureRedirectUrl(Company $company): ?string
    {
        $config = $this->getAzureConfigForCompany($company);

        if (!$config) {
            return null;
        }

        // Build Azure OAuth URL
        $clientId = urlencode($config->client_id);
        $redirectUri = urlencode($config->redirect_uri);
        $tenantId = $config->tenant_id;
        $scope = urlencode('openid profile email');

        return "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/authorize?" .
               "client_id={$clientId}&" .
               "redirect_uri={$redirectUri}&" .
               "response_type=code&" .
               "scope={$scope}";
    }

    /**
     * Authenticate user from Azure
     *
     * @param object $azureUser (from Socialite)
     * @param Company $company
     * @return User|null
     */
    public function authenticateUser($azureUser, Company $company): ?User
    {
        $email = $azureUser->getEmail();
        $azureId = $azureUser->getId();
        $name = $azureUser->getName();

        Log::info('Azure SSO: Authenticating user', [
            'email' => $email,
            'azure_id' => $azureId,
            'company_id' => $company->id,
        ]);

        // Validate minimal data
        if (empty($azureId) || empty($email)) {
            Log::error('Azure SSO: Missing required data', [
                'email' => $email,
                'azure_id' => $azureId,
            ]);
            throw new Exception('Authentication data incomplete');
        }

        // Check if user already has azure_id linked
        $user = User::where('azure_id', $azureId)
            ->where('is_deleted', 0)
            ->first();

        if ($user) {
            Log::info('Azure SSO: User found by azure_id', [
                'user_id' => $user->id,
                'email' => $email,
            ]);

            // Verify user belongs to correct company
            if ($user->company_id !== $company->id) {
                Log::warning('Azure SSO: User company mismatch', [
                    'user_id' => $user->id,
                    'expected_company_id' => $company->id,
                    'actual_company_id' => $user->company_id,
                ]);
                throw new Exception('User company mismatch');
            }

            return $user;
        }

        // Try to find user by email and link them (same company)
        $user = User::where('email', $email)
            ->where('is_deleted', 0)
            ->where('status', 1)
            ->where('company_id', $company->id)
            ->first();

        if ($user) {
            // Check if user already has different azure_id
            if (!empty($user->azure_id) && $user->azure_id !== $azureId) {
                Log::warning('Azure SSO: User already linked to different azure_id', [
                    'user_id' => $user->id,
                    'email' => $email,
                    'existing_azure_id' => $user->azure_id,
                    'new_azure_id' => $azureId,
                ]);
                throw new Exception('Ce compte email est déjà associé à un autre compte Microsoft. Contactez votre administrateur.');
            }

            // Link user to Azure
            $user->update([
                'azure_id' => $azureId,
                'name' => $name,
            ]);

            Log::info('Azure SSO: User linked to Azure account', [
                'user_id' => $user->id,
                'email' => $email,
                'azure_id' => $azureId,
            ]);

            return $user;
        }

        // Check if user exists in another company (active or not)
        $userOtherCompany = User::where('email', $email)
            ->where('is_deleted', 0)
            ->where('company_id', '!=', $company->id)
            ->first();

        if ($userOtherCompany) {
            Log::warning('Azure SSO: User exists in another company', [
                'email' => $email,
                'requested_company_id' => $company->id,
                'found_company_id' => $userOtherCompany->company_id,
                'user_status' => $userOtherCompany->status,
            ]);

            // Resolve supervisor name if available
            $supervisorInfo = '';
            if (!empty($userOtherCompany->supervisor)) {
                $supervisorIds = explode(',', $userOtherCompany->supervisor);
                $firstSupervisor = User::find(trim($supervisorIds[0]));
                if ($firstSupervisor) {
                    $supervisorInfo = " Veuillez contacter votre supérieur : {$firstSupervisor->name} ({$firstSupervisor->email}).";
                }
            }

            throw new Exception(
                "Un compte avec cette adresse email existe déjà dans une autre organisation. " .
                "Veuillez contacter votre supérieur pour vérifier votre accès.{$supervisorInfo}"
            );
        }

        // No user found at all
        Log::warning('Azure SSO: No eligible user found', [
            'email' => $email,
            'company_id' => $company->id,
        ]);
        throw new Exception('Aucun compte actif trouvé pour cette adresse email. Contactez votre administrateur.');
    }

    /**
     * Validate user can login
     *
     * @param User $user
     * @return bool
     */
    public function validateUserCanLogin(User $user): bool
    {
        if ($user->status <= 0) {
            Log::warning('Azure SSO: User inactive or locked', [
                'user_id' => $user->id,
                'status' => $user->status,
            ]);
            return false;
        }

        if (empty($user->company_id)) {
            Log::error('Azure SSO: User has no company assigned', [
                'user_id' => $user->id,
            ]);
            return false;
        }

        if ($user->is_deleted) {
            Log::warning('Azure SSO: User deleted', [
                'user_id' => $user->id,
            ]);
            return false;
        }

        return true;
    }
}
