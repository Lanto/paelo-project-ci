<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobFamily extends Model
{
    use HasFactory;

    protected $table = 'jobs_family';
    
    protected $fillable = [
        'name',
        'company_id'
    ];
}
