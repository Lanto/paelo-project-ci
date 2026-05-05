<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployerDocument extends Model
{
    protected $table = 'employer_document';

    protected $fillable = [
        'doc_id',
        'employer_id',
        'date',
        'validity',
        'proof',
        'company_id',
        'etablissement_id',
        'is_approuved',
        'approved_by',
        'approvers',
        'creator_id',
        'is_notified'
    ];

    protected $casts = [
        'date' => 'date',
        'validity' => 'date',
        'is_approuved' => 'boolean',
        'is_notified' => 'boolean',
        'approvers' => 'array',
    ];

    /**
     * Get the document that owns the employer document.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(GeneralDocument::class, 'doc_id');
    }

    /**
     * Get the employer that owns the document.
     */
    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class, 'employer_id');
    }

    /**
     * Get the company that owns the document.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * Get the establishment that owns the document.
     */
    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    /**
     * Get the creator of the document.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Get the approver of the document.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
} 