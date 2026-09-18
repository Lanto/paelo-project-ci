<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Company extends Model
{
    use HasFactory;

    // Ajoutez cette ligne si la table n'est pas `companies`
    protected $table = 'companies';

    protected $fillable = [
        'name',
        'logo',
        'logo2',
        'license_type',
        'max_users',
        'interforce_api',
        'isovision_api',
        'api',
        'interforce_org_no',
        'task_video_restrict_fstforward',
        'task_video_reminder',
        'api_url',
        'display',
        'stripe_customer_id',
        'demand_require_team',
        'demand_require_division',
        'group_company_id',
        'apsm_code',
        'secret',
        'temporary_profil',
        'disabled',
        'approbation_process',
        'login_code',
        'is_parent_company',
        'meeting_tile_visible',
        'inspection_tile_visible',
        'auto_reassign_training',
    ];

    /**
     * True si l'entreprise réassigne automatiquement les formations en ligne et procédures expirées.
     */
    public function autoReassignsExpiredTrainings(): bool
    {
        return (int) $this->auto_reassign_training === 1;
    }

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('name', 'asc');
        });
    }
    
     /**
     * Get the company
     *
     * @return GroupsCompany Object
     */
    public function GroupsCompany(): HasOne
    {
        return $this->hasOne(GroupsCompany::class, 'id','group_company_id');
    }

    /**
     * Get the Azure SSO connection for this company
     *
     * @return AzureConnection Object
     */
    public function azureConnection(): HasOne
    {
        return $this->hasOne(AzureConnection::class, 'company_id', 'id');
    }

    /**
     * Get all email domains associated with this company's Azure SSO
     *
     * @return AzureEmailDomain Collection
     */
    public function azureEmailDomains(): HasMany
    {
        return $this->hasMany(AzureEmailDomain::class, 'company_id', 'id');
    }


    public static function sendNomadisAPIrequestUsersGet(array $params): string
    {
        $company = static::findOrFail(24);
 
        // $url = rtrim($company->api_url, '/') . '/Reporting/profiles';
        $url = 'https://allkem.nomadis.cloud/Reporting/profiles';
 
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
 
        $token = config('services.nomadis.token');
 
        $response = Http::withToken($token)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->get($url);
 
        if($response->body() == ""){
            return json_encode([]);
        } else {
            return $response->body();
        }
    }


}
