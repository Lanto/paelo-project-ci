<?php

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\AzureSSOService;

$azureSSOService = new AzureSSOService();

/**
 * Azure SSO Redirect Route
 *
 * Flow:
 *  1. Récupère le login_code depuis la session (mis en place par AuthenticatedSessionController)
 *  2. Trouve la company correspondante dans companies
 *  3. Charge la config Azure depuis azure_connections
 *  4. Reconfigure Socialite dynamiquement
 *  5. Redirige vers Azure
 */
Route::get('/auth/redirect', function (Illuminate\Http\Request $request) use ($azureSSOService) {
    try {
        $company = null;

        // 1. Priorité : company_id déjà en session (mis par AuthenticatedSessionController via login_code)
        if (session()->has('azure_sso_company_id')) {
            $company = Company::find(session('azure_sso_company_id'));
        }

        // 2. Fallback : login_code passé en query string
        if (!$company && $request->has('login_code')) {
            $company = $azureSSOService->getCompanyByLoginCode($request->input('login_code'));
            if ($company) {
                session(['azure_sso_company_id' => $company->id]);
            }
        }

        // 3. Fallback : company_id explicite en query string
        if (!$company && $request->has('company_id')) {
            $company = Company::find($request->input('company_id'));
            if ($company) {
                session(['azure_sso_company_id' => $company->id]);
            }
        }

        if (!$company) {
            Log::error('Azure SSO: Impossible de déterminer la company pour le redirect');
            return redirect('/en/login')->withErrors('Lien de connexion SSO invalide ou expiré.');
        }

        // 4. Charger la config Azure depuis azure_connections
        $azureConfig = $azureSSOService->getAzureConfigForCompany($company);

        if (!$azureConfig) {
            Log::error('Azure SSO: Aucune config Azure pour la company', ['company_id' => $company->id]);
            return redirect('/en/login')->withErrors('Azure SSO n\'est pas configuré pour votre organisation.');
        }

        // 5. Reconfigurer Socialite avec les credentials de cette company
        $azureSSOService->configureSocialiteForCompany($azureConfig);

        Log::info('Azure SSO: Redirect vers Azure', [
            'company_id'   => $company->id,
            'company_name' => $company->name,
            'tenant_id'    => $azureConfig->tenant_id,
        ]);

        return Socialite::driver('azure')->redirect();

    } catch (\Exception $e) {
        Log::error('Azure SSO: Erreur dans le redirect', [
            'message' => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ]);
        return redirect('/en/login')->withErrors('Une erreur est survenue lors de la connexion Azure.');
    }
})->name('sso.redirect');


/**
 * Azure SSO Callback Route
 *
 * Flow:
 *  1. Récupère la company depuis la session (azure_sso_company_id)
 *  2. Charge la config Azure depuis azure_connections
 *  3. Reconfigure Socialite avec les credentials de cette company
 *  4. Récupère l'utilisateur Azure
 *  5. Authentifie l'utilisateur local
 */
Route::get('/en/microsoft/callback', function (Illuminate\Http\Request $request) use ($azureSSOService) {
    try {
        Log::info('Azure SSO: Callback initié');

        // 1. Vérifier le code d'autorisation
        $code = $request->input('code');
        if (!$code) {
            $error = $request->input('error_description', $request->input('error', 'Erreur inconnue'));
            Log::error('Azure SSO: Aucun code d\'autorisation reçu', ['error' => $error]);
            return redirect('/en/login')->withErrors('Autorisation refusée : ' . $error);
        }

        // 2. Récupérer la company depuis la session
        $company = null;
        if (session()->has('azure_sso_company_id')) {
            $company = Company::find(session('azure_sso_company_id'));
        }

        if (!$company) {
            Log::error('Azure SSO: Aucune company en session lors du callback');
            return redirect('/en/login')->withErrors('Session expirée. Veuillez réessayer depuis votre lien de connexion.');
        }

        // 3. Charger la config Azure depuis azure_connections
        $azureConfig = $azureSSOService->getAzureConfigForCompany($company);

        if (!$azureConfig) {
            Log::error('Azure SSO: Config Azure introuvable pour la company', ['company_id' => $company->id]);
            return redirect('/en/login')->withErrors('Azure SSO n\'est pas configuré pour votre organisation.');
        }

        // 4. Reconfigurer Socialite avec les credentials de cette company
        $azureSSOService->configureSocialiteForCompany($azureConfig);

        // 5. Récupérer les données utilisateur depuis Azure
        $azureUser = Socialite::driver('azure')->user();
        $email     = $azureUser->getEmail();

        Log::info('Azure SSO: Données utilisateur récupérées', [
            'email'    => $email,
            'azure_id' => $azureUser->getId(),
            'company_id' => $company->id,
        ]);

        // 6. Authentifier l'utilisateur local
        try {
            $user = $azureSSOService->authenticateUser($azureUser, $company);
        } catch (\Exception $e) {
            Log::warning('Azure SSO: Échec authentification utilisateur', [
                'email'      => $email,
                'company_id' => $company->id,
                'message'    => $e->getMessage(),
            ]);
            return redirect('/en/login')->withErrors($e->getMessage());
        }

        // 7. Valider que l'utilisateur peut se connecter
        if (!$azureSSOService->validateUserCanLogin($user)) {
            Log::warning('Azure SSO: Utilisateur bloqué ou inactif', [
                'user_id' => $user->id,
                'email'   => $email,
            ]);
            return redirect('/en/login')->withErrors('Votre compte est inactif ou bloqué. Contactez votre administrateur.');
        }

        // 8. Connexion réussie
        Auth::login($user, true);

        Log::info('Azure SSO: Connexion réussie', [
            'user_id'    => $user->id,
            'email'      => $email,
            'company_id' => $company->id,
        ]);

        session()->forget('azure_sso_company_id');

        return redirect('/en/admin/home');

    } catch (\Exception $e) {
        Log::error('Azure SSO: Erreur critique dans le callback', [
            'message' => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ]);
        return redirect('/en/login')->withErrors('Une erreur est survenue lors de l\'authentification. Veuillez réessayer.');
    }
})->name('microsoft.callback');
