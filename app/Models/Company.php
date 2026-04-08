<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;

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
        'inspection_tile_visible'
    ];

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
    
}
