<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logs extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'logs';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'user_id',
        'activity_type',
        'time',
        'comment'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'time' => 'datetime',
        'activity_type' => 'integer',
        'company_id' => 'integer',
        'user_id' => 'integer'
    ];

    /**
     * Activity types constants
     */
    const ACTIVITY_TYPES = [
        1 => 'Activation d\'utilisateur',
        2 => 'Activation en masse',
        3 => 'Assignation de formation',
        4 => 'Assignation de groupe',
        5 => 'Création d\'utilisateur',
        6 => 'Création de formation',
        7 => 'Désactivation d\'utilisateur',
        8 => 'Désactivation en masse',
        9 => 'Attestation accordée',
        10 => 'Certification accordée',
        11 => 'Échec de connexion',
        12 => 'Modification d\'utilisateur',
        13 => 'Modification de formation',
        14 => 'Modification date assignation',
        15 => 'Modification date échéance',
        16 => 'Modification rôle utilisateur',
        17 => 'Modification groupe formation',
        18 => 'Réinitialisation mot de passe',
        19 => 'Connexion',
        20 => 'Suppression d\'utilisateur',
        21 => 'Suppression de formation',
        22 => 'Suppression attestation',
        23 => 'Suppression certification',
        24 => 'Suppression formation utilisateur',
        25 => 'Suppression vidéothèque',
        26 => 'Déconnexion',
        27 => 'Compte bloqué',
        28 => 'Compte débloqué'
    ];

    // Actions constants
    const ACTION_USER_ACTIVATION = 1;
    const ACTION_MASS_ACTIVATION = 2;
    const ACTION_TRAINING_ASSIGNMENT = 3;
    const ACTION_GROUP_ASSIGNMENT = 4;
    const ACTION_USER_CREATION = 5;
    const ACTION_TRAINING_CREATION = 6;
    const ACTION_USER_DEACTIVATION = 7;
    const ACTION_MASS_DEACTIVATION = 8;
    const ACTION_ATTESTATION_GRANTED = 9;
    const ACTION_CERTIFICATION_GRANTED = 10;
    const ACTION_LOGIN_FAILURE = 11;
    const ACTION_USER_MODIFICATION = 12;
    const ACTION_TRAINING_MODIFICATION = 13;
    const ACTION_ASSIGNMENT_DATE_MODIFICATION = 14;
    const ACTION_DUE_DATE_MODIFICATION = 15;
    const ACTION_USER_ROLE_MODIFICATION = 16;
    const ACTION_TRAINING_GROUP_MODIFICATION = 17;
    const ACTION_PASSWORD_RESET = 18;
    const ACTION_LOGIN = 19;
    const ACTION_USER_DELETION = 20;
    const ACTION_TRAINING_DELETION = 21;
    const ACTION_ATTESTATION_DELETION = 22;
    const ACTION_CERTIFICATION_DELETION = 23;
    const ACTION_USER_TRAINING_DELETION = 24;
    const ACTION_VIDEO_LIBRARY_DELETION = 25;
    const ACTION_LOGOUT = 26;
    const ACTION_ACCOUNT_BLOCKED = 27;
    const ACTION_ACCOUNT_UNLOCKED = 28;

    /**
     * Get the company that owns the log.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * Get the user that owns the log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Scope a query to filter by company.
     */
    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope a query to filter by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to filter by activity type.
     */
    public function scopeByActivityType($query, $activityType)
    {
        return $query->where('activity_type', $activityType);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('time', [$startDate, $endDate]);
    }

    /**
     * Get the activity type as text.
     */
    public function getActivityTypeTextAttribute()
    {
        return self::ACTIVITY_TYPES[$this->activity_type] ?? 'Type inconnu';
    }
} 