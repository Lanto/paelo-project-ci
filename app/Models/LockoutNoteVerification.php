<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LockoutNoteVerification extends Model
{
    use HasFactory;

    protected $table = 'lockout_note_verification';

    protected $fillable = [
        'lockout_id',
        'note',
        'date',
        'state',
        'user',
    ];

    protected $casts = [
        'date' => 'datetime',
        'state' => 'integer',
    ];

    /**
     * Get the lockout that owns the verification.
     */
    public function lockout(): BelongsTo
    {
        return $this->belongsTo(Lockouts::class, 'lockout_id');
    }
}
