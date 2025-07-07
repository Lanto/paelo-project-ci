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
        25 => 'Suppression vidéothèque'
    ];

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