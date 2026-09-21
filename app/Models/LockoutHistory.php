<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LockoutHistory extends Model
{
    use HasFactory;

    protected $table = 'lockout_history';

    // Constantes pour les actions
    const ACTION_CREATE = 'CREATE';
    const ACTION_UPDATE = 'UPDATE';
    const ACTION_DUPLICATION = 'DUPLICATION';
    const ACTION_PRINT = 'PRINT';
    const ACTION_DELETE = 'DELETE';
    const ACTION_REMISE_EN_REDACTION = 'REMISE EN REDACTION';
    const ACTION_SUPPRESSION_VERIFICATEUR = 'SUPPRESSION D\'UN VERIFICATEUR';
    const ACTION_SUPPRESSION_METIER = 'SUPPRESSION METIER';
    const ACTION_AJOUT_VERIFICATEUR = 'AJOUT D\'UN VERIFICATEUR';
    const ACTION_AJOUT_APPROBATEUR = 'AJOUT D\'UN APPROBATEUR';
    const ACTION_AJOUT_NOTE_PREPA = 'AJOUT NOTE DE PREPARATION';
    const ACTION_AJOUT_NOTE_DECAD = 'AJOUT NOTE DE DECADENASSAGE';
    const ACTION_AJOUT_DEVICE = 'AJOUT DEVICE';
    const ACTION_AJOUT_METIER = 'AJOUT METIER';
    const ACTION_DOWNLOAD_BLANK_LOCKOUT = 'DOWNLOAD BLANK LOCKOUT';

    // Constantes pour les objets (basées sur les modèles existants)
    const OBJECT_LOCKOUT = 'LOCKOUT';
    const OBJECT_MECHANISM = 'MECHANISM';
    const OBJECT_DEVICE = 'DEVICE';
    const OBJECT_NOTE = 'NOTE';
    const OBJECT_TRADE = 'TRADE';
    const OBJECT_ENERGY = 'ENERGY';
    const OBJECT_POSITION = 'POSITION';
    const OBJECT_DEVICE_ICON = 'DEVICE ICON';
    const OBJECT_INSTRUCTION = 'INSTRUCTION';
    const OBJECT_LOCKOUT_VERIFICATION = 'LOCKOUT_VERIFICATION';
    const OBJECT_LOCKOUT_NOTE_VERIFICATION = 'LOCKOUT_NOTE_VERIFICATION';

    // Tableau des choix d'actions
    const ACTION_CHOICES = [
        self::ACTION_CREATE => 'CREATE',
        self::ACTION_UPDATE => 'UPDATE',
        self::ACTION_DUPLICATION => 'DUPLICATION',
        self::ACTION_PRINT => 'PRINT',
        self::ACTION_DELETE => 'DELETE',
        self::ACTION_REMISE_EN_REDACTION => 'REMISE EN REDACTION',
        self::ACTION_SUPPRESSION_VERIFICATEUR => 'SUPPRESSION D\'UN VERIFICATEUR',
        self::ACTION_SUPPRESSION_METIER => 'SUPPRESSION METIER',
        self::ACTION_AJOUT_VERIFICATEUR => 'AJOUT D\'UN VERIFICATEUR',
        self::ACTION_AJOUT_APPROBATEUR => 'AJOUT D\'UN APPROBATEUR',
        self::ACTION_AJOUT_NOTE_PREPA => 'AJOUT NOTE DE PREPARATION',
        self::ACTION_AJOUT_NOTE_DECAD => 'AJOUT NOTE DE DECADENASSAGE',
        self::ACTION_AJOUT_DEVICE => 'AJOUT DEVICE',
        self::ACTION_AJOUT_METIER => 'AJOUT METIER',
        self::ACTION_DOWNLOAD_BLANK_LOCKOUT => 'DOWNLOAD BLANK LOCKOUT',
    ];

    // Tableau des choix d'objets
    const OBJECT_CHOICES = [
        self::OBJECT_LOCKOUT => 'LOCKOUT',
        self::OBJECT_MECHANISM => 'MECHANISM',
        self::OBJECT_DEVICE => 'DEVICE',
        self::OBJECT_NOTE => 'NOTE',
        self::OBJECT_TRADE => 'TRADE',
        self::OBJECT_ENERGY => 'ENERGY',
        self::OBJECT_POSITION => 'POSITION',
        self::OBJECT_DEVICE_ICON => 'DEVICE ICON',
        self::OBJECT_INSTRUCTION => 'INSTRUCTION',
        self::OBJECT_LOCKOUT_VERIFICATION => 'LOCKOUT_VERIFICATION',
        self::OBJECT_LOCKOUT_NOTE_VERIFICATION => 'LOCKOUT_NOTE_VERIFICATION',
    ];

    protected $fillable = [
        'user_id',
        'action',
        'object',
        'reference_id',
        'date',
        'comment',
    ];

    protected $casts = [
        'date' => 'datetime',
        'reference_id' => 'integer',
        'user_id' => 'integer',
    ];

    /**
     * Relation avec l'utilisateur qui a effectué l'action
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relation polymorphe pour obtenir l'entité référencée
     * Cette méthode permet de récupérer l'objet référencé selon son type
     */
    public function getReferencedEntityAttribute()
    {
        switch ($this->object) {
            case self::OBJECT_LOCKOUT:
                return Lockouts::find($this->reference_id);
            case self::OBJECT_TRADE:
                return Trades::find($this->reference_id);
            case self::OBJECT_NOTE:
                return Notes::find($this->reference_id);
            case self::OBJECT_DEVICE:
                return Devices::find($this->reference_id);
            case self::OBJECT_MECHANISM:
                return Mechanisms::find($this->reference_id);
            case self::OBJECT_LOCKOUT_VERIFICATION:
                return LockoutVerification::find($this->reference_id);
            case self::OBJECT_LOCKOUT_NOTE_VERIFICATION:
                return LockoutNoteVerification::find($this->reference_id);
            default:
                return null;
        }
    }

    /**
     * Obtenir le libellé de l'action
     */
    public function getActionLabelAttribute()
    {
        return self::ACTION_CHOICES[$this->action] ?? $this->action;
    }

    /**
     * Obtenir le libellé de l'objet
     */
    public function getObjectLabelAttribute()
    {
        return self::OBJECT_CHOICES[$this->object] ?? $this->object;
    }

    /**
     * Méthode statique pour enregistrer facilement une action
     */
    public static function logAction($userId, $action, $object, $referenceId, $comment = null)
    {
        return self::create([
            'user_id' => $userId,
            'action' => $action,
            'object' => $object,
            'reference_id' => $referenceId,
            'date' => now(),
            // Traçabilité strainer1 : ajoute l'opérateur réel au commentaire si applicable.
            'comment' => \App\Support\StrainerAudit::appendOperator($comment),
        ]);
    }

    /**
     * Scopes pour faciliter les requêtes
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByObject($query, $object)
    {
        return $query->where('object', $object);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByReference($query, $referenceId)
    {
        return $query->where('reference_id', $referenceId);
    }

    public function scopeForEntity($query, $object, $referenceId)
    {
        return $query->where('object', $object)->where('reference_id', $referenceId);
    }

    /**
     * Règles de validation
     */
    public static function rules()
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'action' => 'required|string|in:' . implode(',', array_keys(self::ACTION_CHOICES)),
            'object' => 'required|string|in:' . implode(',', array_keys(self::OBJECT_CHOICES)),
            'reference_id' => 'required|integer|min:1',
            'date' => 'nullable|date',
            'comment' => 'nullable|string',
        ];
    }
}
