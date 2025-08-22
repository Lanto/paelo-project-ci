<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etablissement extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'etablissement';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'doc_id',
        'company_id',
        'is_valid'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'doc_id' => 'integer',
        'company_id' => 'integer',
        'is_valid' => 'boolean'
    ];

    /**
     * Get the company that owns the establishment.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the document associated with the establishment.
     */
    public function document()
    {
        return $this->belongsTo(GeneralDocument::class, 'doc_id');
    }
} 