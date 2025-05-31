<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCostType extends Model
{
    use HasFactory;

    protected $table = 'training_cost_types';

    protected $fillable = [
        'name',
        'company_id'
    ];
}
