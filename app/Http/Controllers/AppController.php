<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserTrainingModule;
use App\Services\LogService;
use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use stdClass;

class AppController extends Controller
{
    /**
     * get_object
     */
    public function get_object(Request $request)
    {
        $model = $request->model;
        $id = $request->id ? : 0;
        $duration = isset($request->duration) ? $request->duration : 'second';
        $object = new stdClass();

        eval("\$object = App\Models\\$model::find($id);");
        if ($object)
        {
            $this->check_company($object);
            if (isset($object->company))
            {
                $object->company = $object->company;
            }
        }

        if (isset($object->company))
        {
            $object->company = $object->company;
        }

        if (isset($object->duration) && $duration)
        {
            if ($duration == 'second')
            {
                $object->duration = $this->second_to_time($object->duration);
            }
            else if ($duration == 'minute')
            {
                $object->duration = $this->minute_to_time($object->duration);
            }
        }

        return $object;
    }

    /**
     * completed_info
     */
    public static function completed_info($user_training, $is_user_training = false)
    {
        $assigned_training_result = false;
        foreach ($user_training->assigned_trainings as $assigned_training)
        {
            $assigned_training_result = $assigned_training->training->result;
        }
        $completed = count($user_training->track_records) ? true : false;
        $timestamp = false;
        $tot_progress = count($user_training->track_records);
        $cur_progress = 0;

        $duration = 0;
        foreach ($user_training->track_records as $track_record)
        {
            $duration += $track_record->duration;
        }

        foreach ($user_training->track_records as $i => $track_record)
        {
            if ($user_training->training->category_id == 2)
            {
                if ($track_record->trainee == 0)
                {
                    $completed = false;
                    // break;
                }
                else 
                {
                    $cur_progress++;
                }
            }
            elseif ((int) $user_training->training->category_id === 5)
            {
                // Sondage personnel : complété si trainee >= 3 (pas besoin d'instructeur/superviseur)
                if ((int) $track_record->trainee < 3) {
                    $completed = false;
                } else {
                    $cur_progress++;
                }
            }
            elseif (in_array((int) $user_training->training->category_id, [3, 4, 6], true))
            {
                if ((int) $track_record->trainee < 3
                    || (int) $track_record->instructor !== 1
                    || (int) $track_record->supervisor !== 1) {
                    $completed = false;
                } else {
                    $cur_progress++;
                }
            }
            elseif ($track_record->module && $track_record->module->type == 'Exam')
            {
                // Pour les examens: la complétion se base sur le fait que l'examen a été passé
                // (duration > 0), PAS sur chaque réponse individuelle. Une mauvaise réponse
                // (answer_points == -1) ne doit pas empêcher la complétion de l'examen.
                // La réussite (seuil de score) est évaluée séparément via le score global.
                if ((int) $track_record->duration == 0)
                {
                    $completed = false;
                }
                else
                {
                    $cur_progress++;
                }
            }
            else
            {
                if (!$track_record->answer_points)
                {
                    $track_record->answer_points = -1;
                }
                
                // Pour les SCORM, vérifier que la complétion a été enregistrée via xAPI
                // MAIS: Si answer_points > -1, considérer comme complété même sans xAPI statements
                $is_scorm_incomplete = false;
                if ($track_record->task && $track_record->task->data_type === 'scorm')
                {
                    // Si answer_points > -1, la formation est complétée (peu importe les statements xAPI)
                    if ($track_record->answer_points > -1)
                    {
                        // Formation complétée - ne pas forcer incomplete
                        $is_scorm_incomplete = false;
                        \Illuminate\Support\Facades\Log::info('SCORM complete: answer_points=' . $track_record->answer_points . ' for track_record_id=' . $track_record->id);
                    }
                    else
                    {
                        // answer_points == -1, vérifier les xAPI statements
                        if (!$track_record->xapi_statements || empty($track_record->xapi_statements))
                        {
                            $is_scorm_incomplete = true;
                            \Illuminate\Support\Facades\Log::info('SCORM incomplete: no xapi_statements for track_record_id=' . $track_record->id);
                        }
                        else
                        {
                            // Vérifier que le statement contient une complétion
                            $statements = json_decode($track_record->xapi_statements, true);
                            if (!is_array($statements) || empty($statements))
                            {
                                $is_scorm_incomplete = true;
                                \Illuminate\Support\Facades\Log::info('SCORM incomplete: invalid statements JSON for track_record_id=' . $track_record->id);
                            }
                            else
                            {
                                // Chercher un statement de complétion
                                $has_completion = false;
                                foreach ($statements as $statement)
                                {
                                    if (isset($statement['verb']['id']) && 
                                        strpos($statement['verb']['id'], 'completed') !== false)
                                    {
                                        $has_completion = true;
                                        break;
                                    }
                                }
                                if (!$has_completion)
                                {
                                    $is_scorm_incomplete = true;
                                    \Illuminate\Support\Facades\Log::info('SCORM incomplete: no completion verb for track_record_id=' . $track_record->id);
                                }
                                else
                                {
                                    \Illuminate\Support\Facades\Log::info('SCORM complete: has completion verb for track_record_id=' . $track_record->id);
                                }
                            }
                        }
                    }
                }
                
                if ($track_record->answer_points == -1 || $is_scorm_incomplete)
                {
                    $completed = false;
                    // break;
                }
                else 
                {
                    $cur_progress++;
                }
            }
            if ($i == 0)
            {
                $timestamp = $track_record->last_stop;
            }
            if ($timestamp < $track_record->last_stop)
            {
                $timestamp = $track_record->last_stop;
            }
        }

        $score = 0;
        $nombre = 0;
        $all_user_training_modules = UserTrainingModule::where('user_training_id', $user_training->id)->get();
        foreach ($all_user_training_modules as $user_training_module)
        {
            if ($user_training_module->type == 'Exam')
            {
                $score = $score + ($user_training_module->score > 0 ? $user_training_module->score : 0);
                $nombre = $nombre + 1;
            }
        }
        if ($nombre == 0)
        {
            $score = 100;
            $nombre = 1;
        }
        $score = round($score / $nombre);

        $date = false;
        if ($timestamp)
        {
            $date = date("Y-m-d", $timestamp);
        }
        if (($user_training->training->result == 1 || $assigned_training_result == 1) && $user_training->attestation && $user_training->attest_date)
        {
            $date = $user_training->attest_date;
        }
        else if (($user_training->training->result == 2 || $assigned_training_result == 2) && $user_training->certification && $user_training->cert_date)
        {
            $date = $user_training->cert_date;
        }
        
        if ($tot_progress == 0)
        {
            if ($date)
            {
                $progress = 100;
            }
            else 
            {
                $progress = 0;
            }
        }
        else 
        {
            $progress = round(($cur_progress / $tot_progress) * 100, 2);
        }
        
        if (!count($user_training->track_records) && $date)
        {
            $completed = true;
        }
        
        if ($is_user_training)
        {
            if ($user_training->training->result == 1 && $user_training->attestation && $user_training->attest_date)
            {
                $completed = true;
                $progress = 100;
            }
            if ($user_training->training->result == 2 && $user_training->certification && $user_training->cert_date)
            {
                $completed = true;
                $progress = 100;
            }
            if (!$completed)
            {
                if (($user_training->attestation && $user_training->attest_date) || ($user_training->certification && $user_training->cert_date))
                {
                    $completed = true;
                    $progress = 100;
                }
            }
        }

        // NOTE: Removed the "score < 80 = incomplete" rule
        // If a training is completed, it should be marked as completed regardless of score
        // The score is displayed separately in the UI
        
        return ['completed' => $completed, 'date' => $date, 'duration' => $duration, 'score' => $score, 'progress' => $progress];
    }

    /**
     * save_training
     */
    public static function save_training($user_training, $assigned_trainings, $user_id, $date)
    {
        if (!$assigned_trainings instanceof Collection)
        {
            $assigned_trainings = [$assigned_trainings];
        }

        if (!isset($user_training->user_id))
        {
            $user_training = false;
        }

        $refresh_date = AppController::get_refresh_date($user_training, $assigned_trainings, $date);
        if ($user_training)
        {
            $completed_info = AppController::completed_info($user_training);
            $score = $completed_info['score'];
            $duration = $completed_info['duration'];

            $assigned_training_result = false;
            foreach ($assigned_trainings as $assigned_training)
            {
                if ($assigned_training) {
                    $assigned_training_result = $assigned_training->training->result;
                }
            }

            // Utiliser le seuil de réussite configuré dans la formation (pas de valeur codée en dur)
            $passing_threshold = ($user_training->training && $user_training->training->threshold > 0)
                ? (int) $user_training->training->threshold
                : 80;

            // Anti-doublon : si cette formation a déjà été attestée/certifiée à cette même date,
            // un nouvel appel (rechargement de page, double-clic, requête répétée) ne doit ni
            // incrémenter le compteur ni écrire un nouveau journal.
            $prev_attestations_check = Controller::unserialize_static($user_training->prev_attestations);
            $already_attested_on_date = $date
                && is_array($prev_attestations_check)
                && in_array($date, $prev_attestations_check)
                && ($user_training->attestation > 0 || $user_training->certification > 0);

            if ($score >= $passing_threshold && $already_attested_on_date)
            {
                $skip_attestation_log = true;
            }
            elseif ($score >= $passing_threshold)
            {
                if ($user_training->training->result == 1 || $assigned_training_result == 1)
                {
                    $user_training->attestation = $user_training->attestation + 1;
                    $user_training->attest_assigner = $user_id;
                    $user_training->attest_date = $date;
                }
                if ($user_training->training->result == 2 || $assigned_training_result == 2)
                {
                    $user_training->certification = $user_training->certification + 1;
                    $user_training->cert_assigner = $user_id;
                    $user_training->cert_date = $date;
                }

                $prev_attestations = Controller::unserialize_static($user_training->prev_attestations);
                $prev_attestations[] = $date;
                $user_training->prev_attestations = serialize($prev_attestations);

                $user_training = AppController::set_result_trainer($user_training);

                $user_training->expired = null;
            }
            else
            {
                $user_training->attest_assigner = null;
                $user_training->attest_date = null;

                $user_training->cert_assigner = null;
                $user_training->cert_date = null;
            }

            if ($refresh_date)
            {
                $user_training->refresh_date = $refresh_date;
            }

            $user_training->progress = 100;
            $user_training->save();

            // Notifications "Lors de l’achèvement" : catégories Procédure (2) et Carnet (3)
            // On envoie la notification ici, au moment où l'attestation/certif est enregistrée.
            try {
                $categoryId = (int) ($user_training->training->category_id ?? 0);
                if (in_array($categoryId, [2, 3], true)) {
                    $notification = \App\Models\Notification::where('training_id', $user_training->training_id)
                        ->where('notify_on', \App\Models\Notification::NOTIFY_ON_COMPLETED)
                        ->first();

                    if ($notification) {
                        \App\Jobs\TrainingNotificationEmailJob::dispatch(
                            $notification,
                            $user_training,
                            \App\Models\Notification::NOTIFY_ON_COMPLETED
                        );
                    }
                }
            } catch (\Throwable $e) {
                \Log::error('Erreur envoi notification complétion (procédure/carnet) : ' . $e->getMessage(), [
                    'user_training_id' => $user_training->id ?? null,
                ]);
            }

            if (empty($skip_attestation_log))
            {
                if ($user_training->training->result == 1 || $assigned_training_result == 1)
                {
                    LogService::logUserTrainingAttestation($user_training, $user_id);
                }
                if ($user_training->training->result == 2 || $assigned_training_result == 2)
                {
                    LogService::logUserTrainingCertification($user_training, $user_id);
                }
            }
        }

        foreach ($assigned_trainings as $assigned_training)
        {
            if (!$user_training)
            {
                if (!$assigned_training) {
                    continue;
                }
                $user_training = $assigned_training->user_training;
                $completed_info = AppController::completed_info($user_training);
                $score = $completed_info['score'];
                $duration = $completed_info['duration'];
            }
            if ($assigned_training)
            {
                if ($user_training)
                {
                    if ($user_training->training->result == 1 || $assigned_training->training->result == 1)
                    {
                        $assigned_training->attest_date = $date;
                    }
                    if ($user_training->training->result == 2 || $assigned_training->training->result == 2)
                    {
                        $assigned_training->cert_date = $date;
                    }
                }
                else
                {
                    if ($assigned_training->training->result == 1)
                    {
                        $assigned_training->attest_date = $date;
                    }
                    if ($assigned_training->training->result == 2)
                    {
                        $assigned_training->cert_date = $date;
                    }
                }

                if ($refresh_date)
                {
                    $assigned_training->refresh_date = $refresh_date;
                }

                $assigned_training->result = 100;
                $assigned_training->status = 'Completed';
                $assigned_training->training_passed = 1;
                $assigned_training->completed = 1;

                $assigned_training->save();

                foreach ($assigned_training->activities as $activity)
                {
                    if ($activity->completed != 1)
                    {
                        $activity->duration = $duration;
                    }
                    $activity->completed = 1;
                    $activity->status = 'Completed';
                    $activity->save();
                }
            }
        }

        if (!isset($assigned_training))
        {
            $assigned_training = false;
        }

        return ['user_training' => $user_training, 'assigned_training' => $assigned_training];
    }

    /**
     * get_refresh_date
     */
    protected static function get_refresh_date($user_training, $assigned_trainings, $date)
    {
        $refresh = 0;
        $refresh_date = null;

        if ($user_training)
        {
            $refresh = $user_training->training->refresh;
            if (!$refresh)
            {
                if (count($assigned_trainings))
                {
                    $assigned_training = $assigned_trainings[0];
                    if ($assigned_training)
                    {
                        $refresh = $assigned_training->training->refresh;
                    }
                }
            }
        }
        else
        {
            if (count($assigned_trainings))
            {
                $assigned_training = $assigned_trainings[0];
                if ($assigned_training)
                {
                    $refresh = $assigned_training->training->refresh;
                }
            }
        }

        if ($refresh && $date)
        {
            $date = new DateTime($date);
            $date->modify('+' . $refresh . ' year');
            $refresh_date = $date->format('Y-m-d');
        }

        return $refresh_date;
    }

    /**
     * set_result_trainer
     */
    public static function set_result_trainer($user_training)
    {
        $user = $user_training->user;
        
        if (in_array($user->role_user->role_id, [1, 2, 5]))
        {
            $prev_attestations = [];
            if ($user_training->attestation)
            {
                $user_training->attestation = 1;
                $prev_attestations[] = $user_training->attest_date;
            }
            if ($user_training->certification)
            {
                $user_training->certification = 1;
                $prev_attestations[] = $user_training->cert_date;
            }
            $user_training->prev_attestations = serialize($prev_attestations);
        }

        return $user_training;
    }

    /**
     * save_track_record
     */
    public static function save_track_record($track_record)
    {
        if ($track_record)
        {
            $track_record->answer_points = $track_record->id;
            if ($track_record->user_training->category_id == 2)
            {
                $track_record->trainee = 1;
            }
            $track_record->trainee_date = date('Y-m-d');
            if (!$track_record->last_start)
            {
                $track_record->last_start = strtotime('now');
            }
            if (!$track_record->last_stop)
            {
                $track_record->last_stop = strtotime('now');
            }
            if (!$track_record->duration)
            {
                $track_record->duration = $track_record->last_stop - $track_record->last_start;
            }

            $track_record->save();
        }

        return $track_record;
    }
    
    /**
     * generate_ics
     */
    public static function generate_ics($title, $start_date, $end_date, $description, $location)
    {
        $timezone = env('APP_TIMEZONE', 'America/Montreal');
        $start = Carbon::parse($start_date, $timezone)->setTimezone('UTC')->format('Ymd\THis\Z');
        $end = Carbon::parse($end_date, $timezone)->setTimezone('UTC')->format('Ymd\THis\Z');

        return "BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//PAELO//FR
BEGIN:VEVENT
UID:" . uniqid() . "
DTSTAMP:" . gmdate('Ymd\THis\Z') . "
DTSTART:$start
DTEND:$end
SUMMARY:$title
DESCRIPTION:$description
LOCATION:$location
END:VEVENT
END:VCALENDAR";
    }

    /**
     * generate_unique_username
     */
    public static function generate_unique_username($fname, $lname, $company_id)
    {
        $fname = Str::slug(trim($fname), '_');
        $lname = Str::slug(trim($lname), '_');
        
        $base_username = Str::lower($lname .  '.' . $fname);

        $username = $base_username;

        $counter = 1;
        while (User::where('username', $username)->where('company_id', $company_id)->exists()) 
        {
            $username = $base_username . $counter;
            $counter = $counter + 1;
        }

        return $username;
    }
}
