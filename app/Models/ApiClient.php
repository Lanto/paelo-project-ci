<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApiClient extends Model
{
    use HasFactory;

    protected $table = 'api_clients';
    
    protected $fillable = [
        'company_id',
        'client_id',
        'client_secret',
        'scopes',
    ];

    protected $hidden = ['client_secret'];

    protected $casts = [
        'scopes' => 'array',
    ];

    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }
}
