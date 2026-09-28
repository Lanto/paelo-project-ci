<?php

namespace App\Models;

use App\Models\Trait\ModelForCompanyTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeviceIcons extends Model
{
    use HasFactory, ModelForCompanyTrait, SoftDeletes;

    const STORAGE = 'lockouts/device_icons';

    const PUBLIC_STORAGE = 'assets/lockouts/device_icons/';

    const DEFAULT_ICON = 'no-image.png';

    protected $fillable = ['icon', 'description_fr', 'description_en', 'company_id'];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Devices::class, 'icon_id')
            ->where('company_id', $this->company_id);
    }

    public function getDescriptionFullAttribute()
    {
        $parts = [];
        if (trim((string) $this->description_fr) !== '') {
            $parts[] = "FR: {$this->description_fr}";
        }
        if (trim((string) $this->description_en) !== '') {
            $parts[] = "EN: {$this->description_en}";
        }

        return implode('<br>', $parts);
    }

    public function getDescriptionAttribute()
    {
        $descriptions = array_filter(
            [$this->description_fr, $this->description_en],
            fn ($description) => trim((string) $description) !== ''
        );

        return implode(' / ', $descriptions);
    }

    public function getIconAttribute($value)
    {
        if (file_exists(public_path(self::PUBLIC_STORAGE.$value))) {
            return asset(self::PUBLIC_STORAGE.$value);
        }

        return asset(self::PUBLIC_STORAGE.self::DEFAULT_ICON);
    }

    public function getTitleAttribute($value)
    {
        return file_exists(public_path(self::PUBLIC_STORAGE.$value)) ? $this->type : trans('app.noimage');
    }
}
