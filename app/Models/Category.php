<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    // Spécifier la clé primaire personnalisée
    protected $primaryKey = 'id';
    protected $table = 'categories';

    // Si votre clé primaire n'est pas incrémentée de manière automatique, ajoutez également cette ligne

    protected $fillable = [
        'cat_name',
        'cat_num',
        'new_name',
        'image',
        'video_fr',
        'video_en',
    ];

    /**
     * Libellé traduit, le même que dans les menus de formation.
     */
    public function translatedName(): string
    {
        $code = trim((string) ($this->code ?? ''));
        if ($code !== '') {
            $key = 'menus.' . $code;
            $translated = __($key);
            if ($translated !== $key) {
                return $translated;
            }
        }

        return (string) ($this->new_name ?: $this->cat_name ?: '');
    }
}
