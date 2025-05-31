<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingLocation extends Model
{
    use HasFactory;

    protected $table = 'training_locations';
    protected $fillable = [
        'name',
        'company_id',
    ];
}
