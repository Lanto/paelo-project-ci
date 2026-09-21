<?php

use App\Http\Middleware\AccessMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthenticateMiddleware;
use App\Http\Middleware\CheckCompanyDisabled;
use App\Http\Middleware\EnsureStrainerOperatorIsVerified;
use App\Http\Middleware\LockoutMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecureHeaders;
use App\Http\Middleware\UserMiddleware;
use App\Http\Middleware\VerifyCsrfToken;
use App\Http\Middleware\XAPIMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'api',
        then: function () {
            // Miroir des endpoints v1/v2 SANS le préfixe 'api' (/v2/..., /v1/...),
            // dans le pipeline API (groupe de middleware 'api'), pour ne pas casser
            // les liens déjà communiqués aux clients. Noms de routes suffixés
            // '.noprefix' afin d'éviter toute collision avec les routes /api/*.
            $registerApiVersions = require __DIR__ . '/../routes/api_v2_definitions.php';

            Illuminate\Support\Facades\Route::middleware('api')->group(function () use ($registerApiVersions) {
                $registerApiVersions('.noprefix');
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware) 
    {
        // 1. On place SecureHeaders au TOUT DÉBUT
        $middleware->prepend(SecureHeaders::class);

        // 2. FORCE LA SÉCURITÉ DES COOKIES (HttpOnly sur XSRF-TOKEN)
        // Cette méthode applique les réglages de config/session.php à tous les cookies
        $middleware->statefulApi();

        // 3. Exclure les routes xapi, webhooks et API v2 du middleware CSRF
        //    Le préfixe API réel est 'api' (voir apiPrefix), donc les routes v2
        //    sont exposées sous /api/v2/*.
        $middleware->validateCsrfTokens(except: [
            'track-record/xapi/*',
            'xApi/*',
            'xapi/*',
            'stripe/*',
            'stripe/webhook',
            // Endpoints API v1/v2, avec et sans le préfixe 'api'
            // (le second est conservé pour les clients existants).
            'api/v1/*',
            'api/v2/*',
            'v1/*',
            'v2/*',
        ]);

        // 4. Vos alias existants
        $middleware->alias([
            'user' => UserMiddleware::class,
            'admin' => AdminMiddleware::class,
            'access' => AccessMiddleware::class,
            'auth' => AuthenticateMiddleware::class,
            'xapi' => XAPIMiddleware::class,
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
            'role' => RoleMiddleware::class,
            'lockout' => LockoutMiddleware::class,
        ]);

        // 5. Middleware global web — déconnecter si compagnie désactivée
        //    puis imposer l'identification nominative des opérateurs strainer1.
        $middleware->web(append: [
            CheckCompanyDisabled::class,
            EnsureStrainerOperatorIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) 
    {
        //
    })->create();

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

return $app;