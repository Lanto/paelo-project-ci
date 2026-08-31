<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ItineraryJobSnapshot extends Model
{
    use HasFactory;

    public const ITEM_TYPE_TRAINING = 'training';
    public const ITEM_TYPE_COMPETENCY = 'competency';

    protected $table = 'itinerary_job_snapshot';

    protected $guarded = ['id'];

    protected $casts = [
        'user_status' => 'integer',
        'minority' => 'boolean',
        'is_procedure_resp' => 'boolean',
        'is_lockout_resp' => 'boolean',
        'itinerary_completed' => 'boolean',
        'is_assigned' => 'boolean',
        'is_valid' => 'boolean',
        'progress_percent' => 'decimal:2',
        'datestart' => 'date',
        'datestop' => 'date',
        'dateofbirth' => 'date',
        'seniority_date' => 'date',
        'itinerary_assigned_at' => 'date',
        'assigned_date' => 'date',
        'due_date' => 'date',
        'completion_date' => 'date',
        'refresh_date' => 'date',
        'snapshot_at' => 'datetime',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }

    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }

    public function job_training_group(): HasOne
    {
        return $this->hasOne(JobTrainingGroup::class, 'id', 'job_training_group_id')->withDefault();
    }

    public function user_training_job(): HasOne
    {
        return $this->hasOne(UserTrainingJob::class, 'id', 'user_training_job_id')->withDefault();
    }

    public function assigned_training(): HasOne
    {
        return $this->hasOne(AssignedTraining::class, 'id', 'assigned_training_id')->withDefault();
    }

    public function isTraining(): bool
    {
        return $this->item_type === self::ITEM_TYPE_TRAINING;
    }

    public function isCompetency(): bool
    {
        return $this->item_type === self::ITEM_TYPE_COMPETENCY;
    }

    public function scopeForCompany(Builder $query, int $company_id): Builder
    {
        return $query->where('company_id', $company_id);
    }

    public function scopeTrainings(Builder $query): Builder
    {
        return $query->where('item_type', self::ITEM_TYPE_TRAINING);
    }

    public function scopeCompetencies(Builder $query): Builder
    {
        return $query->where('item_type', self::ITEM_TYPE_COMPETENCY);
    }
}
