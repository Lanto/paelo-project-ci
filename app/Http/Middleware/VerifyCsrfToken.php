<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        '/stripe/webhook',
        '/track-record/xapi/*',
        'track-record/xapi/*',  // Sans slash au début
        '/xApi/*',              // EasyGenerator envoie à /xApi/statements
        '/xapi/*',              // Version minuscule
        'xApi/*',
        'xapi/*',
    ];
}