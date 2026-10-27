<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LockoutItems extends Model
{
    use HasFactory;

    protected $fillable = [
        'lockout_id',
        'order',
        'itemable_type',
        'itemable_id',
        'position_operation_id',
        'position_cad_id',
        'instruction_id',
        'mechanism_id',
    ];

    public function itemable(): MorphTo
    {
        return $this->morphTo();
    }

    public function lockout(): BelongsTo
    {
        return $this->belongsTo(Lockouts::class);
    }

    public function positionCad(): BelongsTo
    {
        return $this->belongsTo(Positions::class, 'position_cad_id');
    }

    public function positionOperation(): BelongsTo
    {
        return $this->belongsTo(Positions::class, 'position_operation_id');
    }

    public function instruction(): BelongsTo
    {
        return $this->belongsTo(Instructions::class, 'instruction_id');
    }

    public function mechanism(): BelongsTo
    {
        return $this->belongsTo(Mechanisms::class, 'mechanism_id');
    }

    public function scopeWithResolvedRelations(Builder $query): Builder
    {
        return $query->with([
            'positionCad',
            'positionOperation',
            'instruction',
            'mechanism',
            'itemable' => function (MorphTo $morphTo): void {
                $morphTo->morphWith([
                    Devices::class => ['instruction', 'position', 'position_decad', 'mechanism', 'icon', 'energy'],
                ]);
            },
        ]);
    }

    public function resolvedPositionCad(): ?Positions
    {
        if ($this->position_cad_id !== null) {
            return $this->positionCad;
        }

        return $this->device()?->position;
    }

    public function resolvedPositionOperation(): ?Positions
    {
        if ($this->position_operation_id !== null) {
            return $this->positionOperation;
        }

        return $this->device()?->position_decad;
    }

    public function resolvedInstruction(): ?Instructions
    {
        if ($this->instruction_id !== null) {
            return $this->instruction;
        }

        return $this->device()?->instruction;
    }

    public function resolvedMechanism(): ?Mechanisms
    {
        if ($this->mechanism_id !== null) {
            return $this->mechanism;
        }

        return $this->device()?->mechanism;
    }

    public function resolvedMechanismId(): ?int
    {
        if ($this->mechanism_id !== null) {
            return (int) $this->mechanism_id;
        }

        $mechanismId = $this->device()?->mechanism_id;

        return $mechanismId !== null ? (int) $mechanismId : null;
    }

    private function device(): ?Devices
    {
        return $this->itemable instanceof Devices ? $this->itemable : null;
    }
}
