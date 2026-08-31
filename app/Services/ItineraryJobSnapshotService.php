<?php

namespace App\Services;

use App\Models\AssignedTraining;
use App\Models\CompetencyUser;
use App\Models\ItineraryJobSnapshot;
use App\Models\JobTrainingGroup;
use App\Models\User;
use App\Models\UserTrainingJob;
use App\Models\WorkStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItineraryJobSnapshotService
{
    private const JOB_CHUNK = 100;
    private const INSERT_CHUNK = 500;

    /**
     * Recopie les assignations existantes (user_training_job + contenu des itinéraires)
     * dans itinerary_job_snapshot.
     *
     * @return array{companies: int, rows: int}
     */
    public function refresh(?int $company_id = null, ?callable $on_progress = null): array
    {
        set_time_limit(0);
        if ((int) ini_get('memory_limit') < 512) {
            ini_set('memory_limit', '512M');
        }

        $company_ids = $company_id
            ? collect([$company_id])
            : UserTrainingJob::query()->distinct()->pluck('company_id')->filter();

        $total_rows = 0;
        $snapshot_at = now();

        foreach ($company_ids as $cid) {
            $cid = (int) $cid;
            ItineraryJobSnapshot::query()->where('company_id', $cid)->delete();

            $job_query = UserTrainingJob::query()
                ->where('company_id', $cid)
                ->orderBy('id');

            $job_query->chunkById(self::JOB_CHUNK, function (Collection $jobs) use ($cid, $snapshot_at, &$total_rows, $on_progress) {
                $jobs = $jobs->sortByDesc('id')->unique(
                    fn (UserTrainingJob $job) => $job->user_id . ':' . $job->job_training_group_id
                )->values();
                $inserted = $this->refreshJobsChunk($cid, $jobs, $snapshot_at);
                $total_rows += $inserted;
                if ($on_progress) {
                    $on_progress($cid, $inserted, $total_rows);
                }
            });
        }

        return [
            'companies' => $company_ids->count(),
            'rows' => $total_rows,
        ];
    }

    private function refreshJobsChunk(int $company_id, Collection $jobs, Carbon $snapshot_at): int
    {
        $user_ids = $jobs->pluck('user_id')->unique()->values();
        $group_ids = $jobs->pluck('job_training_group_id')->unique()->values();

        $users = User::query()
            ->whereIn('id', $user_ids)
            ->where('is_deleted', 0)
            ->with([
                'company:id,name',
                'employer:id,name',
                'location:id,name',
                'work:id,name',
                'section:id,name',
                'Department:id,name',
                'subdepartment:id,name',
                'role_user.role:id,name',
                'team:id,name',
                'subjob:id,name',
                'employee_category:id,name',
                'place_of_birth:id,name',
                'job_family:id,name',
                'port_attach:id,port_name',
            ])
            ->get()
            ->keyBy('id');

        $supervisor_ids = $users->pluck('supervisor')
            ->flatMap(fn ($value) => array_filter(array_map('intval', explode(',', (string) $value))))
            ->unique()
            ->values();
        $supervisors = $supervisor_ids->isEmpty()
            ? collect()
            : User::query()->whereIn('id', $supervisor_ids)->get(['id', 'fname', 'lname', 'uid'])->keyBy('id');

        $groups = JobTrainingGroup::query()
            ->whereIn('id', $group_ids)
            ->with([
                'trainings:id,name,prefix,category_id,platform_id,result',
                'trainings.category:id,code,cat_name',
                'trainings.platform:id,type',
                'competencies:id,name,prefix',
            ])
            ->get()
            ->keyBy('id');

        $training_ids = $groups->flatMap(fn (JobTrainingGroup $group) => $group->trainings->pluck('id'))->unique()->values();
        $competency_ids = $groups->flatMap(fn (JobTrainingGroup $group) => $group->competencies->pluck('id'))->unique()->values();

        $assigned_map = $this->loadAssignedMap($user_ids, $training_ids);
        $progress_map = $this->buildProgressMap(
            $assigned_map->flatten(1)->pluck('user_training_id')->filter()->unique()->all()
        );

        $competencies_by_user = $competency_ids->isEmpty()
            ? collect()
            : CompetencyUser::query()
                ->whereIn('user_id', $user_ids)
                ->whereIn('competency_id', $competency_ids)
                ->get()
                ->groupBy('user_id')
                ->map(fn (Collection $rows) => $rows->keyBy('competency_id'));

        $work_statuses = $this->workStatusesForCompany($company_id);

        $rows = [];
        $inserted = 0;
        $now = now();

        foreach ($jobs as $job) {
            $user = $users->get($job->user_id);
            $group = $groups->get($job->job_training_group_id);
            if (!$user || !$group) {
                continue;
            }

            $user_payload = $this->userPayload($user, $supervisors, $work_statuses);
            $itinerary_payload = [
                'company_id' => $company_id,
                'user_id' => $user->id,
                'job_training_group_id' => $group->id,
                'user_training_job_id' => $job->id,
                'itinerary_prefix' => $group->prefix,
                'itinerary_name' => $group->name,
                'itinerary_description' => $group->description,
                'itinerary_assigned_at' => $this->date($job->date),
                'itinerary_completed' => (int) ($job->completed ?? 0),
                'snapshot_at' => $snapshot_at,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $seen_trainings = [];
            foreach ($group->trainings as $training) {
                if (isset($seen_trainings[$training->id])) {
                    continue;
                }
                $seen_trainings[$training->id] = true;

                $assigned = $this->pickAssigned($assigned_map, $user->id, $training->id, $group->id);
                $rows[] = array_merge($user_payload, $itinerary_payload, $this->trainingPayload($training, $assigned, $progress_map));
            }

            $user_competencies = $competencies_by_user->get($user->id, collect());
            $seen_competencies = [];
            foreach ($group->competencies as $competency) {
                if (isset($seen_competencies[$competency->id])) {
                    continue;
                }
                $seen_competencies[$competency->id] = true;

                $rows[] = array_merge(
                    $user_payload,
                    $itinerary_payload,
                    $this->competencyPayload($competency, $user_competencies->get($competency->id))
                );
            }

            if (count($rows) >= self::INSERT_CHUNK) {
                $inserted += $this->insertRows($rows);
                $rows = [];
            }
        }

        if ($rows) {
            $inserted += $this->insertRows($rows);
        }

        return $inserted;
    }

    private function insertRows(array $rows): int
    {
        DB::table('itinerary_job_snapshot')->upsert(
            $rows,
            ['company_id', 'user_id', 'job_training_group_id', 'item_type', 'item_id']
        );

        return count($rows);
    }

    private function loadAssignedMap(Collection $user_ids, Collection $training_ids): Collection
    {
        if ($user_ids->isEmpty() || $training_ids->isEmpty()) {
            return collect();
        }

        return AssignedTraining::query()
            ->whereIn('user_id', $user_ids)
            ->whereIn('training_id', $training_ids)
            ->with(['user_training:id,attestation,attest_date,certification,cert_date,training_id'])
            ->orderByDesc('id')
            ->get()
            ->groupBy(fn (AssignedTraining $row) => $row->user_id . ':' . $row->training_id);
    }

    private function pickAssigned(Collection $assigned_map, int $user_id, int $training_id, int $group_id): ?AssignedTraining
    {
        $candidates = $assigned_map->get($user_id . ':' . $training_id, collect());
        if ($candidates->isEmpty()) {
            return null;
        }

        return $candidates->firstWhere('job_training_group_id', $group_id) ?: $candidates->first();
    }

    private function buildProgressMap(array $user_training_ids): array
    {
        $user_training_ids = array_values(array_filter(array_unique($user_training_ids)));
        if (!$user_training_ids) {
            return [];
        }

        $rows = DB::table('track_record')
            ->selectRaw('
                user_training_id,
                COUNT(*) AS total,
                SUM(CASE WHEN answer_points IS NOT NULL AND answer_points != -1 THEN 1
                         WHEN trainee != 0 AND trainee IS NOT NULL THEN 1
                         ELSE 0 END) AS completed
            ')
            ->whereIn('user_training_id', $user_training_ids)
            ->groupBy('user_training_id')
            ->get()
            ->keyBy('user_training_id');

        $scores = DB::table('user_training_modules')
            ->selectRaw('user_training_id, AVG(CASE WHEN score > 0 THEN score ELSE 0 END) AS avg_score')
            ->whereIn('user_training_id', $user_training_ids)
            ->where('type', 'Exam')
            ->groupBy('user_training_id')
            ->get()
            ->keyBy('user_training_id');

        $map = [];
        foreach ($user_training_ids as $ut_id) {
            $row = $rows->get($ut_id);
            $score = $scores->get($ut_id);
            $avg_score = $score ? (float) $score->avg_score : 100;

            if ($avg_score < 80 && $score) {
                $map[$ut_id] = 0;
                continue;
            }
            if (!$row || (int) $row->total === 0) {
                $map[$ut_id] = 0;
                continue;
            }

            $map[$ut_id] = (int) round(($row->completed / $row->total) * 100);
        }

        return $map;
    }

    private function trainingPayload($training, ?AssignedTraining $assigned, array $progress_map): array
    {
        $category = $training->category;
        $platform = $training->platform;
        $type_id = $training->category_id . '|' . $training->platform_id;

        $ut = $assigned?->user_training;
        $ut_id = $assigned?->user_training_id;
        $percent = null;
        $color = 'bg-light';
        $is_assigned = 0;

        if ($assigned) {
            $is_assigned = 1;
            $percent = $ut_id ? ($progress_map[$ut_id] ?? 0) : 0;

            if ($ut_id && $ut) {
                $tr_result = $training->result ?? null;
                if ($tr_result == 1 && $ut->attestation && $ut->attest_date) {
                    $percent = 100;
                } elseif ($tr_result == 2 && $ut->certification && $ut->cert_date) {
                    $percent = 100;
                } elseif (($ut->attestation && $ut->attest_date) || ($ut->certification && $ut->cert_date)) {
                    $percent = 100;
                }
            }

            $color = $this->progressColor((int) $percent);
        }

        return [
            'item_type' => ItineraryJobSnapshot::ITEM_TYPE_TRAINING,
            'item_id' => $training->id,
            'assigned_training_id' => $assigned?->id,
            'user_training_id' => $ut_id,
            'item_prefix' => $training->prefix,
            'item_name' => $training->name,
            'category_id' => $training->category_id,
            'category_name' => $category->code
                ? (__('menus.' . $category->code) . ($platform?->type ? ' | ' . $platform->type : ''))
                : ($category->cat_name ?? null),
            'platform_id' => $training->platform_id,
            'platform_name' => $platform?->type,
            'type_id' => $type_id,
            'progress_percent' => $percent,
            'progress_color' => $color,
            'is_assigned' => $is_assigned,
            'is_valid' => null,
            'assigned_date' => $this->date($assigned?->start_date),
            'due_date' => $this->date($assigned?->due_date),
            'completion_date' => $this->date($assigned?->getAttribute('completion_date')),
            'refresh_date' => $this->date($assigned?->refresh_date),
        ];
    }

    private function competencyPayload($competency, $competency_user): array
    {
        $is_valid = $competency_user ? (bool) $competency_user->is_valid : false;

        return [
            'item_type' => ItineraryJobSnapshot::ITEM_TYPE_COMPETENCY,
            'item_id' => $competency->id,
            'assigned_training_id' => null,
            'user_training_id' => null,
            'item_prefix' => $competency->prefix,
            'item_name' => $competency->name,
            'category_id' => null,
            'category_name' => __('menus.competency_cards'),
            'platform_id' => null,
            'platform_name' => null,
            'type_id' => JobTrainingGroup::COMPETENCY_TYPE_ID,
            'progress_percent' => null,
            'progress_color' => $is_valid ? 'bg-success' : 'bg-light',
            'is_assigned' => $competency_user ? 1 : 0,
            'is_valid' => $competency_user ? (int) $is_valid : null,
            'assigned_date' => $this->date($competency_user?->date),
            'due_date' => null,
            'completion_date' => null,
            'refresh_date' => null,
        ];
    }

    private function userPayload(User $user, Collection $supervisors, Collection $work_statuses): array
    {
        $supervisor_ids = array_values(array_filter(array_map('intval', explode(',', (string) $user->supervisor))));
        $supervisor_names = collect($supervisor_ids)
            ->map(function (int $id) use ($supervisors) {
                $supervisor = $supervisors->get($id);
                if (!$supervisor) {
                    return null;
                }

                return trim($supervisor->lname . ' ' . $supervisor->fname);
            })
            ->filter()
            ->implode(';');

        $job_status_name = $work_statuses->get($user->job_status)?->name;

        return [
            'uid' => $user->uid,
            'lname' => $user->lname,
            'fname' => $user->fname,
            'username' => $user->username,
            'person_id' => $user->person_id,
            'email' => $user->email,
            'email2' => $user->email2,
            'user_status' => $user->status,
            'user_status_label' => User::statusLabel((int) $user->status),
            'role_id' => $user->role_user->role_id ?: null,
            'role_name' => $user->role_user->role->name ?: null,
            'department_id' => $user->department_id,
            'department_name' => $user->Department->name ?: null,
            'subdepartment_id' => $user->subdepartment_id,
            'subdepartment_name' => $user->subdepartment->name ?: null,
            'employer_id' => $user->employer_id,
            'employer_name' => $user->employer->name ?: null,
            'location_id' => $user->location_id,
            'location_name' => $user->location->name ?: null,
            'team_id' => $user->team_id,
            'team_name' => $user->team->name ?: null,
            'employe_category_id' => $user->employe_category_id,
            'employe_category_name' => $user->employee_category->name ?: null,
            'section_id' => $user->section_id,
            'section_name' => $user->section->name ?: null,
            'work_id' => $user->work_id,
            'work_name' => $user->work->name ?: null,
            'subjob_id' => $user->subjob_id,
            'subjob_name' => $user->subjob->name ?: null,
            'job_family_id' => $user->job_family_id,
            'job_family_name' => $user->job_family->name ?: null,
            'place_of_birth_id' => $user->place_of_birth_id,
            'place_of_birth_name' => $user->place_of_birth->name ?: null,
            'job_status' => $user->job_status,
            'job_status_name' => $job_status_name,
            'supervisor_ids' => $user->supervisor,
            'supervisor_names' => $supervisor_names ?: null,
            'sex' => $user->sex,
            'minority' => $user->minority === null ? null : (int) $user->minority,
            'is_procedure_resp' => $user->is_procedure_resp === null ? null : (int) $user->is_procedure_resp,
            'is_lockout_resp' => $user->is_lockout_resp === null ? null : (int) $user->is_lockout_resp,
            'lang' => $user->lang,
            'datestart' => $this->date($user->datestart),
            'datestop' => $this->date($user->datestop),
            'dateofbirth' => $this->date($user->dateofbirth),
            'seniority_date' => $this->date($user->seniority_date),
            'nas' => $user->nas,
            'port_attach_id' => $user->port_attach_id,
            'port_attach_name' => $user->port_attach->port_name ?: null,
        ];
    }

    private function workStatusesForCompany(int $company_id): Collection
    {
        $statuses = WorkStatus::withoutGlobalScopes()
            ->where('company_id', $company_id)
            ->get()
            ->keyBy('id');

        if ($statuses->isEmpty()) {
            $statuses = WorkStatus::withoutGlobalScopes()
                ->where('company_id', 1)
                ->get()
                ->keyBy('id');
        }

        return $statuses;
    }

    private function progressColor(int $percent): string
    {
        if ($percent === 0) {
            return 'bg-danger';
        }
        if ($percent === 100) {
            return 'bg-success';
        }

        return 'bg-warning';
    }

    private function date(mixed $value): ?string
    {
        if ($value === null || $value === '' || $value === '0000-00-00') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}
