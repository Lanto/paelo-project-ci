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

        // --- EN-TÊTES DE SÉCURITÉ STANDARD ---
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);
        $response->headers->set('X-Content-Type-Options', 'nosniff', false);
        $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade', false);
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains', false);

        // --- GESTION DE CONTENT-SECURITY-POLICY (CSP) ---
        
        $csp = [
            "default-src 'self'",
            
            // Correction 1 & 3: Scripts
            "script-src 'self' 'unsafe-inline' https://cdn.datatables.net https://cdn.jsdelivr.net https://code.jquery.com https://cdnjs.cloudflare.com", 
            
            // Correction 2: Iframes (Aperçu Office)
            "frame-src 'self' https://view.officeapps.live.com", 
            
            // Correction 3: Images (Images encodées)
            "img-src 'self' data:",
            
            // Correction 4: Polices (Fonts encodées)
            "font-src 'self' data:", 

            // Styles (Déjà présent)
            "style-src 'self' 'unsafe-inline'", 
            
            // Connect (Déjà présent)
            "connect-src 'self'",
        ];

        // Combine toutes les directives dans une seule chaîne
        $csp_string = implode('; ', $csp);

        // Définition UNIQUE de l'en-tête Content-Security-Policy
        $response->headers->set('Content-Security-Policy', $csp_string, false);

        return $response;
    }
}