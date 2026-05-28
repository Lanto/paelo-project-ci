<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingGroup extends Model
{
    use HasFactory;

    protected $table = 'training_group';

    protected $fillable = [
        'name',
        'description',
        'type',
        'prefix',
        'company_id',
        'interforce_profile_id',
        'under_revision',
        'contractor_assign',
    ];

    public function scopeVisibleToUser($query, $user)
    {
        $contractor_assign = [0, 1];
        if ($user && $user->role_user && $user->role_user->role && $user->role_user->role->id == 6) {
            $contractor_assign = [1];
        }

        return $query->whereIn('contractor_assign', $contractor_assign);
    }

    /**
     * Get the trainings
     * 
     * @return Training Object
     */
    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'training_selection', 'training_group_id', 'training_id')->orderBy('id');
    }

    /**
     * Get the users
     * 
     * @return User Object
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_training_group', 'training_group_id', 'user_id')->orderBy('id');
    }
}
