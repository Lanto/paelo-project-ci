<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AdminViewTraining extends Model
{
    use HasFactory;

    protected $table = 'admin_view_training';

    protected $fillable = [
        'company_id',
        'column_name',
        'full_name',
        'visible_trainings',
        'visible_results',
        'visible_dashboard',
        'visible_folder'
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
