<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForbiddenRoute extends Model
{
    protected $fillable = ['route_name', 'role_id'];
}
