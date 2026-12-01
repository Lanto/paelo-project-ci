<?php

namespace App\Services;

use App\Http\Controllers\User\TrackRecordController;
use App\Models\TrackRecord;
use App\Models\Training;
use App\Models\UserTraining;
use App\Models\UserTrainingModule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Propage les modules et tâches d'une formation / procédure vers les assignations existantes.
 *
 * Pour chaque user_training de la formation, crée uniquement ce qui manque :
 *   - user_training_modules  (un par module de la formation)
 *   - track_record           (un par tâche de la formation)
 * L'opération est idempotente : relancée plusieurs fois, elle ne crée aucun doublon.
 */
class TrainingSyncService
{
    /**
     * @return int nombre de track_record créés
     */
    public static function syncUserTrainings(Training $training): int
    {
        $modules = $training->modules()->with('tasks')->get();
        if ($modules->isEmpty()) {
            return 0;
        }

        $created = 0;

        // training_id appartient déjà à une seule compagnie : même périmètre que l'ancien code de enable()
        UserTraining::where('training_id', $training->id)
            ->chunkById(200, function ($user_trainings) use ($modules, &$created) {
                foreach ($user_trainings as $user_training) {
                    $created += self::syncOne($user_training, $modules);
                }
            });

        if ($created) {
            Log::info('Synchronisation des assignations', ['training_id' => $training->id, 'track_records_crees' => $created]);
        }

        return $created;
    }

    private static function syncOne(UserTraining $user_training, $modules): int
    {
        // Calculé pour CHAQUE assignation (l'ancien code partageait la liste entre utilisateurs)
        $existing_tasks = TrackRecord::where('user_training_id', $user_training->id)->pluck('task_id')->flip();
        $existing_modules = UserTrainingModule::where('user_training_id', $user_training->id)->pluck('module_id')->flip();

        $created = 0;

        DB::transaction(function () use ($user_training, $modules, $existing_tasks, $existing_modules, &$created) {
            foreach ($modules as $module) {
                if (!isset($existing_modules[$module->id])) {
                    UserTrainingModule::create([
                        'user_training_id' => $user_training->id,
                        'module_id' => $module->id,
                        'type' => $module->type,
                        'score' => -1,
                    ]);
                }

                foreach ($module->tasks as $task) {
                    if (!isset($existing_tasks[$task->id])) {
                        TrackRecordController::create_track_record($user_training, $module, $task);
                        $created++;
                    }
                }
            }

            // Comportement existant : une assignation non terminée redevient active
            if ($user_training->progress != 100 && !$user_training->active) {
                $user_training->active = 1;
                $user_training->save();
            }
        });

        return $created;
    }
}
