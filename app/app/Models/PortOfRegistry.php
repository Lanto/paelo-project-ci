<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortOfRegistry extends Model
{
    use HasFactory;

    protected $table = 'port_attach';
    protected $fillable = [
        'port_name',
        'company_id',
    ];
}
