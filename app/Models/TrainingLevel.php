<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingLevel extends Model
{
    use HasFactory;

    protected $table = 'training_levels';

    protected $fillable = [
        'name',
        'company_id'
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
    
    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }
}
