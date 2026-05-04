<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AzureEmailDomain extends Model
{
    use HasFactory;

    protected $table = 'azure_email_domains';

    protected $fillable = [
        'company_id',
        'email_domain',
    ];

    /**
     * Get the company that owns this email domain
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
