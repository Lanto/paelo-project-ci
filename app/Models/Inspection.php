<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'inspection_name',
        'company_id',
    ];

    public function levels()
    {
        return $this->hasMany(InspectionLevel::class, 'inspection_id');
    }

    /**
     * Get the user inspections
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function user_inspections()
    {
        return $this->hasMany(UserInspection::class, 'inspection_id');
    }

    /**
     * Get the users assigned to this inspection
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_inspections', 'inspection_id', 'user_id')
                    ->withPivot('assigned_date', 'status', 'company_id')
                    ->withTimestamps();
    }
}
