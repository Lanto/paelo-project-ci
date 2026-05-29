<?php

namespace App\Console\Commands;

use App\Http\Controllers\AppController;
use Illuminate\Console\Command;
use App\Models\UserTrainingQueue;
use App\Models\UserTraining;
use App\Models\Training;
use App\Models\Category;
use App\Models\Trainer;
use App\Models\User;
use App\Models\JobTrainingGroup;
use App\Models\TrainingGroup;
use App\Models\UserTrainingJob;
use App\Models\UserTrainingGroup as UserTrainingGroupModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\UserTrainingModule;
use App\Models\AssignedTraining;
use App\Models\Activity;
use App\Http\Controllers\User\TrackRecordController;
use App\Models\Form;
use App\Models\UserForm;
use App\Models\Report;
use App\Models\UserReport;
use App\Models\UserReportTask;

class AssignQueuedTrainings extends Command
{
    protected $signature = 'training:queue-assign {priority=2}';
    protected $description = 'Assigne toutes les formations en attente dans la file user_training_queue';

    public function handle()
    {
        $priority = $this->argument('priority');
        $today = date('Y-m-d');
        while ($queue = UserTrainingQueue::where('priority', $priority)
            ->where('date_start', '<=', $today)
            ->orderBy('id', 'asc')
            ->first()) {

            DB::beginTransaction();
            try {
                $user = User::find($queue->user_id);
                $category = Category::find($queue->category_id);
                
                // Définir les catégories de formulaires et reports
                $form_category_ids = [7, 9];
                $report_category_ids = [8];
                $is_form_category = in_array($queue->category_id, $form_category_ids);
                $is_report_category = in_array($queue->category_id, $report_category_ids);
                
                if ($is_form_category) {
                    // Pour les formulaires, training_id contient l'ID du formulaire
                    $form = Form::find($queue->training_id);
                    if (!$form) {
                        Log::error('Formulaire non trouvé dans la queue', [
                            'queue_id' => $queue->id,
                            'training_id' => $queue->training_id,
                            'category_id' => $queue->category_id
                        ]);
                        $queue->delete();
                        DB::commit();
                        continue;
                    }
                } elseif ($is_report_category) {
                    // Pour les reports, training_id contient l'ID du report
                    $report = Report::find($queue->training_id);
                    if (!$report) {
                        Log::error('Report non trouvé dans la queue', [
                            'queue_id' => $queue->id,
                            'training_id' => $queue->training_id,
                            'category_id' => $queue->category_id
                        ]);
                        $queue->delete();
                        DB::commit();
                        continue;
                    }
                } else {
                    // Pour les formations, training_id contient l'ID de la formation
                    $training = Training::find($queue->training_id);
                    if (!$training) {
                        Log::error('Formation non trouvée dans la queue', [
                            'queue_id' => $queue->id,
                            'training_id' => $queue->training_id,
                            'category_id' => $queue->category_id
                        ]);
                        $queue->delete();
                        DB::commit();
                        continue;
                    }
                }


                // Vérification des groupes d'itinéraires de travail (uniquement pour les formations)
                if ($queue->job_training_group_id && !$is_form_category && !$is_report_category) {
                    Log::info('Vérification groupe d\'itinéraire de travail', [
                        'queue_id' => $queue->id,
                        'job_training_group_id' => $queue->job_training_group_id,
                        'user_id' => $queue->user_id,
                        'training_id' => $queue->training_id
                    ]);

                    $jobGroup = JobTrainingGroup::find($queue->job_training_group_id);
                    
                    if (!$jobGroup) {
                        Log::warning('Groupe d\'itinéraire de travail non trouvé', [
                            'job_training_group_id' => $queue->job_training_group_id,
                            'queue_id' => $queue->id
                        ]);
                    } else {
                        Log::info('Groupe d\'itinéraire de travail trouvé', [
                            'job_group_id' => $jobGroup->id,
                            'job_group_name' => $jobGroup->name,
                            'queue_id' => $queue->id
                        ]);

                        $existingUserTrainingJob = UserTrainingJob::where('user_id', $queue->user_id)
                            ->where('job_training_group_id', $queue->job_training_group_id)
                            ->first();

                        if ($existingUserTrainingJob) {
                            Log::info('UserTrainingJob existe déjà, ignoré', [
                                'user_id' => $queue->user_id,
                                'job_training_group_id' => $queue->job_training_group_id,
                                'existing_id' => $existingUserTrainingJob->id
                            ]);
                        } else {
                            try {
                                $userTrainingJob = new UserTrainingJob();
                                $userTrainingJob->user_id = $queue->user_id;
                                $userTrainingJob->company_id = $queue->company_id;
                                $userTrainingJob->job_training_group_id = $queue->job_training_group_id;
                                $userTrainingJob->date = $queue->date_start;
                                $userTrainingJob->save();

                                Log::info('UserTrainingJob créé avec succès', [
                                    'user_training_job_id' => $userTrainingJob->id,
                                    'user_id' => $userTrainingJob->user_id,
                                    'job_training_group_id' => $userTrainingJob->job_training_group_id,
                                    'queue_id' => $queue->id
                                ]);

                                dispatch(new \App\Jobs\GroupTrainingEmailJob('new_training', $user, 'job_itinerary'));
                                Log::info('Email de groupe d\'itinéraire dispatché', [
                                    'queue_id' => $queue->id,
                                    'user_id' => $queue->user_id
                                ]);
                            } catch (\Exception $e) {
                                Log::error('Erreur lors de la création de UserTrainingJob', [
                                    'error' => $e->getMessage(),
                                    'trace' => $e->getTraceAsString(),
                                    'queue_id' => $queue->id,
                                    'user_id' => $queue->user_id,
                                    'job_training_group_id' => $queue->job_training_group_id
                                ]);
                                throw $e;
                            }
                        }
                    }
                }

                // Vérification des groupes de formation (uniquement pour les formations)
                if ($queue->training_group_id && !$is_form_category && !$is_report_category) {
                    Log::info('Vérification groupe de formation', [
                        'queue_id' => $queue->id,
                        'training_group_id' => $queue->training_group_id,
                        'user_id' => $queue->user_id,
                        'training_id' => $queue->training_id
                    ]);

                    $trainingGroup = TrainingGroup::find($queue->training_group_id);
                    
                    if (!$trainingGroup) {
                        Log::warning('Groupe de formation non trouvé', [
                            'training_group_id' => $queue->training_group_id,
                            'queue_id' => $queue->id
                        ]);
                    } else {
                        Log::info('Groupe de formation trouvé', [
                            'training_group_id' => $trainingGroup->id,
                            'training_group_name' => $trainingGroup->name,
                            'queue_id' => $queue->id
                        ]);

                        $existingUserTrainingGroup = UserTrainingGroupModel::where('user_id', $queue->user_id)
                            ->where('training_group_id', $queue->training_group_id)
                            ->first();

                        if ($existingUserTrainingGroup) {
                            Log::info('UserTrainingGroup existe déjà, ignoré', [
                                'user_id' => $queue->user_id,
                                'training_group_id' => $queue->training_group_id,
                                'existing_id' => $existingUserTrainingGroup->id
                            ]);
                        } else {
                            try {
                                $userTrainingGroup = new UserTrainingGroupModel();
                                $userTrainingGroup->user_id = $queue->user_id;
                                $userTrainingGroup->company_id = $queue->company_id;
                                $userTrainingGroup->training_group_id = $queue->training_group_id;
                                $userTrainingGroup->date = $queue->date_start;
                                $userTrainingGroup->save();

                                Log::info('UserTrainingGroup créé avec succès', [
                                    'user_training_group_id' => $userTrainingGroup->id,
                                    'user_id' => $userTrainingGroup->user_id,
                                    'training_group_id' => $userTrainingGroup->training_group_id,
                                    'queue_id' => $queue->id
                                ]);

                                dispatch(new \App\Jobs\GroupTrainingEmailJob('new_training', $user, 'training_group'));
                                Log::info('Email de groupe de formation dispatché', [
                                    'queue_id' => $queue->id,
                                    'user_id' => $queue->user_id
                                ]);
                            } catch (\Exception $e) {
                                Log::error('Erreur lors de la création de UserTrainingGroup', [
                                    'error' => $e->getMessage(),
                                    'trace' => $e->getTraceAsString(),
                                    'queue_id' => $queue->id,
                                    'user_id' => $queue->user_id,
                                    'training_group_id' => $queue->training_group_id
                                ]);
                                throw $e;
                            }
                        }
                    }
                }

                if ($is_form_category) {
                    // Traitement des formulaires
                    // Vérification de doublon d'assignation
                    $alreadyAssigned = UserForm::where('user_id', $queue->user_id)
                        ->where('form_id', $queue->training_id)
                        ->where('category_id', $queue->category_id)
                        ->exists();

                    if ($alreadyAssigned) {
                        // On supprime la file d'attente pour éviter la boucle
                        $queue->delete();
                        DB::commit();
                        $this->info("Formulaire déjà assigné à l'utilisateur {$user->id} : {$form->name}");
                        continue;
                    }

                    // Création de l'assignation de formulaire
                    $user_form = new UserForm();
                    $user_form->user_id = $user->id;
                    $user_form->form_id = $form->id;
                    $user_form->category_id = $form->category_id;
                    $user_form->save();

                    if (config('app.send_training_emails', true)) {
                        \App\Jobs\FormEmailJob::dispatchSync($user, $form);
                    }

                    // Suppression de la file d'attente
                    $queue->delete();

                    DB::commit();
                    $this->info("Formulaire assigné à l'utilisateur {$user->id} : {$form->name}");
                } elseif ($is_report_category) {
                    // Traitement des reports
                    // Vérification de doublon d'assignation
                    $alreadyAssigned = UserReport::where('user_id', $queue->user_id)
                        ->where('report_id', $queue->training_id)
                        ->exists();

                    if ($alreadyAssigned) {
                        // On supprime la file d'attente pour éviter la boucle
                        $queue->delete();
                        DB::commit();
                        $this->info("Report déjà assigné à l'utilisateur {$user->id} : {$report->name}");
                        continue;
                    }

                    // Création de l'assignation de report
                    $user_report = new UserReport();
                    $user_report->user_id = $user->id;
                    $user_report->report_id = $report->id;
                    $user_report->responsible = $user->id; // L'utilisateur est responsable de son propre report
                    $user_report->date = $queue->date_start ?? date('Y-m-d');
                    $user_report->hour = date('H:i:s');
                    $user_report->save();

                    // Créer les UserReportTask pour chaque report_entry
                    foreach ($report->report_entries as $report_entry) {
                        $user_report_task = new UserReportTask();
                        $user_report_task->report_id = $report->id;
                        $user_report_task->task_id = $report_entry->id;
                        $user_report_task->name = $report_entry->task ?? '';
                        $user_report_task->reference = $report_entry->reference ?? '';
                        $user_report_task->order = $report_entry->order ?? 0;
                        $user_report_task->module = $report_entry->module ?? '';
                        $user_report_task->module_note = $report_entry->module_note ?? '';
                        $user_report_task->user_report_id = $user_report->id;
                        $user_report_task->save();
                    }

                    // Suppression de la file d'attente
                    $queue->delete();

                    DB::commit();
                    $this->info("Report assigné à l'utilisateur {$user->id} : {$report->name}");
                } else {
                    // Traitement des formations
                    // Vérification de doublon d'assignation
                    // Vérifier si l'utilisateur a déjà cette formation, peu importe les groupes
                    // Cela évite les doublons même si les groupes diffèrent
                    $alreadyAssigned = UserTraining::where('user_id', $queue->user_id)
                        ->where('training_id', $queue->training_id)
                        ->exists();

                    if ($alreadyAssigned) {
                        if ($queue->reassign) {
                            if ($queue->training_update) {
                                $this->info("Mise à jour/Réassignation de la formation à l’utilisateur {$user->id} : {$training->name}");
                            } else {
                                $this->info("Réassignation de la formation à l’utilisateur {$user->id} : {$training->name}");
                            }
                        } else {
                            // On supprime la file d'attente pour éviter la boucle
                            $queue->delete();
                            DB::commit();
                            $this->info("Formation déjà assignée à l'utilisateur {$user->id} : {$training->name}");
                            continue;
                        }
                    }

                    // Création de l'assignation de formation
                    
                    $trainer = Trainer::where('company_id', $queue->company_id)
                        ->where('lname', $training->platform->type ?? '')
                        ->first();

                    // Appeler store_template pour créer l'assignation
                    list($user_training, $assigned_training) = $this->store_template(
                        $training,
                        $user, 
                        $queue->date_start,
                        $queue->date_due,
                        $trainer,
                        [
                            'training_group_id' => $queue->training_group_id,
                            'job_training_group_id' => $queue->job_training_group_id
                        ]
                    );

                    if ($queue->reassign) {
                        $user_training->reassigned = 1;
                        $user_training->save();

                        if ($queue->training_update) 
                        {
                            $queue->reassign = 0;
                            
                            if ($training->category_id == 2)
                            {
                                $source_user_training = UserTraining::find($queue->source);
                                if ($source_user_training)
                                {
                                    $source_task_ids = [];
                                    foreach ($source_user_training->track_records as $source_track_record)
                                    {
                                        $source_task_id = $source_track_record->task_id;
                                        $source_task_ids[] = $source_task_id;
                                    }


                                    $completed_task = 0;
                                    $all_task = 0;
                                    foreach ($user_training->track_records as $track_record)
                                    {
                                        $task_id = $track_record->task_id;
                                        if (in_array($task_id, $source_task_ids))
                                        {
                                            $track_record->trainee = 1;
                                            $track_record->save();
                                            
                                            $completed_task++;
                                        }
                                        $all_task++;
                                    }

                                    $score = round($all_task ? ($completed_task / $all_task) : 0);
                                    foreach ($user_training->user_training_modules as $user_training_module)
                                    {
                                        $user_training_module->completion_date = date('Y-m-d');
                                        $user_training_module->score = $score;
                                        $user_training_module->save();
                                    }
                                }
                            }
                        }
                    }
                        

                    // Notifications/emails
                    // Ne pas envoyer de notifications individuelles si la formation fait partie d'un groupe ou d'un itinéraire
                    // Les notifications de groupe sont déjà envoyées lors de la création du groupe/itinéraire
                    if (!$queue->job_training_group_id && !$queue->training_group_id) {
                        // Notifications individuelles uniquement pour les formations sans groupe
                        if($user_training && $assigned_training){
                            //send notification
                            if (!$queue->training_update) {
                                dispatch(new \App\Jobs\TrainingEmailJob('new_training', $user, $training, null));
                            }
                        }

                        if ($queue->reassign) {
                            dispatch(new \App\Jobs\TrainingEmailJob('renewal_training', $user, $training, null));
                        }
                        if ($queue->training_update == 2) {
                            dispatch(new \App\Jobs\TrainingEmailJob('training_update', $user, $training, null));
                        }
                        if (!$queue->reassign && !$queue->completed && $queue->date_start <= date('Y-m-d')) {
                            dispatch(new \App\Jobs\TrainingEmailJob('', $user, $training, null));
                        }
                    } else {
                        // Pour les groupes/itinéraires, vérifier si c'est la première formation assignée
                        if ($queue->training_group_id) {
                            $isFirstTrainingInGroup = UserTraining::where('user_id', $queue->user_id)
                                ->where('training_group_id', $queue->training_group_id)
                                ->count() === 1; // Exactement 1 car on vient de créer cette formation
                            
                            if ($isFirstTrainingInGroup) {
                                dispatch(new \App\Jobs\GroupTrainingEmailJob('new_training', $user, 'training_group'));
                                Log::info('Email de groupe de formation dispatché (première formation du groupe)', [
                                    'queue_id' => $queue->id,
                                    'user_id' => $queue->user_id,
                                    'training_group_id' => $queue->training_group_id
                                ]);
                            }
                        }
                        
                        if ($queue->job_training_group_id) {
                            $isFirstTrainingInItinerary = UserTraining::where('user_id', $queue->user_id)
                                ->where('job_training_group_id', $queue->job_training_group_id)
                                ->count() === 1; // Exactement 1 car on vient de créer cette formation
                            
                            if ($isFirstTrainingInItinerary) {
                                dispatch(new \App\Jobs\GroupTrainingEmailJob('new_training', $user, 'job_itinerary'));
                                Log::info('Email de groupe d\'itinéraire dispatché (première formation de l\'itinéraire)', [
                                    'queue_id' => $queue->id,
                                    'user_id' => $queue->user_id,
                                    'job_training_group_id' => $queue->job_training_group_id
                                ]);
                            }
                        }
                    }

                    // Suppression de la file d'attente
                    $queue->delete();

                    DB::commit();
                    $this->info("Formation assignée à l'utilisateur {$user->id} : {$training->name}");
                }
            } catch (\Exception $e) {
                
                DB::rollBack();
                Log::error('Erreur lors de l\'assignation de formation depuis la file d\'attente : ' . $e->getMessage(), [
                    'queue' => $queue
                ]);
                // On supprime quand même la file pour éviter de bloquer la boucle
                $queue->delete();
            }
        }

        $this->info('Traitement de la file d\'attente terminé.');
    }

    /**
     * store_template
     */
    public function store_template($training, $user, $start_date, $end_date, $trainer, $data_user_training = [])
    {
        $company_id = isset($this->company->id) ? $this->company->id : $training->company_id;
        if (!$trainer)
        {
            $trainer = Trainer::where('company_id', $company_id)
                            ->where('lname', $training->platform->type)
                            ->first();
        }
        $trainer_id = $trainer ? $trainer->id : 0;

        try
        {
            DB::beginTransaction();
            $user_training = new UserTraining();
            $user_training->cat_name = $training->category->cat_name;
            $user_training->cat_num = $training->category->cat_num;
            $user_training->category_id = $training->category->id;
            $user_training->training_id = $training->id;
            $user_training->name = $training->name;
            $user_training->user_id = $user->id;
            $user_training->fname = $user->fname;
            $user_training->lname = $user->lname;
            $user_training->platform_id = $training->platform->id;
            $user_training->activate_on = $start_date;
            if ($end_date) $user_training->due_date = $end_date;
            $user_training->company_id = $company_id;
            $user_training->survey_id = 0;
            if (isset($data_user_training['training_group_id'])) {
                $user_training->training_group_id = $data_user_training['training_group_id'];
            }
            if (isset($data_user_training['job_training_group_id'])) {
                $user_training->job_training_group_id = $data_user_training['job_training_group_id'];
            }
            $user_training->save();

            foreach ($training->modules as $module)
            {
                $user_training_module = new UserTrainingModule();
                $user_training_module->user_training_id = $user_training->id;
                $user_training_module->module_id = $module->id;
                $user_training_module->type = $module->type;
                $user_training_module->score = -1;
                $user_training_module->save();

                foreach ($module->tasks as $task)
                {
                    TrackRecordController::create_track_record($user_training, $module, $task);
                }
            }

            $assigned_training = new AssignedTraining();
            $assigned_training->platform_id = $training->platform->id;
            $assigned_training->category_id = $training->category->id;
            $assigned_training->training_id = $training->id;
            $assigned_training->user_id = $user->id;
            $assigned_training->trainer_id = $trainer_id;
            $assigned_training->start_date = $start_date;
            if ($end_date) $assigned_training->due_date = $end_date;
            $assigned_training->status = 'In Progress';
            $assigned_training->training_passed = 0;
            $assigned_training->user_training_id = $user_training->id;
            if (isset($data_user_training['training_group_id'])) {
                $assigned_training->training_group_id = $data_user_training['training_group_id'];
            }
            if (isset($data_user_training['job_training_group_id'])) {
                $assigned_training->job_training_group_id = $data_user_training['job_training_group_id'];
            }
            $assigned_training->company_id = $company_id;
            $assigned_training->survey_id = 0;
            $assigned_training->comments = '';
            $assigned_training->save();

            $activity = new Activity();
            $activity->assigned_training_id = $assigned_training->id;
            $activity->date = $start_date;
            $activity->type = 'Theory';
            $activity->trainer_id = $assigned_training->trainer_id;
            $activity->duration = 0;
            $activity->status = 'Not Completed';
            $activity->save();

            DB::commit();
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            throw $e;
        }

        return [$user_training, $assigned_training];
    }
} 