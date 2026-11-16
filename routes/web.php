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

require __DIR__ . '/work-card.php';

require __DIR__ . '/content.php';

require __DIR__ . '/inspection.php';

require __DIR__ . '/unblock-account.php';

require __DIR__ . '/microsoft.php';

// Webhook Stripe accessible sans le préfixe 'api' (/stripe/webhook), en plus de
// la route /api/stripe/webhook. Conserve les liens déjà configurés côté Stripe.
// CSRF déjà exclu pour 'stripe/*' dans bootstrap/app.php. Même contrôleur que la route API.
Route::post('/stripe/webhook', [App\Http\Controllers\APIController::class, 'stripe_webhook'])
    ->name('stripe.webhook');

// NOTE : routes/api.php est déjà chargé par bootstrap/app.php (withRouting api:).
// Ne pas le re-require ici : cela créait des doublons /v2 dans le groupe web.
// Le miroir sans préfixe (/v2, /v1) est enregistré dans le pipeline API via 'then'.

// Protection vidéo : intercepter les requêtes vers /storage/*.mp4 (redirigées par .htaccess)
// Vérifie que la requête vient du site, sinon bloque l'accès
Route::get('/storage/{path}', [App\Http\Controllers\VideoStreamController::class, 'serve'])
    ->where('path', '.*\.(mp4|webm|ogg|avi|mov|mkv|flv|wmv)$')
    ->name('storage.video.protected');

// Route publique pour accéder aux fichiers de contenu via QR code (avec token de sécurité)
Route::get('{locale}/content/{content}/file', [App\Http\Controllers\ContentController::class, 'publicFileAccess'])->name('content.public.file');

Route::get('mail/preview', function(){
    $user = User::find(1);
    $trainings = Training::find(1);

    return new AssignTrainingEmail($user, $trainings);
});

