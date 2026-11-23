<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
        'expiry_notify_user_ids',
    ];

    protected $casts = [
        'expiry_notify_user_ids' => 'array',
    ];

    /**
     * True si l'entreprise réassigne automatiquement les formations en ligne et procédures expirées.
     */
    public function autoReassignsExpiredTrainings(): bool
    {
        return (int) $this->auto_reassign_training === 1;
    }

    /**
     * Identifiants des superformateurs / formateurs à prévenir si la réassignation auto est désactivée.
     */
    public function expiryNotifyUserIds(): array
    {
        $ids = $this->expiry_notify_user_ids;

        if (!is_array($ids)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $ids))));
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
        // $url = rtrim($company->api_url, '/') . '/Reporting/profiles';
        $url = 'https://allkem.nomadis.cloud/Reporting/profiles';
 
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
 
        $token = config('services.nomadis.token');
        if (empty($token)) {
            Log::error('Nomadis : NOMADIS_TOKEN non configuré');
            throw new \RuntimeException('NOMADIS_TOKEN non configuré dans le .env.');
        }
 
        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->connectTimeout(15)
                ->timeout(180) // la liste complète des profils peut être longue à générer
                ->get($url);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Nomadis : API injoignable ou délai dépassé', ['url' => $url, 'error' => $e->getMessage()]);
            throw new \RuntimeException('API Nomadis injoignable ou délai dépassé : ' . $e->getMessage(), 0, $e);
        }
 
        // Auparavant, une erreur (401 jeton expiré, 403, 500...) avec un corps vide
        // était silencieusement transformée en liste vide.
        if ($response->failed()) {
            Log::error('Nomadis : réponse en erreur', [
                'url' => $url,
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);
            $hint = in_array($response->status(), [401, 403]) ? ' (jeton NOMADIS_TOKEN invalide ou expiré)' : '';
            throw new \RuntimeException('API Nomadis : HTTP ' . $response->status() . $hint);
        }
 
        $body = $response->body();
        $decoded = json_decode($body, true);
        if ($body !== '' && !is_array($decoded)) {
            Log::error('Nomadis : réponse non JSON', ['url' => $url, 'body' => mb_substr($body, 0, 500)]);
            throw new \RuntimeException('API Nomadis : réponse invalide (JSON attendu).');
        }
 
        Log::info('Nomadis : profils récupérés', ['count' => is_array($decoded) ? count($decoded) : 0]);
 
        return $body === '' ? json_encode([]) : $body;
    }


}
