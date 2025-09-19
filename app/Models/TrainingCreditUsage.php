<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingCreditUsage extends Model
{
    use HasFactory;

    protected $table = 'training_credit_usage';

    protected $fillable = [
        'company_id',
        'user_id',
        'training_id',
        'trainees',
        'date',
        'credit',
        'queue'
    ];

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
     * getTraineesList
     */
    public function getTraineesList($trainees)
    {
        $traineeIDs = @unserialize($trainees);
        if ($traineeIDs)
        {
            $trainees = User::whereIn('id', $traineeIDs)->get();
        }
        else
        {
            $trainees = [];
        }
        return $trainees;
    }
}
