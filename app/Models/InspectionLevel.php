<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_name',
    ];

    public function locations()
    {
        return $this->hasMany(InspectionLocation::class, 'level_id');
    }
}
