<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'training_update',
    ];

    public $timestamps = true;
} 