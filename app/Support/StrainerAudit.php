<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;

/**
 * Utilitaire partagé de traçabilité nominative du compte technique "strainer1".
 *
 * Centralise la logique permettant d'ajouter, dans les commentaires des
 * différents systèmes de journalisation du projet (LogService, LockoutHistory,
 * etc.), l'identité réelle de l'opérateur Strainer identifié en session.
 *
 * Aucune donnée sensible (code, mot de passe, PIN) n'est jamais exposée.
 */
class StrainerAudit
{
    /**
     * L'utilisateur courant est-il le compte partagé "strainer1"
     * avec un opérateur nominatif identifié en session ?
     */
    public static function hasIdentifiedOperator(): bool
    {
        $user = Auth::user();

        if (!$user || strtolower(trim((string) $user->username)) !== 'strainer1') {
            return false;
        }

        return session()->isStarted() && session()->has('strainer_operator_name');
    }

    /**
     * Retourne le suffixe à ajouter à un commentaire pour identifier l'opérateur
     * Strainer réel, ou une chaîne vide si non applicable.
     */
    public static function operatorSuffix(): string
    {
        if (!self::hasIdentifiedOperator()) {
            return '';
        }

        return ' — ' . __('strainer.log_action_by_operator', [
            'name' => session('strainer_operator_name'),
            'email' => session('strainer_operator_email'),
        ]);
    }

    /**
     * Ajoute le suffixe opérateur Strainer à un commentaire existant.
     */
    public static function appendOperator(?string $comment): ?string
    {
        $suffix = self::operatorSuffix();

        if ($suffix === '') {
            return $comment;
        }

        return trim((string) $comment) . $suffix;
    }
}
