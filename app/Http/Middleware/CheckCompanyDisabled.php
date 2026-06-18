<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware qui vérifie si la compagnie de l'utilisateur connecté est désactivée.
 * Si oui, déconnecte automatiquement l'utilisateur (sauf strainer1).
 */
class CheckCompanyDisabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $company = $user->company;

            // Vérifier si la compagnie est désactivée
            if ($company && $company->disabled && $company->disabled != 0) {
                // strainer1 et administrator peuvent rester connectés
                $protectedUsernames = ['strainer1', 'administrator'];
                if (!in_array(strtolower(trim($user->username)), $protectedUsernames)) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login', ['locale' => app()->getLocale()])
                        ->withErrors(['company_disabled' => $this->getDisabledType($company->disabled)]);
                }
            }
        }

        return $next($request);
    }

    /**
     * Retourner le type de désactivation pour afficher le bon message
     */
    protected function getDisabledType(int $disabled): string
    {
        return match ($disabled) {
            1 => 'licence_expired',
            2 => 'technical_problem',
            3 => 'temporary_shutdown',
            default => 'technical_problem',
        };
    }
}
