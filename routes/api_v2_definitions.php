<?php

use App\Http\Controllers\Api\AuthClientController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Définitions partagées des routes API v1 / v2
|--------------------------------------------------------------------------
|
| Ce fichier retourne une closure qui enregistre les routes v1/v2.
| Elle est utilisée à DEUX endroits pour exposer les mêmes endpoints
| sous deux préfixes, tous les deux dans le pipeline API :
|
|   - via routes/api.php (apiPrefix = 'api')  ->  /api/v2/... et /api/v1/...
|   - via bootstrap/app.php (callback 'then') ->  /v2/...     et /v1/...
|
| Le second préfixe (/v2 sans /api) est conservé car il a déjà été
| communiqué aux clients : il ne doit PAS être cassé.
|
| Un suffixe de nom ($nameSuffix) évite les collisions de noms de routes
| entre les deux enregistrements (les noms Laravel doivent être uniques).
|
| @param  string  $nameSuffix  Suffixe ajouté aux noms de routes ('' ou '.noprefix')
*/

return function (string $nameSuffix = '') {
    // ----------------------------- API v2 -----------------------------
    Route::prefix('v2')->group(function () use ($nameSuffix) {
        Route::post('/users/get-token', [AuthClientController::class, 'token'])
            ->name('api.users.token' . $nameSuffix);

        Route::middleware(['auth:sanctum', 'abilities:api_access'])->group(function () use ($nameSuffix) {
            Route::post('/users/create', [AuthClientController::class, 'user_create'])
                ->name('api.users.create' . $nameSuffix);
            Route::post('/users/updateuser', [AuthClientController::class, 'user_update'])
                ->name('api.users.update' . $nameSuffix);
            Route::get('/users/info', [AuthClientController::class, 'user_info'])
                ->name('api.users.info' . $nameSuffix);
            Route::get('/users/all-users-info', [AuthClientController::class, 'user_info'])
                ->name('api.users.all.info' . $nameSuffix);

            Route::post('/training/procedure-create', [AuthClientController::class, 'procedure_create'])
                ->name('api.training.procedure.create' . $nameSuffix);
            Route::post('/training/procedure-update', [AuthClientController::class, 'procedure_update'])
                ->name('api.training.procedure.update' . $nameSuffix);
            Route::get('/training/index', [AuthClientController::class, 'training_index'])
                ->name('api.training.index' . $nameSuffix);

            Route::get('/usertraining/summary', [AuthClientController::class, 'usertraining_summary'])
                ->name('api.usertraining.summary' . $nameSuffix);
            Route::get('/usertraining/itinerary-board', [AuthClientController::class, 'itinerary_board'])
                ->name('api.usertraining.itinerary_board' . $nameSuffix);
            Route::get('/usertraining/info', [AuthClientController::class, 'user_training_info'])
                ->name('api.usertraining.info' . $nameSuffix);

            Route::get('/competency/index', [AuthClientController::class, 'competency_index'])
                ->name('api.competency.index' . $nameSuffix);
            Route::post('/competency/create', [AuthClientController::class, 'competency_create'])
                ->name('api.competency.create' . $nameSuffix);
            Route::post('/competency/update', [AuthClientController::class, 'competency_update'])
                ->name('api.competency.update' . $nameSuffix);
        });
    });

    // ----------------------------- API v1 -----------------------------
    Route::prefix('v1')->group(function () use ($nameSuffix) {
        Route::post('/users/create', [AuthClientController::class, 'user_create'])
            ->name('api.v1.users.create' . $nameSuffix);
        Route::post('/users/updateuser', [AuthClientController::class, 'user_update'])
            ->name('api.v1.users.update' . $nameSuffix);
        Route::get('/users/info', [AuthClientController::class, 'user_info'])
            ->name('api.v1.users.info' . $nameSuffix);
        Route::get('/users/all-users-info', [AuthClientController::class, 'user_info'])
            ->name('api.v1.users.all.info' . $nameSuffix);

        Route::post('/training/procedure-create', [AuthClientController::class, 'procedure_create'])
            ->name('api.v1.training.procedure.create' . $nameSuffix);
        Route::post('/training/procedure-update', [AuthClientController::class, 'procedure_update'])
            ->name('api.v1.training.procedure.update' . $nameSuffix);
        Route::get('/training/index', [AuthClientController::class, 'training_index'])
            ->name('api.v1.training.index' . $nameSuffix);

        Route::get('/usertraining/summary', [AuthClientController::class, 'usertraining_summary'])
            ->name('api.v1.usertraining.summary' . $nameSuffix);
        Route::get('/usertraining/itinerary-board', [AuthClientController::class, 'itinerary_board'])
            ->name('api.v1.usertraining.itinerary_board' . $nameSuffix);
        Route::get('/usertraining/info', [AuthClientController::class, 'user_training_info'])
            ->name('api.v1.usertraining.info' . $nameSuffix);

        Route::get('/competency/index', [AuthClientController::class, 'competency_index'])
            ->name('api.v1.competency.index' . $nameSuffix);
        Route::post('/competency/create', [AuthClientController::class, 'competency_create'])
            ->name('api.v1.competency.create' . $nameSuffix);
        Route::post('/competency/update', [AuthClientController::class, 'competency_update'])
            ->name('api.v1.competency.update' . $nameSuffix);
    });
};
