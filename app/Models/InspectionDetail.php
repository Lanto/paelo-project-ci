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

    // Ne pas utiliser de cast boolean pour éviter les problèmes de conversion
    // La valeur sera stockée comme 1 ou 0 dans la base de données

    public function component()
    {
        return $this->belongsTo(InspectionComponent::class, 'component_id');
    }

    public function nonConformity()
    {
        return $this->hasOne(InspectionNonConformity::class, 'inspection_detail_id');
    }
}
