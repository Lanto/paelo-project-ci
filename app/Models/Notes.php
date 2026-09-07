<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notes extends Model
{
    use HasFactory, SoftDeletes;

    const STORAGE = 'lockouts/notes/images';

    const PUBLIC_STORAGE = 'assets/lockouts/notes/images/';

    const DEFAULT_IMAGES = 'no-image.png';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array
     */
    protected $fillable = [
        'label_fr',
        'label_en',
        'image',
        'company_id',
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs.
     *
     * @var array
     */
    // protected $casts = [
    //     'company' => 'integer',
    // ];

    /**
     * Obtenir l'entreprise associée à cette note.
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function lockouts()
    {
        return $this->belongsToMany(Lockouts::class, 'lockouts_notes', 'note_id', 'lockout_id')->withPivot('order', 'type')->orderBy('order');
    }

    public function lockoutItems()
    {
        return $this->morphMany(LockoutItems::class, 'itemable');
    }

    // public function lockouts_notes()
    // {
    //     return $this->belongsToMany(Lockouts::class, 'lockouts_devices', 'note_id', 'lockout_id')->withPivot('order', 'type')->orderBy('order');
    // }

    public function getLabelFullAttribute(): string
    {
        $parts = [];

        if (! $this->isRichTextEmpty($this->label_fr)) {
            $parts[] = $this->formatLabelLine('FR', $this->label_fr);
        }

        if (! $this->isRichTextEmpty($this->label_en)) {
            $parts[] = $this->formatLabelLine('EN', $this->label_en);
        }

        if ($parts === []) {
            return '';
        }

        return '<div class="note-label-full" style="white-space:normal;">'
            .implode('', $parts)
            .'</div>';
    }

    private function formatLabelLine(string $lang, string $content): string
    {
        return '<div class="note-label-line" style="display:block;margin-bottom:0.35rem;white-space:normal;">'
            .'<span class="note-label-lang" style="font-weight:600;">'.$lang.':</span> '
            .'<span class="note-label-content">'.$content.'</span>'
            .'</div>';
    }

    public function getLabelAttribute()
    {
        $labels = array_filter(
            [
                $this->plainTextFromRichLabel($this->label_fr),
                $this->plainTextFromRichLabel($this->label_en),
            ],
            fn ($label) => $label !== ''
        );

        return implode(' / ', $labels);
    }

    public function getLabelPlainAttribute(): string
    {
        return $this->label;
    }

    private function plainTextFromRichLabel(?string $value): string
    {
        return trim(strip_tags($value ?? ''));
    }

    private function isRichTextEmpty(?string $value): bool
    {
        return $this->plainTextFromRichLabel($value) === '';
    }

    public function getImageAttribute($value)
    {
        if (is_null($value)) {
            return null;
        }

        if (file_exists(public_path(self::PUBLIC_STORAGE.$value))) {
            return asset(self::PUBLIC_STORAGE.$value);
        }

        return asset(self::PUBLIC_STORAGE.self::DEFAULT_IMAGES);
    }

    public function getTitleAttribute($value)
    {
        return file_exists(public_path(self::PUBLIC_STORAGE.$value)) ? $this->type : trans('app.noimage');
    }
}
