<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class JobTrainingGroup extends Model
{
    use HasFactory;

    public const COMPETENCY_TYPE_ID = 'competency|0';

    protected $table = 'job_training_group';

    protected $fillable = [
        'prefix',
        'name',
        'description',
        'company_id',
        'contractor_assign',
    ];

    public function scopeVisibleToUser($query, $user)
    {
        $contractor_assign = [0, 1];
        if ($user && $user->role_user && $user->role_user->role && $user->role_user->role->id == 6) {
            $contractor_assign = [1];
        }

        return $query->whereIn('contractor_assign', $contractor_assign);
    }

    /**
     * Get the trainings
     * 
     * @return Training Object
     */
    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'job_training_selection', 'job_training_group_id', 'training_id');
    }

    /**
     * Compétences (cartes) liées à cet itinéraire par poste.
     */
    public function competencies()
    {
        return $this->belongsToMany(Competency::class, 'job_training_group_competency', 'job_training_group_id', 'competency_id')
            ->withTimestamps();
    }

    public function appendCompetenciesToCategories(array $vals_categories): array
    {
        if ($this->competencies->isEmpty() || isset($vals_categories[self::COMPETENCY_TYPE_ID])) {
            return $vals_categories;
        }

        $vals_categories[self::COMPETENCY_TYPE_ID] = [
            'name' => __('menus.competency_cards'),
            'vals' => $this->competencies->all(),
        ];

        return $vals_categories;
    }

    public static function competencyStateForUser(int $user_id, int $competency_id, ?Collection $user_competencies = null): array|false
    {
        $competency_user = $user_competencies
            ? $user_competencies->get($competency_id)
            : CompetencyUser::where('user_id', $user_id)->where('competency_id', $competency_id)->first();

        if (!$competency_user) {
            return false;
        }

        if ($competency_user->is_valid) {
            return ['color' => 'bg-success'];
        }

        return false;
    }

    public function fillCompetencyItineraryResults(
        array &$result_itinerary_job,
        int $user_id,
        ?Collection $user_competencies = null
    ): void {
        foreach ($this->competencies as $competency) {
            if (!isset($result_itinerary_job[$user_id][$this->id])) {
                $result_itinerary_job[$user_id][$this->id] = [];
            }
            $result_itinerary_job[$user_id][$this->id][self::COMPETENCY_TYPE_ID][$competency->id] =
                self::competencyStateForUser($user_id, $competency->id, $user_competencies);
        }
    }

    /**
     * Ajoute les cartes de compétences liées aux itinéraires assignés à l'utilisateur.
     */
    public static function mergeUserItineraryCompetencies(
        array &$result_job_training_groups,
        array &$result_itinerary_job,
        int $user_id,
        iterable $user_training_jobs,
        Collection $user_competencies_by_id
    ): void {
        foreach ($user_training_jobs as $user_training_job) {
            $job_training_group = $user_training_job->job_training_group;
            if (!$job_training_group || !$job_training_group->id) {
                continue;
            }
            $job_training_group_id = $job_training_group->id;

            if (!array_key_exists($job_training_group_id, $result_job_training_groups)) {
                $vals_categories = [];
                foreach ($job_training_group->trainings as $training) {
                    $type_id = $training->category_id . '|' . $training->platform_id;
                    $vals_categories[$type_id]['name'] = __('menus.' . $training->category->code) . ' | ' . $training->platform->type;
                    $vals_categories[$type_id]['vals'][] = $training;
                }
                $result_job_training_groups[$job_training_group_id] = [
                    'name' => $job_training_group->name,
                    'vals' => $vals_categories,
                ];
            }

            $result_job_training_groups[$job_training_group_id]['vals'] =
                $job_training_group->appendCompetenciesToCategories($result_job_training_groups[$job_training_group_id]['vals']);
            $job_training_group->fillCompetencyItineraryResults($result_itinerary_job, $user_id, $user_competencies_by_id);
        }
    }

    /**
     * Enrichit le tableau de bord et les exports itinerary-job (colonnes + états des cartes).
     */
    public static function enrichItineraryDashboard(
        array &$job_training_groups,
        array &$result_itinerary_job,
        iterable $user_ids
    ): void {
        if (empty($job_training_groups)) {
            return;
        }

        $groups = static::with('competencies')
            ->whereIn('id', array_keys($job_training_groups))
            ->get()
            ->keyBy('id');

        foreach ($job_training_groups as $group_id => &$group_data) {
            $group = $groups->get($group_id);
            if ($group) {
                $group_data['vals'] = $group->appendCompetenciesToCategories($group_data['vals'] ?? []);
            }
        }
        unset($group_data);

        $user_ids = is_array($user_ids) ? array_values($user_ids) : iterator_to_array($user_ids);
        if (empty($user_ids)) {
            return;
        }

        $competencies_by_user = CompetencyUser::whereIn('user_id', $user_ids)
            ->get()
            ->groupBy('user_id');

        $jobs_by_user = UserTrainingJob::whereIn('user_id', $user_ids)
            ->get()
            ->groupBy('user_id');

        foreach ($user_ids as $user_id) {
            $user_competencies = ($competencies_by_user->get($user_id) ?? collect())->keyBy('competency_id');
            foreach ($jobs_by_user->get($user_id) ?? [] as $user_training_job) {
                $group = $groups->get($user_training_job->job_training_group_id);
                if ($group && isset($job_training_groups[$user_training_job->job_training_group_id])) {
                    $group->fillCompetencyItineraryResults($result_itinerary_job, $user_id, $user_competencies);
                }
            }
        }
    }
}
