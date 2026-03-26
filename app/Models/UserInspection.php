<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInspection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'user_inspections';

    protected $fillable = [
        'user_id',
        'inspection_id',
        'assigned_date',
        'status',
        'company_id',
        'employee_name',
        'inspection_date',
        'periodicity',
        'expiration_date',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'inspection_date' => 'date',
        'periodicity' => 'integer',
        'expiration_date' => 'date',
    ];

    /**
     * Get the user
     * 
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the inspection
     * 
     * @return BelongsTo
     */
    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class, 'inspection_id');
    }

    /**
     * Get user inspection details
     * 
     * @return HasMany
     */
    public function userInspectionDetails(): HasMany
    {
        return $this->hasMany(UserInspectionDetail::class, 'user_inspection_id');
    }

    /**
     * Get the non conformity
     * 
     * @return HasMany
     */
    public function nonConformities(): HasMany
    {
        return $this->hasMany(InspectionNonConformity::class, 'user_inspection_id');
    }
}

