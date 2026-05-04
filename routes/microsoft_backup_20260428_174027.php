<?php

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


// Route de redirection vers AZURE (Celle-ci lance la requête)
Route::get('/auth/redirect', function () {
    return Socialite::driver('azure')->redirect();
})->name('sso.redirect');


Route::get('/en/microsoft/callback', function () {
    try {
        Log::info('Azure SSO: Début du callback');

        // 1. Récupérer les données depuis Azure
        $azureUser = Socialite::driver('azure')->user();
        $email = $azureUser->getEmail();
        $azureId = $azureUser->getId();
        $name = $azureUser->getName();

        Log::info('Azure SSO: Données récupérées', [
            'email' => $email,
            'azure_id' => $azureId,
            'name' => $name
        ]);

        // Vérification des données minimales
        if (empty($azureId) || empty($email)) {
            Log::error('Azure SSO: données manquantes', [
                'email' => $email,
                'azure_id' => $azureId
            ]);
            return redirect('/en/login')->withErrors('Données d\'authentification invalides.');
        }

        // 2. Vérifier si un utilisateur est déjà lié à cet azure_id
        $user = User::where('azure_id', $azureId)
            ->where('is_deleted', 0)
            ->first();

        Log::info('Azure SSO: Vérification utilisateur existant', [
            'user_found' => $user ? true : false
        ]);

        // 3. Si aucun utilisateur lié, chercher un compte éligible par email (uniquement pour company_id 66 et 69)
        if (!$user) {
            $user = User::where('email', $email)
                ->where('is_deleted', 0)
                ->where('status', 1)
                ->whereIn('company_id', [66, 69])
                ->first();

            Log::info('Azure SSO: Recherche utilisateur par email', [
                'user_found_by_email' => $user ? true : false,
                'has_azure_id' => $user ? !empty($user->azure_id) : false,
                'company_id' => $user ? $user->company_id : null
            ]);

            if ($user) {
                // Si l'utilisateur existe mais a déjà un azure_id différent
                if (!empty($user->azure_id) && $user->azure_id !== $azureId) {
                    Log::warning('Azure: utilisateur existe mais avec azure_id différent', [
                        'email' => $email,
                        'stored_azure_id' => $user->azure_id,
                        'new_azure_id' => $azureId
                    ]);
                    return redirect('/en/login')->withErrors(
                        "Ce compte email est déjà associé à un autre compte Microsoft. Contactez l'administrateur."
                    );
                }

                // 🔗 Déterminer la company_id automatiquement à partir du domaine
                $domain = strtolower(substr(strrchr($email, "@"), 1));
                $companyIdMap = [
                    'paelo.ca' => 1,
                    'nsc-fd.com' => 15,
                ];

                $companyId = $companyIdMap[$domain] ?? null;

                if (!$companyId) {
                    Log::error('Azure: domaine email non autorisé', [
                        'domain' => $domain,
                        'email' => $email
                    ]);
                    return redirect('/en/login')->withErrors(
                        "Votre domaine email ({$domain}) n'est pas autorisé pour la connexion SSO."
                    );
                }

                // 🔧 Mettre à jour le compte avec azure_id, name et company_id
                $user->update([
                    'azure_id' => $azureId,
                    'name' => $name,
                ]);

                Log::info('Azure: compte lié automatiquement', [
                    'user_id' => $user->id,
                    'email' => $email,
                    'azure_id' => $azureId,
                    'company_id' => $companyId,
                ]);
            } else {
                // Vérifier si l'utilisateur existe dans d'autres company_id
                $existingUser = User::where('email', $email)
                    ->where('is_deleted', 0)
                    ->where('status', 1)
                    ->whereNotIn('company_id', [66, 69])
                    ->first();

                if ($existingUser) {
                    Log::warning('Azure: utilisateur existe mais dans une autre company_id', [
                        'email' => $email,
                        'company_id' => $existingUser->company_id,
                        'allowed_companies' => [66, 69]
                    ]);
                    return redirect('/en/login')->withErrors(
                        "Votre compte n'est pas éligible pour la connexion SSO. Contactez l'administrateur."
                    );
                }

                Log::warning('Azure: aucun utilisateur éligible trouvé', [
                    'email' => $email
                ]);
                return redirect('/en/login')->withErrors(
                    "Aucun compte actif non lié trouvé avec cet email, ou compte déjà associé à un autre compte Microsoft."
                );
            }
        }

        // 4. Vérifications finales (même pour les comptes déjà liés)
        if ($user->status <= 0) {
            Log::warning('Azure: compte inactif ou bloqué', [
                'user_id' => $user->id,
                'status' => $user->status
            ]);
            return redirect('/en/login')->withErrors('Votre compte est inactif ou bloqué.');
        }

        if (empty($user->company_id)) {
            Log::error('Azure: utilisateur sans company_id après lien', [
                'user_id' => $user->id,
                'email' => $email
            ]);
            return redirect('/en/login')->withErrors('Erreur interne : compte sans compagnie assignée.');
        }

        // 5. Connexion réussie
        Auth::login($user, true);
        Log::info('Azure: connexion réussie', [
            'user_id' => $user->id,
            'email' => $email
        ]);
        return redirect('/en/admin/home')
            ->with('success', 'Vous êtes connecté via Azure avec succès !');
    } catch (\Exception $e) {
        Log::error('❌ Erreur critique dans le callback Azure', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return redirect('/en/login')->withErrors('Une erreur est survenue lors de la connexion. Veuillez réessayer.');
    }
});