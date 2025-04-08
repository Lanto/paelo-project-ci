<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Instructor extends Model
{
    use HasFactory;

    protected $table = 'instructors';

    protected $fillable = [
        'user_training_id',
        'user_id',
        'prime',
        'fname',
        'lname'
    ];

    /**
     * Get the user_training
     * 
     * @return UserTraining Object
     */
    public function user_training(): HasOne
    {
        return $this->hasOne(UserTraining::class, 'id', 'user_training_id')->withDefault();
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
}
