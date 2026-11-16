<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkCards extends Model
{
    use BelongsToCompany, SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_LOCKED = 'locked';

    public const QUART_DAY = 'jour';

    public const QUART_NIGHT = 'nuit';

    public const USAGE_COMPLIANT = 'conforme';

    public const USAGE_NON_COMPLIANT = 'non_conforme';

    public const FITNESS_YES = 'oui';

    public const FITNESS_NO = 'non';

    public const PLAN_ON_SITE_NA = 'na';

    /**
     * Colonnes écrites par le superviseur (étape démarrage).
     *
     * @var list<string>
     */
    public const SUPERVISOR_ATTRIBUTES = [
        'date',
        'quart',
        'department_id',
        'subdepartment_id',
        'affected_to',
        'current_situation',
        'special_conditions',
        'permit_id',
        'vehicle_id',
        'parking_id',
        'usage_state',
        'fitness_supervisor',
    ];

    /**
     * Relations écrites par le superviseur.
     *
     * @var list<string>
     */
    public const SUPERVISOR_RELATIONS = [
        'tasks',
        'tools',
    ];

    /**
     * Colonnes écrites par le travailleur assigné.
     *
     * @var list<string>
     */
    public const WORKER_ATTRIBUTES = [
        'fitness_worker',
    ];

    /**
     * Colonnes d'inspection écrites par le superviseur.
     *
     * @var list<string>
     */
    public const SUPERVISOR_INSPECTION_ATTRIBUTES = [
        'task_observed',
        'safe_zone',
        'safe_zone_comment',
    ];

    /**
     * Colonnes d'inspection écrites par le travailleur.
     *
     * @var list<string>
     */
    public const WORKER_INSPECTION_ATTRIBUTES = [
        'task_analyzed',
    ];

    /**
     * Colonnes de planification écrites par le superviseur.
     *
     * @var list<string>
     */
    public const SUPERVISOR_PLANNING_ATTRIBUTES = [
        'exchanges',
        'exchanges_comment',
        'rule_id',
        'plan_on_site',
    ];

    /**
     * Colonnes de décision écrites par le superviseur.
     *
     * @var list<string>
     */
    public const SUPERVISOR_DECISION_ATTRIBUTES = [
        'decision_understanding',
        'decision_safety',
        'decision_authorize',
        'decision_authorize_detail',
        'decision_conditions',
        'decision_actions',
        'decision_contact',
        'contact_radio_moment',
        'contact_radio_time_am',
        'contact_radio_time_pm',
        'contact_radio_by',
    ];

    /**
     * Colonnes d'exécution écrites par le superviseur.
     *
     * @var list<string>
     */
    public const SUPERVISOR_EXECUTION_ATTRIBUTES = [
        'execution_compliant',
        'execution_methods_safe',
    ];

    /**
     * Colonnes de fin écrites par le travailleur.
     *
     * @var list<string>
     */
    public const WORKER_FINISH_ATTRIBUTES = [
        'message_next_shift',
        'message_next_shift_detail',
        'workplace_safe',
        'workplace_safe_detail',
        'incident',
        'incident_detail',
        'notified_supervisor',
        'notified_supervisor_detail',
        'daily_report',
        'tablet_returned',
        'tablet_returned_detail',
        'lock_removed',
        'lock_removed_detail',
        'sst_comments',
        'met_supervisor',
    ];

    protected $fillable = [
        'created_by',
        'quart',
        'date',
        'affected_to',
        'status',
        'company_id',
        'department_id',
        'subdepartment_id',
        'current_situation',
        'special_conditions',
        'permit_id',
        'vehicle_id',
        'parking_id',
        'usage_state',
        'fitness_worker',
        'fitness_supervisor',
        'task_analyzed',
        'task_observed',
        'safe_zone',
        'safe_zone_comment',
        'exchanges',
        'exchanges_comment',
        'rule_id',
        'plan_on_site',
        'decision_understanding',
        'decision_safety',
        'decision_authorize',
        'decision_authorize_detail',
        'decision_conditions',
        'decision_actions',
        'decision_contact',
        'contact_radio_moment',
        'contact_radio_time_am',
        'contact_radio_time_pm',
        'contact_radio_by',
        'execution_compliant',
        'execution_methods_safe',
        'message_next_shift',
        'message_next_shift_detail',
        'workplace_safe',
        'workplace_safe_detail',
        'incident',
        'incident_detail',
        'notified_supervisor',
        'notified_supervisor_detail',
        'daily_report',
        'tablet_returned',
        'tablet_returned_detail',
        'lock_removed',
        'lock_removed_detail',
        'sst_comments',
        'met_supervisor',
    ];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function affectedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'affected_to');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function subdepartment(): BelongsTo
    {
        return $this->belongsTo(Subdepartment::class, 'subdepartment_id');
    }

    public function permit(): BelongsTo
    {
        return $this->belongsTo(Permits::class, 'permit_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicles::class, 'vehicle_id');
    }

    public function parking(): BelongsTo
    {
        return $this->belongsTo(Parkings::class, 'parking_id');
    }

    public function tools(): BelongsToMany
    {
        return $this->belongsToMany(Tools::class, 'tool_work_card', 'work_card_id', 'tool_id')
            ->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(WorkCardTask::class, 'work_card_id')->orderBy('position');
    }

    public function inspectionAnswers(): HasMany
    {
        return $this->hasMany(WorkCardInspectionAnswer::class, 'work_card_id')->orderBy('position');
    }

    public function places(): HasMany
    {
        return $this->hasMany(WorkCardPlace::class, 'work_card_id')->orderBy('position');
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rules::class, 'rule_id');
    }

    public function planningLines(): HasMany
    {
        return $this->hasMany(WorkCardPlanningLine::class, 'work_card_id')->orderBy('position');
    }
}
