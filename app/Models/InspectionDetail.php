<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'details_name',
        'component_id',
        'position',
    ];

    public function component()
    {
        return $this->belongsTo(InspectionComponent::class, 'component_id');
    }

    public function nonConformity()
    {
        return $this->hasOne(InspectionNonConformity::class, 'inspection_detail_id');
    }

    /**
     * Get user inspection details (relation many-to-many through pivot)
     */
    public function userInspectionDetails()
    {
        return $this->hasMany(UserInspectionDetail::class, 'inspection_detail_id');
    }

    /**
     * Get user inspection detail for a specific user inspection
     */
    public function getUserInspectionDetail($userInspectionId)
    {
        return $this->userInspectionDetails()
            ->where('user_inspection_id', $userInspectionId)
            ->first();
    }

    /**
     * Scope pour trier par position
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    /**
     * Obtenir la prochaine position disponible pour un composant
     */
    public static function getNextPosition($componentId)
    {
        return self::where('component_id', $componentId)->max('position') + 1;
    }
}
