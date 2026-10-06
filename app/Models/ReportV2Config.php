<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportV2Config extends Model
{
    protected $table = 'report_v2_configs';

    protected $fillable = [
        'company_id',
        'user_id',
        'name',
        'mode',
        'params',
        'recipient',
        'frequency',
        'delivery_day',
        'format',
        'period_mode',
        'cumulative_start',
        'is_active',
        'next_run_at',
        'last_run_at',
    ];

    protected $casts = [
        'params' => 'array',
        'is_active' => 'boolean',
        'cumulative_start' => 'date',
        'next_run_at' => 'datetime',
        'last_run_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
