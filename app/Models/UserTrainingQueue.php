<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserTrainingQueue extends Model
{
    use HasFactory;

    protected $table = 'user_training_queue';

    protected $fillable = [
        'user_id',
        'category_id',
        'training_id',
        'date_start',
        'date_due',
        'training_group_id',
        'job_training_group_id',
        'company_id',
        'training_demand_id',
        'presentiel_id',
        'priority',
        'completed',
        'source',
        'reassign',
        'training_update'
    ];

    /**
     * Get the category
     * 
     * @return Category Object
     */
    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withDefault();
    }

    /**
     * Get the training
     * 
     * @return Training Object
     */
    public function training(): HasOne
    {
        return $this->hasOne(Training::class, 'id', 'training_id')->withDefault();
    }

    /**
     * Get the user
     * 
     * @return User Object
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }

    /**
     * Get the training_group
     * 
     * @return TrainingGroup Object
     */
    public function training_group(): HasOne
    {
        return $this->hasOne(TrainingGroup::class, 'id', 'training_group_id')->withDefault();
    }

    /**
     * Get the job_training_group
     * 
     * @return JobTrainingGroup Object
     */
    public function job_training_group(): HasOne
    {
        return $this->hasOne(JobTrainingGroup::class, 'id', 'job_training_group_id')->withDefault();
    }

    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }

    /**
     * Get the training_demand
     * 
     * @return TrainingDemand Object
     */
    public function training_demand(): HasOne
    {
        return $this->hasOne(TrainingDemand::class, 'id', 'training_demand_id')->withDefault();
    }

    /**
     * Get the presentiel
     * 
     * @return Presentiel Object
     */
    public function presentiel(): HasOne
    {
        return $this->hasOne(Presentiel::class, 'id', 'presentiel_id')->withDefault();
    }
}
