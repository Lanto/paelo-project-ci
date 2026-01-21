<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionNonConformity extends Model
{
    protected $table = 'inspection_non_conformities';
    protected $fillable = [
        'inspection_detail_id',
        'user_inspection_id',
        'description',
        'observation_date',
        'deadline_date',
        'responsible_id',
        'level_name',
        'location_name',
        'component_name',
        'detail_name',
        'non_conform_image',
        'resolved_image',
        'resolved_by_id',
        'resolution_date',
        'resolved',
        'resolution_comments',
    ];

    protected $casts = [
        'observation_date' => 'date',
        'deadline_date' => 'date',
        'resolution_date' => 'date',
        'resolved' => 'boolean',
    ];

    /**
     * Get the inspection detail
     */
    public function inspectionDetail(): BelongsTo
    {
        return $this->belongsTo(InspectionDetail::class);
    }

    /**
     * Get the responsible user
     */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    /**
     * Get the user who resolved it
     */
    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_id');
    }

    /**
     * Get the user inspection
     */
    public function userInspection(): BelongsTo
    {
        return $this->belongsTo(UserInspection::class, 'user_inspection_id');
    }
}
