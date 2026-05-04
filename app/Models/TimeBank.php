<?php

namespace App\Models;

use App\Traits\HasHashidRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TimeBank extends Model
{
    use HasFactory;
    
    protected $table = 'time_banks';

    protected $fillable = [
        'company_id',
        'name',
        'state',
        'estimated',
        'spent'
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
}
