<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notes extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array
     */
    protected $fillable = [
        'labelf_fr',
        'label_en',
        'image',
        'company',
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs.
     *
     * @var array
     */
    protected $casts = [
        'company' => 'integer',
    ];

    /**
     * Obtenir l'entreprise associée à cette note.
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company');
    }

    /**
     * Obtenir le label dans la langue spécifiée.
     *
     * @param string $lang
     * @return string
     */
    public function getLabel($lang = 'fr')
    {
        return $lang === 'en' ? $this->label_en : $this->labelf_fr;
    }
}
