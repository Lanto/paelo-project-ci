<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeCategory extends Model
{
    use HasFactory;

    protected $table = 'employe_category';
    protected $fillable = [
        'name',
        'company_id',
    ];
}
