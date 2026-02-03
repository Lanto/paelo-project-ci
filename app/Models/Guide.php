<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guide extends Model
{
    use HasFactory;
    
    protected $table = 'guide';

    protected $fillable = [
        'label',
        'filename',
        'filepath',
        'description',
        'videoname',
        'photoname',
        'url',
        'role_id',
        'authorized_role'
    ];

    /**
     * Get the role
     * 
     * @return Role Object
     */
    public function role(): HasOne
    {
        return $this->hasOne(Role::class, 'id', 'role_id')->withDefault();
    }

    /**
     * roles
     */
    public function roles()
    {
        $authorized_role = @unserialize($this->authorized_role);

        return $authorized_role;
    }
}
