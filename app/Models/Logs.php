<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\App;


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
        'comment',
        'object_id'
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
        'user_id' => 'integer',
        'object_id' => 'integer'
    ];

    /**
     * Activity types constants
     */
  public static function getActivityTypes(): array
    {
        return [
            self::ACTION_USER_ACTIVATION              => __('users.user_activation'),
            self::ACTION_MASS_ACTIVATION              => __('users.bulk_activation'),
            self::ACTION_TRAINING_ASSIGNMENT          => __('users.assign_training'),
            self::ACTION_GROUP_ASSIGNMENT             => __('users.assign_group'),
            self::ACTION_USER_CREATION                => __('users.user_creation'),
            self::ACTION_TRAINING_CREATION            => __('users.training_creation'),
            self::ACTION_USER_DEACTIVATION            => __('users.user_deactivation'),
            self::ACTION_MASS_DEACTIVATION            => __('users.bulk_deactivation'),
            self::ACTION_ATTESTATION_GRANTED          => __('users.issue_attestation'),
            self::ACTION_CERTIFICATION_GRANTED        => __('users.issue_certification'),
            self::ACTION_LOGIN_FAILURE                => __('users.login_failure'),
            self::ACTION_USER_MODIFICATION            => __('users.user_update'),
            self::ACTION_TRAINING_MODIFICATION        => __('users.training_update'),
            self::ACTION_ASSIGNMENT_DATE_MODIFICATION => __('users.assignment_date_update'),
            self::ACTION_DUE_DATE_MODIFICATION        => __('users.due_date_update'),
            self::ACTION_USER_ROLE_MODIFICATION       => __('users.user_role_update'),
            self::ACTION_TRAINING_GROUP_MODIFICATION  => __('users.training_group_update'),
            self::ACTION_PASSWORD_RESET               => __('users.password_reset'),
            self::ACTION_LOGIN                        => __('users.login'),
            self::ACTION_USER_DELETION                => __('users.user_deletion'),
            self::ACTION_TRAINING_DELETION            => __('users.training_deletion'),
            self::ACTION_ATTESTATION_DELETION         => __('users.attestation_deletion'),
            self::ACTION_CERTIFICATION_DELETION       => __('users.certification_deletion'),
            self::ACTION_USER_TRAINING_DELETION       => __('users.user_training_deletion'),
            self::ACTION_VIDEO_LIBRARY_DELETION       => __('users.videotheque_deletion'),
            self::ACTION_LOGOUT                       => __('users.logout'),
            self::ACTION_ACCOUNT_BLOCKED              => __('users.account_blocked'),
            self::ACTION_ACCOUNT_UNLOCKED             => __('users.account_unblocked'),
            self::ACTION_TRAINING_DEACTIVATION        => __('menus.desactive_trainings'),
            self::ACTION_BULK_USER_STATUS_UPDATE_ACTIVATION     => __('users.bulk_user_status_update_activation'),
            self::ACTION_BULK_USER_STATUS_UPDATE_DEACTIVATION     => __('users.bulk_user_status_update_deactivation'),
            self::ACTION_FORM_CREATION     => __('users.form_creation'),
            self::ACTION_FORM_DELETION     => __('users.form_deletion'),
            self::ACTION_PREFERENCE_MODIFICATION => __('users.preference_modification'),
            self::ACTION_MODULE_DELETION   => __('users.module_deletion'),
            self::ACTION_TASK_DELETION     => __('users.task_deletion'),
            self::ACTION_COMPETENCY_CARD_DELETION => __('users.competency_card_deletion'),
            self::ACTION_USER_COMPETENCY_CARD_DELETION => __('users.user_competency_card_deletion'),
            self::ACTION_DUPLICATE_USER_MERGE => __('users.duplicate_user_merge'),
        ];
    }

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
        28 => 'Compte débloqué',
        29 => 'Désactivation de formation',
        30 => 'Activation status utililsateur en masse',
        31 => 'Désactivation status utililsateur en masse',
        32 => 'Création de formulaire',
        33 => 'Suppression de formulaire',
        34 => 'Modification de préférences',
        35 => 'Suppression de module de formation',
        36 => 'Suppression de tâche',
        37 => 'Suppression de carte de compétence',
        38 => 'Fusion d\'utilisateur doublon',
        39 => 'Suppression de carte de compétence utilisateur',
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
    const ACTION_TRAINING_DEACTIVATION = 29;    
    const ACTION_BULK_USER_STATUS_UPDATE_ACTIVATION = 30;
    const ACTION_BULK_USER_STATUS_UPDATE_DEACTIVATION = 31;
    const ACTION_FORM_CREATION = 32;
    const ACTION_FORM_DELETION = 33;
    const ACTION_PREFERENCE_MODIFICATION = 34;
    const ACTION_MODULE_DELETION = 35;
    const ACTION_TASK_DELETION = 36;
    const ACTION_COMPETENCY_CARD_DELETION = 37;
    const ACTION_DUPLICATE_USER_MERGE = 38;
    const ACTION_USER_COMPETENCY_CARD_DELETION = 39;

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
    public function getActivityTypeTextAttributed()
    {
        return self::getActivityTypes()[$this->activity_type] ?? __('users.unknown_type');
    }
        public function getActivityTypeTextAttribute()
    {
        return self::ACTIVITY_TYPES[$this->activity_type] ?? 'Type inconnu';
    }
}
