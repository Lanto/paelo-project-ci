<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkCardInspectionAnswer extends Model
{
    use BelongsToCompany, SoftDeletes;

    public const RESPONDENT_WORKER = 'worker';

    public const RESPONDENT_SUPERVISOR = 'supervisor';

    protected $fillable = [
        'company_id',
        'work_card_id',
        'work_card_question_id',
        'respondent',
        'answer',
        'comment',
        'question_label',
        'question_type',
        'is_highlighted',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'is_highlighted' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function workCard(): BelongsTo
    {
        return $this->belongsTo(WorkCards::class, 'work_card_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(WorkCardQuestion::class, 'work_card_question_id');
    }
}
