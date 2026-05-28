<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competency extends Model
{
    use HasFactory;

    protected $table = 'competency';

    protected $fillable = [
        'name',
        'prefix',
        'company_id',
    ];

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('name', 'asc');
        });
    }

    /**
     * Training service
     */
    public function TrainingService()
    {
        return $this->belongsTo(TrainingService::class);
    }

    /**
     * Itinéraires par poste auxquels cette compétence est rattachée.
     */
    public function jobTrainingGroups()
    {
        return $this->belongsToMany(JobTrainingGroup::class, 'job_training_group_competency', 'competency_id', 'job_training_group_id')
            ->withTimestamps();
    }
}
