<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkCardPlanningLine extends Model
{
    use BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'company_id',
        'work_card_id',
        'work_card_task_id',
        'task_label',
        'task_number',
        'work_card_question_id',
        'question_label',
        'question_number',
        'is_highlighted',
        'risk_id',
        'risk_name',
        'control_way_id',
        'control_way_name',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'is_highlighted' => 'boolean',
            'task_number' => 'integer',
            'question_number' => 'integer',
            'position' => 'integer',
        ];
    }

    public function workCard(): BelongsTo
    {
        return $this->belongsTo(WorkCards::class, 'work_card_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(WorkCardTask::class, 'work_card_task_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(WorkCardQuestion::class, 'work_card_question_id');
    }

    public function risk(): BelongsTo
    {
        return $this->belongsTo(Risks::class, 'risk_id');
    }

    public function controlWay(): BelongsTo
    {
        return $this->belongsTo(ControlWays::class, 'control_way_id');
    }
}
