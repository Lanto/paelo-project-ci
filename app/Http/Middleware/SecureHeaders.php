<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // --- 1. EN-TÊTES DE SÉCURITÉ GLOBAUX ---
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), browsing-topics=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Embedder-Policy', 'unsafe-none');

        // --- 2. CONTENT SECURITY POLICY (CSP) ---
        $cspDirectives = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.datatables.net https://www.googletagmanager.com https://js.stripe.com https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net https://code.jquery.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://cdn.datatables.net",
            "img-src 'self' data: https://www.google-analytics.com https://*.stripe.com https://www.googletagmanager.com",
            "font-src 'self' data: https://fonts.gstatic.com https://fonts.bunny.net https://cdnjs.cloudflare.com",
            "frame-src 'self' https://view.officeapps.live.com https://js.stripe.com https://my.matterport.com",
            "frame-ancestors 'self'",
            "form-action 'self'",
        ];

        // Connect-src : indispensables pour Iconify, Stripe, GA, Signature Pad, etc.
        $connectSrc = [
            "'self'",
            'https://www.google-analytics.com',
            'https://stats.g.doubleclick.net',
            'https://api.stripe.com',
            'https://api.iconify.design',
            'https://api.simplesvg.com',
            'https://api.unisvg.com',
            'https://cdn.jsdelivr.net',
            'https://unpkg.com',
            'https://cdnjs.cloudflare.com',
        ];

        // En local : autorise Vite (HMR) et localhost
        if (app()->isLocal()) {
            $cspDirectives[1] .= ' http://localhost:* ws://localhost:*'; // script-src
            $connectSrc[] = 'http://localhost:*';
            $connectSrc[] = 'ws://localhost:*';
        }

        $cspDirectives[] = 'connect-src ' . implode(' ', $connectSrc);

        // Assemblage final de la CSP
        $response->headers->set('Content-Security-Policy', implode('; ', $cspDirectives));

        return $response;
    }
}
