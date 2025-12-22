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
        
        // Nouveaux en-têtes demandés
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), browsing-topics=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Embedder-Policy', 'unsafe-none');

        // --- 2. CONFIGURATION CSP EXHAUSTIVE ---
        $csp = [
            "default-src 'self'",
            
            // SCRIPTS : Inclus tous vos CDNs + Google + Stripe + Support Vite (HMR)
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' " .
                "https://code.jquery.com " .
                "https://cdn.jsdelivr.net " .
                "https://cdnjs.cloudflare.com " .
                "https://cdn.datatables.net " .
                "https://www.googletagmanager.com " .
                "https://js.stripe.com " .
                (app()->isLocal() ? "http://localhost:* ws://localhost:*" : ""), // Autorise Vite en local

            // STYLES : Inclus Bunny Fonts, Google Fonts et vos CDNs
            "style-src 'self' 'unsafe-inline' " .
                "https://fonts.googleapis.com " .
                "https://fonts.bunny.net " .
                "https://code.jquery.com " .
                "https://cdnjs.cloudflare.com " .
                "https://cdn.jsdelivr.net " .
                "https://cdn.datatables.net",

            // IMAGES : Autorise les images en base64 (data:), Analytics et Stripe
            "img-src 'self' data: https://www.google-analytics.com https://*.stripe.com https://www.googletagmanager.com",

            // POLICES : Google Fonts, Bunny et CDNs (pour FontAwesome si utilisé)
            "font-src 'self' data: https://fonts.gstatic.com https://fonts.bunny.net https://cdnjs.cloudflare.com",

            // CONNEXIONS : Crucial pour AJAX (jQuery), Stripe, Analytics et Vite
            'script-src' => "'self' 'unsafe-inline' 'unsafe-eval' https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.datatables.net https://www.googletagmanager.com https://js.stripe.com",
            'connect-src' => "'self' https://www.google-analytics.com https://stats.g.doubleclick.net https://api.stripe.com",

            // IFRAMES : Votre aperçu Office + Stripe
            "frame-src 'self' https://view.officeapps.live.com https://js.stripe.com",
            
            // Protection contre le clickjacking au niveau CSP
            "frame-ancestors 'self'",
            
            // Empêche l'envoi de formulaires vers des domaines externes non autorisés
            "form-action 'self'",
        ];

        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        return $response;
    }
}