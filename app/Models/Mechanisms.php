<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use App\Models\Trait\ModelForCompanyTrait;

class Mechanisms extends Model
{
    use HasFactory, ModelForCompanyTrait;
=======

class Mechanisms extends Model
{
    // use HasFactory;
>>>>>>> main

    const STORAGE = "lockouts/mechanisms/icons";
    const PUBLIC_STORAGE = "assets/lockouts/mechanisms/icons/";

    const DEFAULT_ICON = "no-image.png";

    protected $table = 'mechanisms';
<<<<<<< HEAD
    // public $timestamps = false;
=======
    public $timestamps = false;
>>>>>>> main

    protected $fillable = [
        'type',
        'icon',
<<<<<<< HEAD
        'company',
=======
        'company_id',
>>>>>>> main
    ];

    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function mechanisms(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(__CLASS__);
    }

    public function getIconAttribute($value)
    {
        if(file_exists(public_path(self::PUBLIC_STORAGE . $value))) {
            return asset(self::PUBLIC_STORAGE  . $value);
        }

        return asset(self::PUBLIC_STORAGE . self::DEFAULT_ICON);
    }

    public function getTitleAttribute($value)
    {
        return file_exists(public_path(self::PUBLIC_STORAGE . $value)) ? $this->type : trans("app.noimage");
    }
}
