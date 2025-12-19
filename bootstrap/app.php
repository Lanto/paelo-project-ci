<?php

use App\Http\Middleware\AccessMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthenticateMiddleware;
use App\Http\Middleware\SecureHeaders;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) 
    {
        // 1. On place SecureHeaders au TOUT DÉBUT de l'application (Global)
        // Cela garantit que même si Laravel plante, les en-têtes sont là.
        $middleware->prepend(SecureHeaders::class);

        // 2. Vos alias existants
        $middleware->alias([
            'user' => UserMiddleware::class,
            'admin' => AdminMiddleware::class,
            'access' => AccessMiddleware::class,
            'auth' => AuthenticateMiddleware::class,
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