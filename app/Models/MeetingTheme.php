<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MeetingTheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'theme',
    ];

    public function reports(): BelongsToMany
    {
        return $this->belongsToMany(MeetingReport::class, 'meeting_report_theme')->withTimestamps();
    }
}
