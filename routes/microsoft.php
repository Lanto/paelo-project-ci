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
        // 1. Récupérer les données depuis Azure
        $azureUser = Socialite::driver('azure')->user();
        $email = $azureUser->getEmail();
        $azureId = $azureUser->getId();
        $name = $azureUser->getName();

        // Vérification des données minimales
        if (empty($azureId) || empty($email)) {
            Log::error('Azure SSO: données manquantes', [
                'email' => $email,
                'azure_id' => $azureId
            ]);
            return redirect('/en/login')->withErrors('Données d’authentification invalides.');
        }

        // 2. Vérifier si un utilisateur est déjà lié à cet azure_id
        $user = User::where('azure_id', $azureId)
                    ->where('is_deleted', 0)
                    ->first();

        // 3. Si aucun utilisateur lié, chercher un compte éligible par email
        if (!$user) {
            $user = User::where('email', $email)
                        ->where('is_deleted', 0)
                        ->where('status', 1) // Seulement les comptes actifs
                        ->where(function ($query) {
                            $query->whereNull('azure_id')->orWhere('azure_id', '');
                        })
                        ->first();

            if ($user) {
                // 🔗 Déterminer la company_id automatiquement à partir du domaine
                $domain = strtolower(substr(strrchr($email, "@"), 1)); // ex: "paelo.ca"

                $companyIdMap = [
                    'paelo.ca' => 1,
                    'nsc-fd.com' => 15,
                    // Ajoute d'autres domaines si nécessaire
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
                    //'company_id' => $companyId,
                ]);

                Log::info('Azure: compte lié automatiquement', [
                    'user_id' => $user->id,
                    'email' => $email,
                    'azure_id' => $azureId,
                    'company_id' => $companyId,
                ]);
            } else {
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