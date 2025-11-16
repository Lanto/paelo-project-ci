<?php

use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;

require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';

require __DIR__ . '/management.php';

require __DIR__ . '/other.php';

require __DIR__ . '/profile.php';

require __DIR__ . '/permission.php';

require __DIR__ . '/training.php';

require __DIR__ . '/train.php';

require __DIR__ . '/lockouts.php';

require __DIR__ . '/users_groups.php';

require __DIR__ . '/general-documents.php';

require __DIR__ . '/etablissements.php';

require __DIR__ . '/employer_documents.php';

require __DIR__ . '/content.php';

require __DIR__ . '/unblock-account.php';

// Route publique pour accéder aux fichiers de contenu via QR code (avec token de sécurité)
Route::get('{locale}/content/{content}/file', [App\Http\Controllers\ContentController::class, 'publicFileAccess'])->name('content.public.file');

Route::get('mail/preview', function(){
    $user = User::find(1);
    $trainings = Training::find(1);

    return new AssignTrainingEmail($user, $trainings);
});
// Route de redirection vers AZURE (Celle-ci lance la requête)
Route::get('/auth/redirect', function () {
    return Socialite::driver('azure')->redirect();
})->name('sso.redirect');


// ⬇️ CORRECTION POUR LE CHEMIN DE RAPPEL ⬇️

// Route de rappel (Callback) pour AZURE - Correspondance avec l'URL Azure Portal
// L'URL dans votre .env était: https://tmdb.nsc-fd.com/en/microsoft/callback
Route::get('/en/microsoft/callback', function () { // 👈 Ajoutez le préfixe /en/
    
    // 1. Récupérer les informations de l'utilisateur d'AZURE
    $azureUser = Socialite::driver('azure')->user();

    // 2. Trouver ou créer l'utilisateur dans votre base de données Laravel
    $user = User::updateOrCreate(
        ['email' => $azureUser->getEmail()],
        [
            'name' => $azureUser->getName(),
            'azure_id' => $azureUser->getId(),
            'email_verified_at' => now(),
        ]
    );

    // 3. Connexion et redirection
    Auth::login($user);

    return redirect('/en/admin/home'); 
});

