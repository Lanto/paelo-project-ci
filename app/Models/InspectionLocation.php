<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_name',
        'level_id',
        'position',
    ];

    public function level()
    {
        return $this->belongsTo(InspectionLevel::class, 'level_id');
    }

    public function components()
    {
        return $this->hasMany(InspectionComponent::class, 'location_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    public static function getNextPosition($levelId)
    {
        return self::where('level_id', $levelId)->max('position') + 1;
    }
}
