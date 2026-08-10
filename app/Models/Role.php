<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    const SUPER_TRAINER_ROLE_ID = 1;

    const SUPERVISOR_ROLE_ID = 2;

    const ADMINISTRATOR_ROLE_ID = 7;

    const TRAINER_ROLE_ID = 5;

    const CONTRACTOR_RESPONSIBLE_ROLE_ID = 6;

    const CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION = [
        self::SUPER_TRAINER_ROLE_ID
    ];

    const CAN_ACCESS_WORK_CARD_ADMINISTRATION = [
        self::SUPERVISOR_ROLE_ID,
        self::SUPER_TRAINER_ROLE_ID,
        self::TRAINER_ROLE_ID,
        self::ADMINISTRATOR_ROLE_ID
    ];


    protected $fillable = [
        'name',
        'status'
    ];

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder->orderBy('name', 'asc');
        });
    }

    /**
     * Get the menus
     * 
     * @return Menu Object
     */
    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'roles_menus', 'role_id', 'menu_id')->orderBy('number');
    }

    /**
     * Get the routes
     * 
     * @return Route Object
     */
    public function routes()
    {
        return $this->belongsToMany(Route::class, 'roles_routes', 'role_id', 'route_id')->orderBy('id');
    }

    /**
     * Get the updates
     * 
     * @return Update Object
     */
    public function updates()
    {
        return $this->belongsToMany(Update::class, 'updates_roles', 'role_id', 'update_id')->orderBy('id');
    }

    /**
     * Get the users
     * 
     * @return User Object
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'users_roles', 'role_id', 'user_id')->orderBy('fname')->orderBy('lname');
    }

    /**
     * Get the permissions
     * 
     * @return Permission Object
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'roles_permissions', 'role_id', 'permission_id')->orderBy('id');
    }
}
