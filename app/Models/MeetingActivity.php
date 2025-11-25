<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeetingActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_activity_name',
    ];

    public function reports(): HasMany
    {
        return $this->hasMany(MeetingReport::class);
    }
}

