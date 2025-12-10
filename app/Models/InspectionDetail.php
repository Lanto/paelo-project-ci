<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'details_name',
        'is_conform',
        'component_id',
    ];

    public function component()
    {
        return $this->belongsTo(InspectionComponent::class, 'component_id');
    }
}
