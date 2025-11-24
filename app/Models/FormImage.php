<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_id',
        'image_path',
        'order',
        'margin_top',
        'margin_right',
        'margin_bottom',
        'margin_left',
    ];

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }
}

