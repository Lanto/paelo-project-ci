<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ces routes sont chargées par bootstrap/app.php avec le préfixe 'api'
| (apiPrefix). Elles sont donc exposées sous /api/... .
|
| Les endpoints v1/v2 sont définis dans routes/api_v2_definitions.php et
| réutilisés sans préfixe (/v2, /v1) via le callback 'then' de withRouting,
| afin de ne pas casser les liens déjà communiqués aux clients.
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/stripe/webhook', [APIController::class, 'stripe_webhook']);

// Endpoints v1/v2 exposés sous /api/v2/... et /api/v1/...
$registerApiVersions = require __DIR__ . '/api_v2_definitions.php';
$registerApiVersions('');
