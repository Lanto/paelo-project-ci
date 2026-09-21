<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

/**
 * Opérateur IT rattaché au compte technique partagé "strainer1".
 *
 * Cette table est GLOBALE (aucun company_id) : elle sert à identifier
 * nominativement la personne physique derrière chaque utilisation du compte.
 *
 * Aucun code n'est jamais stocké en clair : seul le hash est conservé.
 */
class StrainerOperator extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'strainer_operators';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'code_hash',
        'code_expires_at',
        'must_change_code',
        'is_active',
        'is_admin',
        'failed_attempts',
        'locked_until',
        'last_authenticated_at',
    ];

    /**
     * Ne jamais exposer le hash du code lors des sérialisations.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'code_hash',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
            'must_change_code' => 'boolean',
            'code_expires_at' => 'datetime',
            'locked_until' => 'datetime',
            'last_authenticated_at' => 'datetime',
        ];
    }

    /**
     * Nombre maximal de tentatives échouées avant verrouillage.
     */
    public const MAX_FAILED_ATTEMPTS = 5;

    /**
     * Durée de verrouillage par défaut (en minutes).
     */
    public const LOCK_MINUTES = 15;

    /**
     * L'opérateur est-il actuellement verrouillé ?
     */
    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    /**
     * Le code temporaire est-il expiré ?
     */
    public function codeIsExpired(): bool
    {
        // Pas de code défini => considéré comme non utilisable (donc "expiré")
        if (empty($this->code_hash)) {
            return true;
        }

        return $this->code_expires_at !== null && $this->code_expires_at->isPast();
    }

    /**
     * Vérifier un code fourni contre le hash stocké.
     * Ne loggue jamais le code.
     */
    public function verifyCode(string $code): bool
    {
        if (empty($this->code_hash)) {
            return false;
        }

        return Hash::check($code, $this->code_hash);
    }

    /**
     * Incrémenter le compteur de tentatives échouées et verrouiller si nécessaire.
     */
    public function incrementFailedAttempts(): void
    {
        $this->failed_attempts = (int) $this->failed_attempts + 1;

        if ($this->failed_attempts >= self::MAX_FAILED_ATTEMPTS) {
            $this->lockForMinutes(self::LOCK_MINUTES);
            $this->failed_attempts = 0;
        }

        $this->save();
    }

    /**
     * Réinitialiser le compteur de tentatives échouées et lever le verrou.
     */
    public function resetFailedAttempts(): void
    {
        $this->failed_attempts = 0;
        $this->locked_until = null;
        $this->save();
    }

    /**
     * Verrouiller l'opérateur pour un nombre de minutes donné.
     */
    public function lockForMinutes(int $minutes = self::LOCK_MINUTES): void
    {
        $this->locked_until = now()->addMinutes($minutes);
        $this->save();
    }
}
