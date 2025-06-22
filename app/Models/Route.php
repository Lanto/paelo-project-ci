<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    use HasFactory;

    protected $table = 'routes';

    protected $fillable = [
        'name',
        'method',
        'uri',
        'action'
    ];

    /**
     * Default orderBy
     */
    protected static function booted()
    {
        static::addGlobalScope('ordered', function (Builder $builder) {
            $builder->orderBy('name', 'asc');
        });
    }
    
    /**
     * Get the roles
     * 
     * @return Role Object
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_routes', 'route_id', 'role_id');
    }

    /**
     * Get the roles_routes
     * 
     * @return RolesRoutes Object
     */
    public function roles_routes(): HasMany
    {
        return $this->hasMany(RolesRoutes::class, 'route_id', 'id')->orderBy('id');
    }
}
