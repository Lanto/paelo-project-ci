<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;


class CompetencyCard extends Model

{
    use HasFactory;

    protected $table = 'competency_cards';
    protected $fillable = [

        'competency_name',

        'training_service',

        'curriculum',

        'approved',

        'company_id',

        'approved_by',

        'approvers',

        'created_by',

    ];

    protected $casts = [
        'approved' => 'boolean',
        'approvers' => 'array',
    ];


    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('competency_name', 'asc');
        });
    }

    public function user()
    {
         return $this->belongsTo(User::class);
    }
 
    /* @return Company Object
    */
   public function company(): HasOne
   {
       return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
   }
    /* @return Company Object
    */
   public function competency()
     {
         return $this->belongsTo(Competency::class);
     }
 
     public function service()
     {
         return $this->belongsTo(TrainingService::class);
     }

    public function isPending(): bool
    {
        return (int) $this->approved === 0;
    }

    /**
     * IDs des utilisateurs désignés comme approbateurs.
     */
    public function getApproverIds(): array
    {
        $approvers = $this->approvers;

        if (is_string($approvers)) {
            $trimmed = trim($approvers);
            if (str_starts_with($trimmed, '[') || str_starts_with($trimmed, '{')) {
                $decoded = json_decode($trimmed, true);
                $approvers = is_array($decoded) ? $decoded : [];
            } else {
                $approvers = array_filter(array_map('trim', explode(',', $trimmed)));
            }
        }

        if (!is_array($approvers)) {
            $approvers = [];
        }

        $ids = [];
        foreach ($approvers as $approverId) {
            if (is_numeric($approverId)) {
                $ids[] = (int) $approverId;
            }
        }

        if (!empty($ids)) {
            return array_values(array_unique($ids));
        }

        // Anciennes demandes en attente sans champ approvers rempli.
        if ($this->isPending() && $this->approved_by) {
            return [(int) $this->approved_by];
        }

        return [];
    }

    /**
     * Rôles autorisés à approuver ou refuser une demande en attente.
     */
    public static function approverRoleIds(): array
    {
        return [Role::SUPER_TRAINER_ROLE_ID, 5];
    }

    public function userCanApprove(?int $userId = null): bool
    {
        if (!$this->isPending()) {
            return false;
        }

        $userId = (int) ($userId ?? auth()->id());

        return User::where('id', $userId)
            ->where('company_id', $this->company_id)
            ->whereHas('roles', function ($query) {
                $query->whereIn('role_id', self::approverRoleIds());
            })
            ->exists();
    }

}
