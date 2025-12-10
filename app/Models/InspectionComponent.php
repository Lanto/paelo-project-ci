<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'component_name',
        'location_id',
    ];

    public function location()
    {
        return $this->belongsTo(InspectionLocation::class, 'location_id');
    }

    public function details()
    {
        return $this->hasMany(InspectionDetail::class, 'component_id');
    }
}
