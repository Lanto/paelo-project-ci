<?php

namespace App\Models;

use App\Models\Trait\ModelForCompanyTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Positions extends Model
{
    use HasFactory, ModelForCompanyTrait, SoftDeletes;

    protected $fillable = [
        'label_fr',
        'label_en',
        'company_id',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function associatedDevices(): Collection
    {
        return Devices::query()
            ->where('company_id', $this->company_id)
            ->where(function ($query): void {
                $query->where('position_id', $this->id)
                    ->orWhere('position_decad_id', $this->id);
            })
            ->get()
            ->unique('id')
            ->values();
    }

    public function getLabelFullAttribute()
    {
        $parts = [];
        if (trim((string) $this->label_fr) !== '') {
            $parts[] = "FR: {$this->label_fr}";
        }
        if (trim((string) $this->label_en) !== '') {
            $parts[] = "EN: {$this->label_en}";
        }

        return implode('<br>', $parts);
    }

    public function getLabelAttribute()
    {
        $labels = array_filter(
            [$this->label_fr, $this->label_en],
            fn ($label) => trim((string) $label) !== ''
        );

        return implode(' / ', $labels);
    }
}
