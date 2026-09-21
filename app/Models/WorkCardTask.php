<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkCardTask extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'work_card_id',
        'description',
        'position',
    ];

    public function workCard(): BelongsTo
    {
        return $this->belongsTo(WorkCards::class, 'work_card_id');
    }
}
