<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LockoutVerification extends Model
{
    use SoftDeletes;

    protected $table = 'lockout_verifications';

    protected $fillable = [
        'lockout_id',
        'user_id',
        'date_verified',
        'comment_delete',
        'is_deleted'
    ];

    protected $casts = [
        'date_verified' => 'datetime',
        'is_deleted' => 'boolean',
    ];

    // Relations
    public function lockout()
    {
        return $this->belongsTo(Lockouts::class, 'lockout_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Validation Laravel (équivalent aux rules Yii2)
    public static function rules()
    {
        return [
            'lockout_id' => 'required|exists:lockouts,id',
            'user_id' => 'required|string|max:64|exists:users,userID',
            'date_verified' => 'nullable|date',
            'comment_delete' => 'nullable|string',
            'is_deleted' => 'boolean',
        ];
    }
}
