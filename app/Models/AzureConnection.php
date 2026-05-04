<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AzureConnection extends Model
{
    use HasFactory;

    protected $table = 'azure_connections';

    protected $fillable = [
        'company_id',
        'client_id',
        'client_secret',
        'tenant_id',
        'redirect_uri',
        'enabled',
    ];

    protected $hidden = [
        'client_secret', // Never expose secret in API responses
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    /**
     * Get the company that owns this Azure connection
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get email domains associated with this Azure connection
     */
    public function emailDomains()
    {
        return $this->company->azureEmailDomains();
    }
}
