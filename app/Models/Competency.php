<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class Competency extends Model
{
    use HasFactory;

    protected $table = 'competency';

    protected $fillable = [
        'name',
        'prefix',
        'company_id',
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
     * Training service
     */
    public function TrainingService()
    {
        return $this->belongsTo(TrainingService::class);
    }

    /**
     * Itinéraires par poste auxquels cette compétence est rattachée.
     */
    public function jobTrainingGroups()
    {
        return $this->belongsToMany(JobTrainingGroup::class, 'job_training_group_competency', 'competency_id', 'job_training_group_id')
            ->withTimestamps();
    }

    public static function uniqueNameRule(int $companyId, ?int $ignoreId = null): Unique
    {
        $rule = Rule::unique('competency', 'name')
            ->where(fn ($query) => $query->where('company_id', $companyId));

        if ($ignoreId !== null) {
            $rule->ignore($ignoreId);
        }

        return $rule;
    }

    public static function uniquePrefixRule(int $companyId, ?int $ignoreId = null): Unique
    {
        $rule = Rule::unique('competency', 'prefix')
            ->where(fn ($query) => $query->where('company_id', $companyId));

        if ($ignoreId !== null) {
            $rule->ignore($ignoreId);
        }

        return $rule;
    }

    public static function validationMessages(): array
    {
        return [
            'name.unique' => __('users.competency_name_already_taken'),
            'prefix.unique' => __('users.competency_prefix_already_taken'),
            'competency_name.unique' => __('users.competency_name_already_taken'),
        ];
    }
}
