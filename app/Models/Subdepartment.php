<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subdepartment extends Model
{
    use HasFactory;

    protected $table = 'subdepartments';

    protected $fillable = [
        'name',
        'company_id',
    ];

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('name', 'asc');
        });
    }
}
