<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserTraining extends Model
{
    use HasFactory;

    protected $table = 'user_training';

    protected $fillable = [
        'cat_name',
        'cat_num',
        'category_id',
        'training_id',
        'name',
        'user_id',
        'attestation',
        'attest_assigner',
        'attest_date',
        'certification',
        'cert_assigner',
        'cert_date',
        'assigned_date',
        'progress',
        'fname',
        'lname',
        'active',
        'counter',
        'notification',
        'notification30',
        'notification0',
        'prev_attestations',
        'documents',
        'refresh_date',
        'platform_id',
        'training_group_id',
        'job_training_group_id',
        'last_update',
        'activate_on',
        'due_date',
        'th_duration_taken',
        'pr_duration_taken',
        'company_id',
        'survey_id',
        'form_id',
        'reassigned'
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
     * Get the platform
     * 
     * @return Platform Object
     */
    public function platform(): HasOne
    {
        return $this->hasOne(Platform::class, 'id', 'platform_id')->withDefault();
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
     * Get the form
     * 
     * @return Form Object
     */
    public function form(): HasOne
    {
        return $this->hasOne(Form::class, 'id', 'form_id')->withDefault();
    }

    /**
     * Get the user_training_modules
     * 
     * @return UserTrainingModule Object
     */
    public function user_training_modules()
    {
        return $this->hasMany(UserTrainingModule::class, 'user_training_id', 'id')->orderBy('module_id');
    }

    /**
     * Get the track_records
     * 
     * @return TrackRecord Object
     */
    public function track_records()
    {
        return $this->hasMany(TrackRecord::class, 'user_training_id', 'id')->orderBy('module_order')->orderBy('task_order');
    }
}
