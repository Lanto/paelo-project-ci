<?php

namespace App\Console\Commands;

use App\Jobs\TrainingExpiryTrainerReminderJob;
use App\Models\Company;
use App\Models\User;
use App\Models\UserTraining;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotifyTrainersExpiringTrainings extends Command
{
    protected $signature = 'app:notify-trainers-expiring-trainings';
    protected $description = 'Préviens les superformateurs et formateurs 1 mois et 1 jour avant l\'expiration (réassignation auto désactivée)';

    public function handle()
    {
        $this->info('Notification des formateurs pour les formations bientôt expirées...');

        $companies = Company::where(function ($query) {
                $query->where('auto_reassign_training', 0)->orWhereNull('auto_reassign_training');
            })
            ->where(function ($query) {
                $query->whereNull('disabled')->orWhere('disabled', 0);
            })
            ->get()
            ->filter(function (Company $company) {
                return count($company->expiryNotifyUserIds()) > 0;
            });

        if ($companies->isEmpty()) {
            $this->info('Aucune entreprise en mode manuel avec des destinataires configurés.');
            return 0;
        }

        $sent = 0;
        foreach ($companies as $company) {
            $sent += $this->notifyCompany($company, 'month', Carbon::today()->addMonth(), 'trainer_expiry_notify_30');
            $sent += $this->notifyCompany($company, 'day', Carbon::today()->addDay(), 'trainer_expiry_notify_1');
        }

        $this->info("Notifications envoyées : {$sent} e-mail(s).");

        return 0;
    }

    private function notifyCompany(Company $company, string $horizon, Carbon $targetDate, string $flagColumn): int
    {
        if (!in_array($flagColumn, ['trainer_expiry_notify_30', 'trainer_expiry_notify_1'], true)) {
            return 0;
        }
        $trainerIds = $company->expiryNotifyUserIds();
        $trainers = User::whereIn('id', $trainerIds)
            ->where('is_deleted', 0)
            ->get()
            ->filter(function (User $user) {
                return !$user->isInactive();
            });

        if ($trainers->isEmpty()) {
            return 0;
        }

        $userTrainings = $this->expiringUserTrainings($company, $targetDate, $flagColumn);
        if ($userTrainings->isEmpty()) {
            return 0;
        }

        $items = $userTrainings->map(function (UserTraining $userTraining) {
            $trainee = $userTraining->user;
            $training = $this->resolveTraining($userTraining);

            return [
                'trainee' => $trainee && $trainee->id ? $trainee->full_name : trim($userTraining->fname . ' ' . $userTraining->lname),
                'training' => $training && $training->id ? $training->name : ($userTraining->name ?: ''),
                'refresh_date' => $userTraining->refresh_date,
            ];
        })->filter(function (array $item) {
            return $item['training'] !== '';
        })->values();

        if ($items->isEmpty()) {
            return 0;
        }

        $sent = 0;
        foreach ($trainers as $trainer) {
            dispatch(new TrainingExpiryTrainerReminderJob($trainer, $items, $horizon));
            $sent++;
            $this->info("E-mail {$horizon} : trainer_id={$trainer->id}, company_id={$company->id}, items={$items->count()}");
        }

        UserTraining::whereIn('id', $userTrainings->pluck('id'))->update([$flagColumn => 1]);

        Log::info("Rappel expiration ({$horizon}) : {$items->count()} formation(s) pour l'entreprise {$company->id}", [
            'trainers' => $trainers->pluck('id')->all(),
        ]);

        return $sent;
    }

    private function expiringUserTrainings(Company $company, Carbon $targetDate, string $flagColumn)
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");

        $ids = UserTraining::query()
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
            ->whereRaw('IFNULL(user_training.' . $flagColumn . ', 0) = 0')
            ->whereDate('user_training.refresh_date', '=', $targetDate->toDateString())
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

        if ($ids->isEmpty()) {
            return collect();
        }

        return UserTraining::with(['user', 'training', 'assigned_trainings.training'])
            ->whereIn('id', $ids)
            ->get()
            ->filter(function (UserTraining $userTraining) {
                $training = $this->resolveTraining($userTraining);
                if (!$training || !$training->id || !$this->isOnlineOrProcedure($training)) {
                    return false;
                }

                $alreadyInProgress = UserTraining::where('user_id', $userTraining->user_id)
                    ->where('training_id', $training->id)
                    ->where('attestation', 0)
                    ->where('certification', 0)
                    ->exists();

                return !$alreadyInProgress;
            })
            ->values();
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

    private function isOnlineOrProcedure($training): bool
    {
        $categoryId = (int) $training->category_id;
        $platformId = (int) $training->platform_id;

        return ($categoryId === 1 && $platformId === 1) || $categoryId === 2;
    }
}
