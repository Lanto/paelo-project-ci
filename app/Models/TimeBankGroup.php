<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TimeBankGroup extends Model
{
    use HasFactory;
    
    protected $table = 'time_banks_groups';

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'global'
    ];
    
    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }

    /**
     * Get the time_banks
     * 
     * @return TimeBank Object
     */
    public function time_banks(): HasMany
    {
        return $this->hasMany(TimeBank::class, 'time_bank_group_id', 'id');
    }
}
