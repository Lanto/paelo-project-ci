<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportV2Config extends Model
{
    protected $table = 'report_v2_configs';

    protected $fillable = ['company_id', 'user_id', 'name', 'mode', 'params'];

    protected $casts = ['params' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
