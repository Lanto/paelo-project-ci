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

        // --- En-têtes de sécurité ---
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), browsing-topics=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Cross-Origin-Resource-Policy', 'cross-origin'); // Permet à Microsoft de lire les fichiers pptx
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        // Cross-Origin-Embedder-Policy retiré : bloque le chargement des ressources Microsoft Office Online

        // --- CSP ---
        $cspDirectives = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.datatables.net https://www.googletagmanager.com https://js.stripe.com https://unpkg.com https://consentcdn.cookiebot.com https://cloud.scorm.com https://*.officeapps.live.com https://*.office.net https://*.microsoft.com",
            
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net https://code.jquery.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://cdn.datatables.net https://*.officeapps.live.com https://*.office.net",
            
            "img-src 'self' data: https://www.google-analytics.com https://*.stripe.com https://www.googletagmanager.com https://consentcdn.cookiebot.com https://*.officeapps.live.com https://*.office.net https://*.microsoft.com",
            
            "font-src 'self' data: https://fonts.gstatic.com https://fonts.bunny.net https://cdnjs.cloudflare.com https://*.officeapps.live.com https://*.office.net",
            
            "frame-src 'self' https://view.officeapps.live.com https://*.officeapps.live.com https://*.office.net https://*.microsoft.com https://js.stripe.com https://my.matterport.com https://www.youtube.com https://youtube.com https://youtu.be https://consent.cookiebot.com https://*.run.app",
            
            "frame-ancestors 'self'",
            "form-action 'self'",
        ];

        $connectSrc = [
            "'self'",
            'https://www.google-analytics.com',
            'https://stats.g.doubleclick.net',
            'https://api.stripe.com',
            'https://api.iconify.design',
            'https://api.simplesvg.com',
            'https://api.unisvg.com',
            // Easygenerator xAPI endpoint (SCORM packages may POST statements here)
            'https://reports.easygenerator.com',
            'https://reports.easygenerator.com/xApi/statements',
            'https://reports.easygenerator.com/xApi/',
            'https://cloud.scorm.com',
            'https://cdn.jsdelivr.net',
            'https://unpkg.com',
            'https://cdnjs.cloudflare.com',
            'https://consentcdn.cookiebot.com',
            'https://consent.cookiebot.com',
            // Microsoft Office Online (WOPI viewer)
            'https://*.officeapps.live.com',
            'https://*.office.net',
            'https://*.microsoft.com',
            'https://apps.paelo.ca',
        ];

        if (app()->isLocal()) {
        
            $cspDirectives[1] .= ' http://localhost:* ws://localhost:*';
            $connectSrc[] = 'http://localhost:*';
            $connectSrc[] = 'ws://localhost:*';
        }

        $cspDirectives[] = 'connect-src ' . implode(' ', $connectSrc);
        
        $response->headers->set('Content-Security-Policy', implode('; ', $cspDirectives));

        return $response;
    }
}
