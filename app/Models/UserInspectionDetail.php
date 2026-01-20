<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserInspectionDetail extends Model
{
    protected $table = 'user_inspection_details';
    
    protected $fillable = [
        'user_inspection_id',
        'inspection_detail_id',
        'is_conform',
    ];

    /**
     * Get the user inspection
     */
    public function userInspection(): BelongsTo
    {
        return $this->belongsTo(UserInspection::class, 'user_inspection_id');
    }

    /**
     * Get the inspection detail
     */
    public function inspectionDetail(): BelongsTo
    {
        return $this->belongsTo(InspectionDetail::class, 'inspection_detail_id');
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        // Mettre à jour updated_at de UserInspection quand UserInspectionDetail est modifié
        static::saved(function ($userInspectionDetail) {
            $userInspectionDetail->userInspection->touch();
        });

        static::deleted(function ($userInspectionDetail) {
            $userInspectionDetail->userInspection->touch();
        });
    }
}
