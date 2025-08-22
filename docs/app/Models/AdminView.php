<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AdminView extends Model
{
    use HasFactory;

    protected $table = 'admin_view';

    protected $fillable = [
        'company_id',
        'column_name',
        'full_name',
        'visible',
        'visible_total',
        'visible_users',
        'visible_results'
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
