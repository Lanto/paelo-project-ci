<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    protected $fillable = [
        'name',
        'description',
        'status'
    ];
    
    /**
     * Get the roles
     * 
     * @return Role Object
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_permissions', 'permission_id', 'role_id');
    }

    /**
     * Get the roles_permissions
     * 
     * @return RolesPermissions Object
     */
    public function roles_permissions(): HasMany
    {
        return $this->hasMany(RolesPermissions::class, 'permission_id', 'id')->orderBy('id');
    }
}
