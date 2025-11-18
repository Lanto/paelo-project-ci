<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use HasFactory;

    protected $table = 'form_fields';

    protected $fillable = [
        'form_id',  
        'field',
        'type',
        'content',
        'order',
        'required',
        'image_position',
        'rows_number'
    ];
}
