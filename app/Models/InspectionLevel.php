<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_name',
        'inspection_id',
        'position',
    ];

    public function inspection()
    {
        return $this->belongsTo(Inspection::class, 'inspection_id');
    }

    public function locations()
    {
        return $this->hasMany(InspectionLocation::class, 'level_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }
}
