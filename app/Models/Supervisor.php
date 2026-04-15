<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Supervisor extends Model
{
    use HasFactory;

    protected $table = 'supervisors';

    protected $fillable = [
        'user_training_id',
        'user_id',
        'prime',
        'fname',
        'lname'
    ];

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('fname', 'asc')->orderBy('lname', 'asc');
        });
    }
    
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
