<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCatalogue extends Model
{
    use HasFactory;

    protected $table = 'training_catalogue';
    protected $fillable = ['name', 'companie_id'];
}
