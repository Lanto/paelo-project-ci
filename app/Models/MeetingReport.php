<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MeetingReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_id',
        'meeting_activity_id',
        'meeting_date',
        'duration_minutes',
        'attachment_path',
        'is_archived',
        'created_by',
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(MeetingActivity::class, 'meeting_activity_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(MeetingTheme::class, 'meeting_report_theme')->withTimestamps();
    }
}

