<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'trainee_id',
        'job_id',
        'instructor_id',
        'completion_date',
        'score',
        'is_auto_evaluation',
        'trainee_submitted',
        'instructor_submitted',
        'evaluationID'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'completion_date' => 'datetime',
        'is_auto_evaluation' => 'boolean',
        'trainee_submitted' => 'boolean',
        'instructor_submitted' => 'boolean',
        'score' => 'float'
    ];

    /**
     * Get the job associated with the evaluation.
     */
    public function job(): BelongsTo
    {
        return $this->belongsTo(Work::class, 'job_id');
    }

    /**
     * Get the instructor associated with the evaluation.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get the trainee associated with the evaluation.
     */
    public function trainee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainee_id');
    }
} 