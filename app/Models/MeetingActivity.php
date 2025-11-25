<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_activity_name',
    ];
}

