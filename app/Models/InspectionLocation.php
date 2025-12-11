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
    ];

    public function level()
    {
        return $this->belongsTo(InspectionLevel::class, 'level_id');
    }

    public function components()
    {
        return $this->hasMany(InspectionComponent::class, 'location_id');
    }
}
