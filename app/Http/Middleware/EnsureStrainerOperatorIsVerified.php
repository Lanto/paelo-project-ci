<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de traçabilité nominative du compte partagé "strainer1".
 *
 * Comportement :
 *  - utilisateur non connecté            -> laisser passer ;
 *  - utilisateur connecté != strainer1   -> laisser passer ;
 *  - utilisateur connecté == strainer1   :
 *        - session opérateur présente    -> laisser passer ;
 *        - sinon                         -> rediriger vers l'écran d'identification.
 *
 * IMPORTANT :
 *  - ne modifie PAS le test existant sur username === 'strainer1' ;
 *  - ne casse PAS les droits actuels de strainer1 ;
 *  - exclut les routes de login/logout, de vérification et de changement de code.
 */
class EnsureStrainerOperatorIsVerified
{
    /**
     * Noms de routes toujours autorisés (pour éviter les boucles de redirection).
     *
     * @var array<int, string>
     */
    protected array $exceptRouteNames = [
        'login',
        'login.store',
        'logout',
        'logout.send',
        'strainer.verify',
        'strainer.verify.check-email',
        'strainer.verify.store',
        'strainer.change-code',
        'strainer.change-code.store',
        'strainer.logout-session',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // 1. Non connecté : laisser passer.
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // 2. Utilisateur qui n'est pas le compte technique partagé : laisser passer.
        if (strtolower(trim((string) $user->username)) !== 'strainer1') {
            return $next($request);
        }

        // 3. Routes exclues (login/logout/vérification/changement de code) : laisser passer.
        $routeName = $request->route()?->getName();
        if ($routeName !== null && in_array($routeName, $this->exceptRouteNames, true)) {
            return $next($request);
        }

        // 4. Ne pas intercéder sur les assets / requêtes non-HTML éventuelles.
        if ($request->ajax() && $request->expectsJson()) {
            // Les appels JSON destinés à l'écran de vérification passent déjà par les routes exclues.
            // Pour les autres appels JSON, on renvoie une redirection interprétable côté client.
        }

        // 5. strainer1 avec une session opérateur valide : laisser passer.
        if ($this->hasOperatorSession($request)) {
            return $next($request);
        }

        // 6. strainer1 sans identification nominative : rediriger vers l'écran de vérification,
        //    en conservant la langue de l'URL courante (ex. /fr/... -> /fr/strainer/verify).
        return redirect()->route('strainer.verify', ['locale' => $this->resolveLocale($request)]);
    }

    /**
     * Détermine la locale à utiliser pour la redirection.
     *
     * Priorité au premier segment de l'URL courante (la langue de la page login,
     * ex. /fr/login -> 'fr'), avec repli sur la locale applicative.
     */
    protected function resolveLocale(Request $request): string
    {
        $supported = ['fr', 'en', 'es', 'pt'];
        $segment = $request->segment(1);

        if (in_array($segment, $supported, true)) {
            return $segment;
        }

        $appLocale = app()->getLocale();

        return in_array($appLocale, $supported, true) ? $appLocale : 'fr';
    }

    /**
     * La session contient-elle une identification opérateur complète ?
     */
    protected function hasOperatorSession(Request $request): bool
    {
        $session = $request->session();

        return $session->has('strainer_operator_id')
            && $session->has('strainer_operator_name')
            && $session->has('strainer_operator_email');
    }
}
