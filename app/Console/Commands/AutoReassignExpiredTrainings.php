<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\UserTraining;
use App\Models\UserTrainingQueue;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutoReassignExpiredTrainings extends Command
{
    protected $signature = 'app:auto-reassign-expired-trainings';
    protected $description = 'Réassigne automatiquement les formations en ligne et procédures expirées pour les entreprises qui l\'ont activé';

    public function handle()
    {
        $this->info('Réassignation automatique des formations en ligne et procédures expirées...');

        $companies = Company::where('auto_reassign_training', 1)
            ->where(function ($query) {
                $query->whereNull('disabled')->orWhere('disabled', 0);
            })
            ->get();

        if ($companies->isEmpty()) {
            $this->info('Aucune entreprise n\'a activé la réassignation automatique.');
            return 0;
        }

        $queuedCount = 0;
        $today = date('Y-m-d');

        foreach ($companies as $company) {
            $queuedCount += $this->reassignExpiredForCompany($company, $today);
        }

        if ($queuedCount > 0) {
            Artisan::call('training:queue-assign', ['priority' => 1]);
        }

        $this->info("Réassignation automatique terminée. {$queuedCount} formation(s) mise(s) en file.");

        return 0;
    }

    private function reassignExpiredForCompany(Company $company, string $today): int
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");

        $userTrainingIds = UserTraining::query()
            ->select('user_training.id')
            ->leftJoin('assigned_training', 'assigned_training.user_training_id', '=', 'user_training.id')
            ->leftJoin('training AS training_user', 'training_user.id', '=', 'user_training.training_id')
            ->leftJoin('training AS training_assigned', 'training_assigned.id', '=', 'assigned_training.training_id')
            ->leftJoin('users', 'users.id', '=', 'user_training.user_id')
            ->where('users.is_deleted', 0)
            ->where('users.status', '!=', 0)
            ->where(function ($query) use ($company) {
                $query->where('assigned_training.company_id', $company->id)
                    ->orWhere('user_training.company_id', $company->id);
            })
            ->whereNotNull('user_training.refresh_date')
            ->whereRaw('IFNULL(user_training.expired, 1) = 1')
            ->whereDate('user_training.refresh_date', '<=', Carbon::today())
            ->where(function ($query) {
                $query->where(function ($lms) {
                    $lms->where('training_user.category_id', 1)
                        ->where('training_user.platform_id', 1);
                })->orWhere(function ($procedure) {
                    $procedure->where('training_user.category_id', 2);
                })->orWhere(function ($lmsAssigned) {
                    $lmsAssigned->where('training_assigned.category_id', 1)
                        ->where('training_assigned.platform_id', 1);
                })->orWhere(function ($procedureAssigned) {
                    $procedureAssigned->where('training_assigned.category_id', 2);
                });
            })
            ->groupBy('user_training.id')
            ->pluck('user_training.id');

        if ($userTrainingIds->isEmpty()) {
            return 0;
        }

        $userTrainings = UserTraining::with(['user', 'training', 'assigned_trainings.training'])
            ->whereIn('id', $userTrainingIds)
            ->get();

        $queuedCount = 0;
        $processed = [];

        foreach ($userTrainings as $user_training) {
            $user = $user_training->user;
            $training = $this->resolveTraining($user_training);

            if (!$user || !$user->id || !$training || !$training->id) {
                continue;
            }

            if (!$this->isOnlineOrProcedure($training)) {
                continue;
            }

            $processKey = $user->id . '-' . $training->id;
            if (isset($processed[$processKey])) {
                continue;
            }
            $processed[$processKey] = true;

            $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                ->where('training_id', $training->id)
                ->where('priority', 1)
                ->where('completed', 0)
                ->first();

            if ($existing_assignment) {
                continue;
            }

            $alreadyInProgress = UserTraining::where('user_id', $user_training->user_id)
                ->where('training_id', $training->id)
                ->where('attestation', 0)
                ->where('certification', 0)
                ->exists();

            if ($alreadyInProgress) {
                continue;
            }

            $queue = new UserTrainingQueue();
            $queue->user_id = $user->id;
            $queue->category_id = $training->category_id;
            $queue->training_id = $training->id;
            $queue->date_start = $today;
            $queue->date_due = null;
            $queue->training_group_id = 0;
            $queue->job_training_group_id = 0;
            $queue->company_id = $company->id;
            $queue->priority = 1;
            $queue->completed = 0;
            $queue->reassign = 1;

            if (!$queue->save()) {
                continue;
            }

            $queuedCount++;

            UserTraining::where('user_id', $user_training->user_id)
                ->where(function ($query) use ($user_training, $training) {
                    $query->where('training_id', $training->id)
                        ->orWhere('id', $user_training->id);
                })
                ->update(['expired' => 0]);

            $this->info("File : user_id={$user->id}, training_id={$training->id}, company_id={$company->id}");
        }

        if ($queuedCount > 0) {
            Log::info("Réassignation automatique : {$queuedCount} formation(s) pour l'entreprise {$company->id} ({$company->name})");
        }

        return $queuedCount;
    }

    private function resolveTraining(UserTraining $user_training)
    {
        $training = $user_training->training;
        if ($training && $training->id) {
            return $training;
        }

        $assigned = $user_training->assigned_trainings->first();
        $assignedTraining = $assigned?->training;

        return ($assignedTraining && $assignedTraining->id) ? $assignedTraining : null;
    }

    /**
     * Formation en ligne LMS (category 1, platform 1) ou procédure (category 2).
     */
    private function isOnlineOrProcedure($training): bool
    {
        $categoryId = (int) $training->category_id;
        $platformId = (int) $training->platform_id;

        return ($categoryId === 1 && $platformId === 1) || $categoryId === 2;
    }
}
