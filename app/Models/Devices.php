<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Devices extends Model
{
    use HasFactory;

    const STORAGE = "lockouts/devices";
    const PUBLIC_STORAGE = "assets/lockouts/devices/";

    const DEFAULT_IMAGE = "no-image.png";

    protected $fillable = [
        'device_id',
        'icon_id',
        'energy_id',
        'position_id',
        'description',
        'emplacement',
        'instruction_id',
        'image',
        'need_lockpad',
        'mechanism_id',
        'position_decad_id',
    ];

    protected $casts = [
        'need_lockpad' => 'boolean',
        'device_id' => 'string',
    ];

    public function icon()
    {
        return $this->belongsTo(DeviceIcons::class, 'icon_id');
    }

    public function mechanism()
    {
        return $this->belongsTo(Mechanisms::class, 'mechanism_id');
    }

    public function instruction()
    {
        return $this->belongsTo(Instructions::class, 'instruction_id');
    }

    public function position()
    {
        return $this->belongsTo(Positions::class, 'position_id');
    }

    public function position_decad()
    {
        return $this->belongsTo(Positions::class, 'position_decad_id');
    }

    public function energy()
    {
        return $this->belongsTo(Energies::class, 'energy_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function lockouts(): MorphToMany
    {
        return $this->morphToMany(
            Lockouts::class,
            'itemable',
            'lockout_items',
            'itemable_id',
            'lockout_id'
        )
            ->withPivot([
                'order',
                'position_operation_id',
                'position_cad_id',
                'instruction_id',
                'mechanism_id',
            ])
            ->withTimestamps()
            ->orderBy('lockout_items.order');
    }

    public function lockoutItems()
    {
        return $this->morphMany(LockoutItems::class, 'itemable');
    }

    public function getImageAttribute($value)
    {
        return $value ? asset(self::PUBLIC_STORAGE . $value) : asset(self::PUBLIC_STORAGE . self::DEFAULT_IMAGE);
    }
}
