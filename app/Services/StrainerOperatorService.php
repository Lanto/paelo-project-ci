<?php

namespace App\Services;

use App\Helper\MailHelper;
use App\Mail\StrainerOperatorCodeMail;
use App\Models\StrainerOperator;
use Illuminate\Support\Facades\Hash;

/**
 * Service métier pour la gestion des opérateurs Strainer (traçabilité nominative
 * du compte technique partagé "strainer1").
 *
 * Règles de sécurité respectées :
 *  - le code temporaire n'est jamais stocké en clair (Hash::make) ;
 *  - le code n'est jamais retourné dans une réponse JSON ou une vue admin ;
 *  - le code est transmis uniquement par email au destinataire ;
 *  - aucun code n'est écrit dans les logs.
 */
class StrainerOperatorService
{
    /**
     * Longueur du code temporaire.
     */
    public const CODE_LENGTH = 8;

    /**
     * Durée de validité par défaut du code temporaire (en heures).
     */
    public const CODE_VALIDITY_HOURS = 24;

    /**
     * Alphabet sans caractères ambigus (pas de 0/O, 1/I/L, etc.).
     */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    /**
     * Générer un code temporaire aléatoire de CODE_LENGTH caractères,
     * sans caractères ambigus.
     */
    public function generateTemporaryCode(int $length = self::CODE_LENGTH): string
    {
        $alphabet = self::CODE_ALPHABET;
        $max = strlen($alphabet) - 1;
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            // random_int : générateur cryptographiquement sûr
            $code .= $alphabet[random_int(0, $max)];
        }

        return $code;
    }

    /**
     * Créer un opérateur, générer un code temporaire, le hacher et l'envoyer par email.
     *
     * Retourne l'opérateur créé et le résultat d'envoi du mail.
     * Le code en clair N'EST JAMAIS retourné.
     *
     * @param  array{name:string,email:string,is_admin?:bool,is_active?:bool,code_expires_at?:string|\DateTimeInterface|null}  $data
     * @return array{operator: StrainerOperator, mail: array{success:bool,message:string}}
     */
    public function createOperator(array $data): array
    {
        $code = $this->generateTemporaryCode();

        $operator = new StrainerOperator();
        $operator->name = $data['name'];
        $operator->email = $data['email'];
        $operator->is_admin = (bool) ($data['is_admin'] ?? false);
        $operator->is_active = (bool) ($data['is_active'] ?? true);
        $operator->code_hash = Hash::make($code);
        // Date d'expiration : celle fournie par l'admin, sinon +24h par défaut.
        $operator->code_expires_at = !empty($data['code_expires_at'])
            ? $data['code_expires_at']
            : now()->addHours(self::CODE_VALIDITY_HOURS);
        $operator->must_change_code = true;
        $operator->failed_attempts = 0;
        $operator->save();

        $mail = $this->dispatchCodeEmail($operator, $code, false);

        return ['operator' => $operator, 'mail' => $mail];
    }

    /**
     * Mettre à jour les informations d'un opérateur (hors code).
     *
     * @param  array{name?:string,email?:string,is_admin?:bool,is_active?:bool,code_expires_at?:string|\DateTimeInterface|null}  $data
     */
    public function updateOperator(StrainerOperator $operator, array $data): StrainerOperator
    {
        if (array_key_exists('name', $data)) {
            $operator->name = $data['name'];
        }
        if (array_key_exists('email', $data)) {
            $operator->email = $data['email'];
        }
        if (array_key_exists('is_admin', $data)) {
            $operator->is_admin = (bool) $data['is_admin'];
        }
        if (array_key_exists('is_active', $data)) {
            $operator->is_active = (bool) $data['is_active'];
        }
        // Mise à jour de la date d'expiration du code si fournie (peut être vidée).
        if (array_key_exists('code_expires_at', $data)) {
            $operator->code_expires_at = !empty($data['code_expires_at'])
                ? $data['code_expires_at']
                : null;
        }

        $operator->save();

        return $operator;
    }

    /**
     * Générer un nouveau code temporaire pour un opérateur et l'envoyer par email
     * (réinitialisation). Force le changement de code à la prochaine identification.
     *
     * @return array{success:bool,message:string} Résultat de l'envoi du mail
     */
    public function sendResetCode(StrainerOperator $operator): array
    {
        $code = $this->generateTemporaryCode();

        $operator->code_hash = Hash::make($code);
        $operator->code_expires_at = now()->addHours(self::CODE_VALIDITY_HOURS);
        $operator->must_change_code = true;
        // Réinitialiser le verrou et les tentatives lors d'un renvoi de code
        $operator->failed_attempts = 0;
        $operator->locked_until = null;
        $operator->save();

        return $this->dispatchCodeEmail($operator, $code, true);
    }

    /**
     * Vérifier le code fourni par un opérateur.
     *
     * Gère le verrouillage, l'expiration et le compteur de tentatives.
     * Ne loggue jamais le code.
     *
     * @return array{status: string, operator?: StrainerOperator}
     *         status ∈ locked | inactive | expired | invalid | must_change | ok
     */
    public function verifyOperatorCode(StrainerOperator $operator, string $code): array
    {
        if (!$operator->is_active) {
            return ['status' => 'inactive'];
        }

        if ($operator->isLocked()) {
            return ['status' => 'locked'];
        }

        if ($operator->codeIsExpired()) {
            return ['status' => 'expired'];
        }

        if (!$operator->verifyCode($code)) {
            $operator->incrementFailedAttempts();

            return ['status' => $operator->isLocked() ? 'locked' : 'invalid'];
        }

        // Code valide : réinitialiser les tentatives
        $operator->resetFailedAttempts();

        if ($operator->must_change_code) {
            return ['status' => 'must_change', 'operator' => $operator];
        }

        return ['status' => 'ok', 'operator' => $operator];
    }

    /**
     * Changer le code d'un opérateur (après vérification d'un code temporaire valide).
     *
     * Le nouveau code est haché ; must_change_code repasse à false et
     * une nouvelle expiration est fixée. Ne loggue jamais le code.
     */
    public function changeOperatorCode(StrainerOperator $operator, string $newCode): StrainerOperator
    {
        $operator->code_hash = Hash::make($newCode);
        $operator->code_expires_at = now()->addHours(self::CODE_VALIDITY_HOURS);
        $operator->must_change_code = false;
        $operator->failed_attempts = 0;
        $operator->locked_until = null;
        $operator->save();

        return $operator;
    }

    /**
     * Envoyer l'email contenant le code temporaire via MailHelper (jamais Mail::to directement).
     *
     * @return array{success:bool,message:string}
     */
    private function dispatchCodeEmail(StrainerOperator $operator, string $code, bool $isReset): array
    {
        return MailHelper::send(
            $operator->email,
            new StrainerOperatorCodeMail($operator, $code, self::CODE_VALIDITY_HOURS, $isReset),
            null,
            'Code opérateur Strainer pour ' . $operator->email
        );
    }
}
