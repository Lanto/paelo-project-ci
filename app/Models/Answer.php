<?php

namespace App\Models;

use App\Traits\HasHashidRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory, HasHashidRouteKey;

    protected $table = 'answer';

    protected $fillable = [
        'task_id',
        'answer',
        'correct',
        'feedback',
        'filename',
        'filepath'
    ];
}
