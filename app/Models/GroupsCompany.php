<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GroupsCompany extends Model
{
    use HasFactory;
    
    protected $table = 'group_company';

    protected $fillable = [
        'id',
        'name',
        'parent_company_id'
    ];

    /**
     * company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * company
     */
    public function companies()
    {
        return $this->hasMany(Company::class, 'group_company_id', 'id')->orderBy('id');
    }

    /**
     * Get the parent_company
     * 
     * @return Company Object
     */
    public function parent_company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'parent_company_id')->withDefault();
    }
}
