<?php

namespace App\Services;

use App\Jobs\BookletAttestorCompletedNotificationJob;
use App\Jobs\BookletInstructorCompletedNotificationJob;
use App\Jobs\BookletTraineeCompletedNotificationJob;
use App\Models\AssignedTraining;
use App\Models\TrackRecord;
use App\Models\UserTraining;
use Illuminate\Support\Facades\Log;

class BookletNotificationService
{
    public static function isBooklet(UserTraining $userTraining): bool
    {
        $categoryId = (int) ($userTraining->category_id ?? $userTraining->training->category_id ?? 0);

        return $categoryId === 3;
    }

    public static function isBookletCompletedByTrainee(UserTraining $userTraining): bool
    {
        if (!self::isBooklet($userTraining)) {
            return false;
        }

        $total = TrackRecord::where('user_training_id', $userTraining->id)->count();
        if ($total === 0) {
            return false;
        }

        $completed = TrackRecord::where('user_training_id', $userTraining->id)
            ->where('trainee', 3)
            ->count();

        return $completed === $total;
    }

    public static function isBookletCompletedByInstructor(UserTraining $userTraining): bool
    {
        if (!self::isBooklet($userTraining)) {
            return false;
        }

        $total = TrackRecord::where('user_training_id', $userTraining->id)->count();
        if ($total === 0) {
            return false;
        }

        $completed = TrackRecord::where('user_training_id', $userTraining->id)
            ->where('instructor', 1)
            ->count();

        return $completed === $total;
    }

    public static function notifyInstructorsTraineeCompleted(UserTraining $userTraining): void
    {
        if (!self::isBooklet($userTraining) || !self::isBookletCompletedByTrainee($userTraining)) {
            return;
        }

        BookletTraineeCompletedNotificationJob::dispatchSync($userTraining);
    }

    public static function notifySupervisorsInstructorCompleted(UserTraining $userTraining): void
    {
        if (!self::isBooklet($userTraining) || !self::isBookletCompletedByInstructor($userTraining)) {
            return;
        }

        BookletInstructorCompletedNotificationJob::dispatchSync($userTraining);
    }

    /**
     * Dernière tâche non encore confirmée par le superviseur (indépendamment de l'ordre).
     */
    public static function isLastUnconfirmedSupervisorTask(TrackRecord $trackRecord): bool
    {
        if ((int) $trackRecord->supervisor === 1) {
            return false;
        }

        $remainingUnconfirmed = TrackRecord::where('user_training_id', $trackRecord->user_training_id)
            ->where('supervisor', '!=', 1)
            ->count();

        return $remainingUnconfirmed === 1;
    }

    public static function requiresTrainerSelectionForSupervisor(TrackRecord $trackRecord): bool
    {
        return self::isBooklet($trackRecord->user_training)
            && self::isLastUnconfirmedSupervisorTask($trackRecord);
    }

    /**
     * Valider tout un module compléterait toutes les confirmations superviseur restantes.
     */
    public static function requiresTrainerSelectionForSupervisorModule(UserTraining $userTraining, int $moduleId): bool
    {
        if (!self::isBooklet($userTraining)) {
            return false;
        }

        $unconfirmedInBooklet = TrackRecord::where('user_training_id', $userTraining->id)
            ->where('supervisor', '!=', 1)
            ->count();

        if ($unconfirmedInBooklet === 0) {
            return false;
        }

        $unconfirmedInModule = TrackRecord::where('user_training_id', $userTraining->id)
            ->where('module_id', $moduleId)
            ->where('supervisor', '!=', 1)
            ->count();

        return $unconfirmedInModule > 0 && $unconfirmedInModule === $unconfirmedInBooklet;
    }

    public static function isBookletCompletedBySupervisor(UserTraining $userTraining): bool
    {
        if (!self::isBooklet($userTraining)) {
            return false;
        }

        $total = TrackRecord::where('user_training_id', $userTraining->id)->count();
        if ($total === 0) {
            return false;
        }

        $completed = TrackRecord::where('user_training_id', $userTraining->id)
            ->where('supervisor', 1)
            ->count();

        return $completed === $total;
    }

    public static function isBookletFullyCompleted(UserTraining $userTraining): bool
    {
        return self::isBookletCompletedByTrainee($userTraining)
            && self::isBookletCompletedByInstructor($userTraining)
            && self::isBookletCompletedBySupervisor($userTraining);
    }

    public static function saveAttestorTrainer(UserTraining $userTraining, int $trainerId): void
    {
        $userTraining->booklet_attestor_trainer_id = $trainerId;
        $userTraining->save();

        AssignedTraining::where('user_training_id', $userTraining->id)
            ->update(['trainer_id' => $trainerId]);
    }

    public static function resolveAttestorTrainerId(UserTraining $userTraining): int
    {
        $trainerId = (int) ($userTraining->booklet_attestor_trainer_id ?? 0);
        if ($trainerId > 0) {
            return $trainerId;
        }

        $assignedTraining = AssignedTraining::where('user_training_id', $userTraining->id)->first();

        return (int) ($assignedTraining?->trainer_id ?? 0);
    }

    public static function notifyAttestorIfJustFullyCompleted(UserTraining $userTraining, bool $wasFullyCompleted): void
    {
        if ($wasFullyCompleted) {
            return;
        }

        self::notifyAttestorBookletCompleted($userTraining->fresh());
    }

    public static function notifyAttestorBookletCompleted(UserTraining $userTraining): void
    {
        $userTraining->loadMissing(['training', 'user']);

        if (!self::isBooklet($userTraining)) {
            return;
        }

        if (!self::isBookletFullyCompleted($userTraining)) {
            Log::info('Notification attesteur carnet ignorée : carnet non complété à 100%', [
                'user_training_id' => $userTraining->id,
                'trainee' => self::isBookletCompletedByTrainee($userTraining),
                'instructor' => self::isBookletCompletedByInstructor($userTraining),
                'supervisor' => self::isBookletCompletedBySupervisor($userTraining),
            ]);

            return;
        }

        $trainerId = self::resolveAttestorTrainerId($userTraining);
        if ($trainerId <= 0) {
            Log::warning('Notification attesteur carnet ignorée : aucun formateur attesteur', [
                'user_training_id' => $userTraining->id,
            ]);

            return;
        }

        BookletAttestorCompletedNotificationJob::dispatchSync($userTraining, $trainerId);
    }
}
