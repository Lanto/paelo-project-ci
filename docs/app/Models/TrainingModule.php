<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingModule extends Model
{
    use HasFactory;

    protected $table = 'training_modules';

    protected $fillable = [
        'training_id',
        'module_id',
        'order'
    ];
}
