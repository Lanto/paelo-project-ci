<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Training\LiveReadingController;
use App\Http\Controllers\Training\UserTrainingController;
use App\Services\BookletNotificationService;
use App\Models\AssignedTraining;
use App\Models\TrackRecord;
use App\Models\Trainer;
use App\Models\TrackRecordAnswer;
use App\Models\UserTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\Instructor;
use App\Models\Module;
use App\Models\Notification;
use App\Models\Supervisor;
use App\Models\UserTrainingModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApsmTrainingEmail;
use App\Jobs\SendApsmTrainingEmailJob;
use App\Models\Answer;

class TrackRecordController extends Controller
{
    /**
     * view
     */
    public function view(Request $request)
    {
        session()->put('live_reading_id', false);

        $data = []; 

        $user_training_id = $request->user_training_id;
        $user_training = UserTraining::find($user_training_id);

        if ($user_training) 
        {
            $this->check_company($user_training);

            // Historique des versions d'une procédure (catégorie 2) :
            // on conserve TOUTES les tâches/versions pour l'affichage (version actuelle + historique),
            // avant la réduction appliquée au reste de la logique.
            $data['procedure_versions'] = collect();
            if ($user_training->training->category_id == 2)
            {
                $all_proc_records = collect($user_training->track_records)->map(function ($tr) {
                    $tr->time_taken_full = $this->sec_to_time_full($tr->duration);
                    $tr->read_date = $tr->last_stop ? date('Y-m-d', $tr->last_stop) : '';
                    return $tr;
                })->sortBy('id')->values();
                $data['procedure_versions'] = $all_proc_records;
            }

            if ($user_training->training->category_id == 2 && count($user_training->track_records) > 1)
            {
                $user_training->track_records = collect([$user_training->track_records->last()]);
            }
            
            if ($user_training->training->randomize && !$user_training->training->exam_locked)
            {
                $user_training->training->randomize = false;
            }
            $data['user_training'] = $user_training;

            $track_records = [];
            $track_record_duration = 0;
            $track_record_id_here = false;
            if (count($user_training->track_records))
            {
                $track_record_id_here = $user_training->track_records[0]->id;
            }
            $found = false;
            foreach ($user_training->track_records as $track_record)
            {
                $track_record->time_taken = $this->sec_to_time_full($track_record->duration);
                $track_records[$track_record->module->id][$track_record->task->id] = $track_record;
                $track_record_duration += $track_record->duration;

                if (($track_record->answer_points == -1 && !$found) || ($track_record->answer_points == -1 && $track_record->duration && !$found))
                {
                    $track_record_id_here = $track_record->id;
                    $found = true;
                }
            }
            $data['track_record_id_here'] = $track_record_id_here;

            $user_training->track_record_duration_second = $track_record_duration;
            $user_training->track_record_duration = $this->sec_to_time_full($track_record_duration);

            $estimated_time_second = 0;
            $type_modules = [];
            $tasks = [];
            $track_record_modules = [];
            foreach ($user_training->track_records as $track_record)
            {
                $type_modules[$track_record->module->type][$track_record->module->id] = $track_record->module;
                $tasks[$track_record->module->id][] = $track_record->task;
                $estimated_time_second += $track_record->task->duration;
                $track_record_modules[$track_record->module->id][] = $track_record;
            }
            $status_modules = [];
            $status_tasks = [];
            $completed_training = count($user_training->track_records) ? true : false;
            $completed_tasks = 0;
            foreach ($track_record_modules as $module_id => $list_task)
            {
                $completed = true;
                $timestamp = false;
                $validated = true;
                foreach ($list_task as $i => $track_record)
                {
                    $completed_task = true;
                    if ($i == 0)
                    {
                        $timestamp = $track_record->last_stop;
                    }
                    if ($user_training->training->category->id == 2)
                    {
                        if ($track_record->trainee == 0)
                        {
                            $completed = false;
                            $completed_training = false;
                            $validated = false;
                            $completed_task = false;
                        }
                        else
                        {
                            $completed_tasks++;
                        }
                    }
                    else
                    {
                        if ($track_record->module->type == 'Exam')
                        {
                            if ($track_record->duration == 0)
                            {
                                $completed = false;
                                $completed_training = false;
                                $completed_task = false;
                            }
                        }
                        else
                        {
                            if ($track_record->answer_points == -1)
                            {
                                $completed = false;
                                $completed_training = false;
                                $completed_task = false;
                            }
                        }

                        if ($track_record->answer_points <= 0)
                        {
                            $validated = false;
                        }
                    }
                    if ($timestamp < $track_record->last_stop)
                    {
                        $timestamp = $track_record->last_stop;
                    }
                    
                    $track_record->last_stop_date = $track_record->last_stop ? date("Y-m-d", $track_record->last_stop) : '';
                    $status_tasks[$track_record->task->id]['completed'] = $completed_task;
                    $status_tasks[$track_record->task->id]['date'] = $track_record->last_stop ? date("Y-m-d", $track_record->last_stop) : '';
                }
                $status_modules[$module_id]['completed'] = $completed;
                $status_modules[$module_id]['date'] = $timestamp ? date("Y-m-d", $timestamp) : '';
                $status_modules[$module_id]['type'] = $track_record->module->type;
                $status_modules[$module_id]['validated'] = $validated;
            }
            $tasks_total = count($user_training->track_records);
            $tasks_status = [$tasks_total, $completed_tasks, $tasks_total - $completed_tasks];
            $data['tasks_status'] = $tasks_status;

            $user_training->estimated_time = $this->sec_to_time_full($estimated_time_second);
            $user_training->estimated_time_second = $estimated_time_second;

            $theory_completed = true;
            $exam_attempt = true;
            $blink_exam_module_id = false;
            foreach($status_modules as $module_id => $st_module)
            {
                if ($st_module['type'] == "Theory / Exercises")
                {
                    if ($st_module['completed'] == false)
                    {
                        $theory_completed = false;
                    }
                }
                else
                {
                    if ($st_module['completed'] == false && $blink_exam_module_id == false)
                    {
                        $blink_exam_module_id = $module_id;
                    }
                    if ($st_module['completed'] == false)
                    {
                        $exam_attempt = false;
                    }
                }
            }
            
            $user_training_modules = [];
            $all_utm = UserTrainingModule::where('user_training_id', $user_training->id)->get();
            foreach ($all_utm as $user_training_module)
            {
                $user_training_modules[$user_training_module->module_id] = $user_training_module;
            }
            
            $completed_info = AppController::completed_info($user_training);
            $score = $completed_info['score'];
            $completed = $completed_info['completed'];

            // Seuil de réussite configuré dans la formation
            $passing_threshold = ($user_training->training && $user_training->training->threshold > 0)
                ? (int) $user_training->training->threshold
                : 80;

            // Attestation / certification MANUELLE : si une attestation ou une
            // certification a été attribuée (même sans aucune progression), la
            // formation doit être considérée comme TERMINÉE (vert, 100%, date).
            $manually_attested = ($user_training->attestation && $user_training->attest_date)
                || ($user_training->certification && $user_training->cert_date);

            // Exception : si l'apprenant a commencé la formation (temps enregistré) et que
            // le score est sous le seuil configuré, la formation reste "en cours" même si
            // une attestation existe (ex. attestation obtenue avant l'ajout d'un 2e examen).
            $has_progress = $user_training->track_records->sum('duration') > 0;
            if ($manually_attested && $has_progress && $score < $passing_threshold) {
                $manually_attested = false;
            }

            $data['type_modules'] = $type_modules;
            $data['tasks'] = $tasks;
            $data['track_records'] = $track_records;
            $data['status_modules'] = $status_modules;
            $data['status_tasks'] = $status_tasks;
            $data['manually_attested'] = $manually_attested;
            $data['completed_training'] = $manually_attested || ($score >= $passing_threshold && $completed);
            $data['theory_completed'] = $theory_completed;
            $data['exam_attempt'] = $exam_attempt;
            $data['blink_exam_module_id'] = $blink_exam_module_id;
            $data['user_training_modules'] = $user_training_modules;
            $data['ct'] = $request->ct ?? false;
            
            $documents_training = $this->unserialize($user_training->training->documents);
            $documents_user_training = $this->unserialize($user_training->documents);
            $documents = array_merge($documents_training, $documents_user_training);
            $data['documents'] = $documents;
            $data['documents_training'] = $documents_training;
            $data['documents_user_training'] = $documents_user_training;
            Session::put('downloads', $documents);

            return view('train.view', $data);
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * randomize
     */
    public function randomize(Request $request, $locale)
    {
        $track_record_id = $request->track_record_id;
        $track_record = TrackRecord::find($track_record_id);

        if (!$track_record)
        {
            $this->not_found();
        }
        $this->check_company($track_record);

        $next_track_record = TrackRecord::select('id')
                                    ->where('user_training_id', $track_record->user_training->id)
                                    ->where('module_id', $track_record->module->id)
                                    // ->where('answer_points', '<=', 0)
                                    ->where('duration', '=', 0)
                                    ->inRandomOrder()
                                    ->first();
        if ($next_track_record)
        {
            $track_record_id = $next_track_record->id;
            
            return redirect()->route('track-record.exam', [$locale, $track_record_id]);
        }
        else
        {
            return redirect()->route('track-record.review', [$locale, $track_record->user_training->id, $track_record->module->id]);
            // return redirect()->route('track-record.view', [$locale, $track_record->user_training->id]);
        }
    }

    /**
     * exam
     */
    public function exam(Request $request, $locale)
    {
        $data = [];

        $track_record_id = $request->track_record_id;
        
        if ($track_record_id < 0)
        {
            $next_track_record_id = false;
            $track_records = session()->get('track_records', []);
            $track_record = $track_records[$track_record_id] ?? false;

            $track_records_keys = array_keys($track_records);
            $track_record_index = array_search($track_record_id, $track_records_keys);
            if ($track_record_index !== false && isset($track_records_keys[$track_record_index + 1])) 
            {
                $next_track_record_id = $track_records_keys[$track_record_index + 1];
                $next_track_record = $track_records[$next_track_record_id];
            }
            $data['next_track_record_id'] = $next_track_record_id;
        }
        else
        {
            $track_record = TrackRecord::find($track_record_id);
            $track_records = TrackRecord::select('id', 'duration')
                                    ->where('user_training_id', $track_record->user_training->id)
                                    ->where('module_id', $track_record->module->id)
                                    ->orderBy('module_order', 'asc')
                                    ->orderBy('task_order', 'asc')
                                    ->get();
        }

        
        if ($track_record) 
        {
            /*
            if ($track_record->module->type == 'Exam' && $track_record->duration) 
            {
                return redirect()->route('track-record.view', [$locale, $track_record->user_training->id]);
                }
                */
            if (!session('success'))
            {
                Session::put('answer', 'EXAM');
            }

            $data['track_record'] = $track_record;

            $task = $track_record->task;
            $data_path = $task->data_path;
            $data_path_name = "";

            if (in_array($task->data_type, array('image', 'video', 'scorm')))
            {
                $data_path = $this->unserialize($task->data_path);
                if ($task->data_type == 'scorm' && count($data_path) == 1)
                {
                    $scorm_data_path = ScromController::get_data_path(reset($data_path));
                    if ($scorm_data_path)
                    {
                        $data_path[] = $scorm_data_path;
                    }
                }
                $data_path_name = array_keys($data_path);
                $data_path_name = end($data_path_name);
                $data_path = Storage::url(end($data_path));
                if ($track_record->user_training->training->platform_id == 5)
                {
                    $data_path = asset($data_path);
                }
            }

            if ($task->data_type === 'media')
            {
                $data_path_name = $task->title;
                $serialized = $this->unserialize($task->data_path);
                if ($track_record->user_training->training->platform_id == 5)
                {
                    // PowerPoint : URL directe
                    $data_path = asset(Storage::url(reset($serialized)));
                }
                else
                {
                    // PDF converti en images : même logique que TaskController::view()
                    $new_data_path = [];
                    foreach ($serialized as $key => $val)
                    {
                        $new_data_path[$key] = Storage::url($val);
                    }
                    // Tri numérique des clés (page-1.jpg, 01.jpg, 0001.jpg...)
                    uksort($new_data_path, function($a, $b) {
                        preg_match('/(\d+)/', $a, $ma);
                        preg_match('/(\d+)/', $b, $mb);
                        return (int)($ma[1] ?? 0) <=> (int)($mb[1] ?? 0);
                    });
                    $data_path = $new_data_path;
                }
            }
            $data['task'] = $task;
            $data['data_path'] = $data_path;
            $data['data_path_name'] = $data_path_name;
            
            $last_start = strtotime('now');
            Session::put('last_start', $last_start);

            $last_track_record = false;
            foreach ($track_records as $tr)
            {
                $last_track_record = $tr;
            }
            $data['is_last'] = $last_track_record->id == $track_record->id;

            $count = count($track_records);
            $i = 0;
            foreach ($track_records as $track_record_line)
            {
                $number = $i + 1;
                if ($track_record_line->id == $track_record->id)
                {
                    break;
                }
                $i++;
            }
            if ($track_record->user_training->training->randomize && !$track_record->user_training->training->exam_locked)
            {
                $track_record->user_training->training->randomize = false;
            }
            if ($track_record->user_training->training->randomize && $track_record->module->type == 'Exam')
            {
                $number = 1;
                foreach ($track_records as $track_record_line)
                {
                    if ($track_record_line->duration != 0)
                    {
                        $number = $number + 1;
                    }
                }
            }
            
            $progress_bar_number = $number ? $number - 1 : $number;
            $progress_bar = round((100 / $count) * $progress_bar_number);
            $progress_bar = $count == $progress_bar_number ? 100 : $progress_bar;
            $data['progress_bar'] = $progress_bar;
            $data['progress_bar_count'] = "$number / $count";
            
            $documents = $this->unserialize($task->documents);
            $data['documents'] = $documents;
            Session::put('downloads', $documents);
            
            if ($track_record->task->data_type == 'scorm')
            {
                $scorm_manifest = ScromController::parse_manifest($data_path);
                if (array_key_exists('error', $scorm_manifest))
                {
                    $error = $scorm_manifest['error'];
                    $message = $scorm_manifest['message'];
                    return redirect()->back()->with($error, $message);
                }
                $scorm_data = ScromController::get_scorm_data($scorm_manifest, $track_record);
                $data['data_path'] = $scorm_manifest['manifest_path'];
                $data['scorm_manifest'] = $scorm_manifest;
                $data['scorm_data'] = $scorm_data;
                $data['scorm_debug'] = $request->debug ? true : false;
                if (($scorm_manifest['schema'] ?? null) === 'xAPI')
                {
                    $data['xapi_launch_context'] = ScromController::get_xapi_launch_context($track_record, $scorm_manifest);
                }
                
                if (!$track_record->scorm_data)
                {
                    $track_record->scorm_data = $scorm_data;
                    if ($track_record_id < 0)
                    {
                        $track_records[$track_record->id] = $track_record;
                        session()->put('track_records', $track_records);
                    }
                    else
                    {
                        $track_record->save();
                    }
                }
            }
            return view('train.exam', $data);
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * read
     */
    public function read(Request $request)
    {
        $data = [];

        $track_record_id = $request->track_record_id;
        if ($track_record_id < 0)
        {
            $next_track_record_id = false;
            $track_records = session()->get('track_records', []);
            $track_record = $track_records[$track_record_id] ?? false;

            $track_records_keys = array_keys($track_records);
            $track_record_index = array_search($track_record_id, $track_records_keys);
            if ($track_record_index !== false && isset($track_records_keys[$track_record_index + 1])) 
            {
                $next_track_record_id = $track_records_keys[$track_record_index + 1];
                $next_track_record = $track_records[$next_track_record_id];
            }
            $data['next_track_record_id'] = $next_track_record_id;
        }
        else
        {
            $track_record = TrackRecord::find($track_record_id);
            $track_records = TrackRecord::select('id')
                                    ->where('user_training_id', $track_record->user_training->id)
                                    ->where('module_id', $track_record->module->id)
                                    ->orderBy('module_order', 'asc')
                                    ->orderBy('task_order', 'asc')
                                    ->get();
        }

        if ($track_record) 
        {
            $data['track_record'] = $track_record;

            $task = $track_record->task;
            $data_path = $task->data_path;
            $data_path_name = "";
            if (in_array($task->data_type, array('image', 'video')))
            {
                $data_path = $this->unserialize($task->data_path);
                $data_path_name = array_keys($data_path);
                $data_path_name = end($data_path_name);
                $data_path = Storage::url(end($data_path));
            }
            $pdf_url = null;
            if (in_array($task->data_type, array('media')))
            {
                $data_path_name = $task->title;
                $data_path = $this->unserialize($task->data_path);

                // Retrouver le PDF original (non converti par Imagick) pour l'impression :
                // les images sont dans public/directories/{company}/{nom}/xx.jpg
                // et le PDF original dans public/documents/{company}/{nom}.pdf
                if (is_array($data_path) && !empty($data_path))
                {
                    $first_image = (string) reset($data_path);
                    if (strpos($first_image, '/directories/') !== false)
                    {
                        $pdf_path = str_replace('/directories/', '/documents/', dirname($first_image)) . '.pdf';
                        if (Storage::exists($pdf_path))
                        {
                            $pdf_url = Storage::url($pdf_path);
                        }
                    }
                }

                $new_data_path = [];
                foreach ($data_path as $key_data_path => $val_data_path)
                {
                    if (strpos($key_data_path, 'page-') === 0)
                    {
                        $key_data_path = str_replace('page-', '', $key_data_path);
                    }
                    if (strlen($key_data_path) == 5)
                    {
                        $key_data_path = str_pad($key_data_path, 6, '0', STR_PAD_LEFT);
                    }
                    $new_data_path[$key_data_path] = Storage::url($val_data_path);
                }
                $data_path = $new_data_path;
                ksort($data_path);
            }
            $data['task'] = $task;
            $data['data_path'] = $data_path;
            $data['data_path_name'] = $data_path_name;
            $data['pdf_url'] = $pdf_url;
            
            $last_start = strtotime('now');
            Session::put('last_start', $last_start);

            $count = count($track_records);
            $i = 0;
            foreach ($track_records as $track_record_line)
            {
                $number = $i + 1;
                if ($track_record_line->id == $track_record->id)
                {
                    break;
                }
                $i++;
            }
            
            $progress_bar_number = $number ? $number - 1 : $number;
            $progress_bar = round((100 / $count) * $progress_bar_number);
            $progress_bar = $count == $progress_bar_number ? 100 : $progress_bar;
            $data['progress_bar'] = $progress_bar;
            $data['progress_bar_count'] = "$number / $count";
            
            return view('train.read', $data);
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        if ($request->has('answer'))
        {
            $validation = ['answer' => 'required'];
            $request->validate($validation);
        }
        
        $answer_id = $request->input('answer');

        $last_start = Session::get('last_start');
        $last_stop = strtotime('now');

        $track_record_id = $request->input('track_record_id');

        $track_record = TrackRecord::find($track_record_id);
        if ($track_record) 
        {
            $task = $track_record->task;

            // Vérifier que le user_training existe toujours
            $user_training_rel = UserTraining::find($track_record->user_training_id);
            if (!$user_training_rel) {
                return redirect()->back()
                    ->with('error', __('message.training_not_found'));
            }

            $answer = is_array($answer_id) ? json_encode($answer_id) : $answer_id;
            $track_record->answer = $answer;

            // Sondage personnel (category_id = 5) — traitement spécifique
            $training = $user_training_rel->training;
            $is_survey = $training && $training->exists && $training->category_id == 5;
            if ($is_survey)
            {
                // Type Grade (answer_type 1) : stocker la note (1-5 ou ID de réponse)
                if ($task->answer_type == 1 && $answer_id)
                {
                    $track_record->answer_points = is_numeric($answer_id) ? abs((int)$answer_id) : 1;
                    $track_record->trainee = 3; // Marqué comme complété
                    $track_record->trainee_date = date('Y-m-d');
                }
                // Type Texte (answer_type 2) : stocker le commentaire
                elseif ($task->answer_type == 2)
                {
                    $comment = is_string($answer_id) ? $answer_id : ($request->input('answer_text') ?? '');
                    $track_record->comments = $comment;
                    $track_record->answer_points = $task->id; // Marquer comme répondu
                    $track_record->trainee = 3;
                    $track_record->trainee_date = date('Y-m-d');
                }
                // Pas de réponse type (tâche sans type) : juste marquer comme répondu
                else
                {
                    $track_record->answer_points = $task->id;
                    $track_record->trainee = 3;
                    $track_record->trainee_date = date('Y-m-d');
                }
            }

            if (!$is_survey && in_array($task->answer_type, array(2)))
            {
                if (!$answer_id)
                {
                    $answer_id = [];
                }
            }

            if (!$is_survey && in_array($task->answer_type, array(1, 4, 5, 6)))
            {
                foreach ($task->answers as $answer)
                {
                    if (in_array($task->answer_type, array(4, 5)))
                    {
                        if (($task->answer_type == 4 && $answer_id == $answer->id) || ($task->answer_type == 5 && $answer_id == $answer->answer))
                        {
                            if ($answer->correct == 1)
                            {
                                $track_record->answer_points = $answer_id;
                            }
                            else
                            {
                                $track_record->answer_points = -1 * $answer_id;
                            }
                            break;
                        }
                    }
                    else
                    {
                        if ($answer_id == $answer->id)
                        {
                            if ($answer->correct == 1)
                            {
                                $track_record->answer_points = $answer_id;
                            }
                            else
                            {
                                $track_record->answer_points = -1 * $answer_id;
                            }
                            break;
                        }
                    }
                }
            }

            if (!$is_survey && in_array($task->answer_type, array(2)))
            {
                $answer_ids = $answer_id;
                $answered = true;
                foreach ($task->answers as $answer)
                {
                    if ($answer->correct)
                    {
                        if (!in_array($answer->id, $answer_ids))
                        {
                            $answered = false;
                        }
                    }
                }

                $answer_value = 0;
                foreach ($answer_ids as $answer_id)
                {
                    $answer_value += $answer_id;
                }
                if ($answered)
                {
                    $track_record->answer_points = $answer_value;
                }
                else
                {
                    $track_record->answer_points = -1 * $answer_value;
                }
            }

            if (!$is_survey && in_array($task->answer_type, array(3)))
            {
                $answer_ids = $answer_id;
                $answered = true;
                foreach ($task->answers as $i => $answer)
                {
                    if (isset($answer_ids[$i]) && $answer_ids[$i] != $answer->id)
                    {
                        $answered = false;
                    }
                }
                
                $answer_value = 0;
                foreach ($answer_ids as $answer_id)
                {
                    $answer_value += $answer_id;
                }
                if ($answered)
                {
                    $track_record->answer_points = $answer_value;
                }
                else
                {
                    $track_record->answer_points = -1 * $answer_value;
                }
            }

            if (!$task->answer_type || !count($task->answers))
            {
                $track_record->answer_points = $track_record->task->id;
            }

            // CUMUL du temps : on additionne le temps de la session courante à la
            // durée déjà accumulée (notamment via recordTime lors de sorties
            // précédentes), pour que le "Temps pris" reflète le temps total réel.
            $session_duration = max(0, $last_stop - $last_start);

            $track_record->last_start = $last_start;
            $track_record->last_stop = $last_stop;
            $track_record->duration = (int) $track_record->duration + $session_duration;
            $track_record->save();

            $user_training_module = UserTrainingModule::where('user_training_id', $track_record->user_training_id)
                                                    ->where('module_id', $track_record->module_id)
                                                    ->first();
            if (!$user_training_module)
            {
                $user_training_module = new UserTrainingModule();
                $user_training_module->user_training_id = $track_record->user_training_id;
                $user_training_module->module_id = $track_record->module_id;
                $user_training_module->type = $track_record->module->type;
                $user_training_module->score = -1;
                $user_training_module->save();
            }

            $task_track_records = TrackRecord::where('user_training_id', $track_record->user_training_id)
                                            ->where('module_id', $track_record->module_id)
                                            ->get();
            $score = count($task_track_records);
            $completed_module = $score;
            foreach ($task_track_records as $task_track_record)
            {
                if ($task_track_record->answer_points <= -1)
                {
                    $score--;
                }

                if ($task_track_record->answer_points == -1)
                {
                    $completed_module--;
                }
            }
            
            $user_training_module->completion_date = null;
            if ($completed_module == count($task_track_records))
            {
                $user_training_module->completion_date = date('Y-m-d');
            }
            $user_training_module->score = round($score / count($task_track_records), 2) * 100;
            $user_training_module->save();

            $user_training = UserTraining::find($track_record->user_training_id);
            if (!$user_training) {
                return redirect()->back()
                    ->with('error', __('message.training_not_found'));
            }
            $completed_info = AppController::completed_info($user_training);
            $completed = $completed_info['completed'];
            $date = $completed_info['date'];
            $duration = $completed_info['duration'];
            // Garde anti-doublon : ne pas ré-attribuer d'attestation/certification si elle
            // existe déjà (évite les étoiles multiples lors d'un rechargement/re-soumission).
            // La réassignation reste possible (remet attestation/certification à 0 au préalable).
            $already_attested = ($user_training->attestation && $user_training->attest_date)
                || ($user_training->certification && $user_training->cert_date);
            if ($completed && $date && (!$already_attested || $user_training->reassigned))
            {
                $assigned_training = AssignedTraining::where('user_training_id', $user_training->id)->first();
                AppController::save_training($user_training, $assigned_training, $this->user->id, $date);
                if ($user_training->reassigned)
                {
                    TrackRecordController::reassign($user_training);
                }
            }
            $answer_id = abs($track_record->answer_points);
            if ($answer_id) 
            {
                $answer = Answer::find($answer_id);
                if ($answer)
                {
                    $feedback = $answer->feedback ?? '';
                    Session::put('answer_feedback', $feedback);
                }
            }
            if ($track_record->answer_points && $track_record->answer_points > -1)
            {
                Session::put('answer', 'OK');
            }
            else
            {
                Session::put('answer', 'KO');
            }
            
            if (!$request->has('answer') && (!$track_record->task->answer_type || !count($track_record->task->answers)))
            {
                Session::put('answer', 'OK');
            }

            
            $today = date('Y-m-d');
            $hasCertificationToday = $user_training->certification == 1 && !empty($user_training->cert_date) && $user_training->cert_date === $today;
            $hasAttestationToday = $user_training->attestation == 1 && !empty($user_training->attest_date) && $user_training->attest_date === $today;

            if ($hasCertificationToday || $hasAttestationToday) {
                $this->sendNotification($user_training, Notification::NOTIFY_ON_COMPLETED);
            }

            if (count($track_record->task->answers) && $track_record->module->type != 'Exam')
            {
                return redirect()->route('track-record.exam', [$locale, $track_record_id])->with('success', __('message.successfully_registered'));
                /*
                if ($track_record->user_training->training->randomize && $track_record->module->type == 'Exam')
                {
                    return redirect()->route('track-record.randomize', [$locale, $track_record_id])->with('success', __('message.successfully_registered'));
                }
                else
                {
                    return redirect()->route('track-record.exam', [$locale, $track_record_id])->with('success', __('message.successfully_registered'));
                }
                */
            }
            else
            {
                return redirect()->route('track-record.next-get', [$locale, $track_record_id])->with('success', __('message.successfully_registered'));
            }
        }
        else 
        {
            $this->not_found();
        }
    }

    /**
     * store_read
     */
    public function store_read(Request $request, $locale)
    {
        $trainee = $request->input('trainee', 0);

        $last_start = Session::get('last_start');
        $last_stop = strtotime('now');

        $track_record_id = $request->input('track_record_id');

        $track_record = TrackRecord::find($track_record_id);
        if ($track_record) 
        {
            // CUMUL du temps (cohérent avec store/stop/recordTime).
            $session_duration = max(0, $last_stop - $last_start);

            $track_record->trainee = $trainee;
            $track_record->last_start = $last_start;
            $track_record->last_stop = $last_stop;
            $track_record->duration = (int) $track_record->duration + $session_duration;
            $track_record->save();

            $user_training = $track_record->user_training;

            foreach ($user_training->track_records as $track_record_line)
            {
                if (!$track_record_line->trainee)
                {
                    $track_record_line->trainee = $trainee;
                    if (!$track_record_line->last_start)
                    {
                        $track_record_line->last_start = $last_start;
                    }
                    if (!$track_record_line->last_stop)
                    {
                        $track_record_line->last_stop = $track_record_line->last_start;
                    }
                    $track_record_line->save();
                }
            }
            
            $user_training_id = $user_training->id;
            $completed_info = AppController::completed_info($user_training);
            $completed = $completed_info['completed'];
            $date = $completed_info['date'];
            $duration = $completed_info['duration'];
            // Garde anti-doublon : ne pas ré-attribuer d'attestation/certification si elle
            // existe déjà (évite les étoiles multiples lors d'un rechargement/re-soumission).
            $already_attested = ($user_training->attestation && $user_training->attest_date)
                || ($user_training->certification && $user_training->cert_date);
            if ($completed && $date && (!$already_attested || $user_training->reassigned))
            {
                $assigned_training = AssignedTraining::where('user_training_id', $user_training->id)->first();
                AppController::save_training($user_training, $assigned_training, $this->user->id, $date);
                if ($user_training->reassigned)
                {
                    TrackRecordController::reassign($user_training);
                }
            }
            
            if ($track_record->trainee)
            {
                if (session()->get('live_reading_id', false))
                {
                    // return redirect()->route('training.live-reading.index', [$locale])->with('success', __('message.successfully_registered'));
                    $liveReadingController = new LiveReadingController($request);
                    $result_live_reading = $liveReadingController->redirect_live_reading($locale);
                    if ($result_live_reading)
                    {
                        return $result_live_reading;
                    }
                }
                else
                {
                    return redirect()->route('track-record.view', [$locale, $user_training_id])->with('success', __('message.successfully_registered'));
                }
            }
            else
            {
                return redirect()->route('track-record.read', [$locale, $track_record_id])->with('success', __('message.successfully_registered'));
            }
        }
        else 
        {
            $this->not_found();
        }
    }

    /**
     * stop
     */
    public function stop(Request $request, $locale)
    {
        Session::put('answer', 'STOP');

        $last_start = Session::get('last_start');
        $last_stop = strtotime('now');

        $track_record_id = $request->input('track_record_id');

        $track_record = TrackRecord::find($track_record_id);
        if ($track_record) 
        {
            // CUMUL du temps : additionner le temps de la session courante à la
            // durée déjà accumulée (cohérent avec store/recordTime).
            $session_duration = max(0, $last_stop - $last_start);

            $track_record->last_start = $last_start;
            $track_record->last_stop = $last_stop;
            $track_record->duration = (int) $track_record->duration + $session_duration;
            $track_record->save();

            $user_training_id = $track_record->user_training->id;

            if (session()->get('live_reading_id', false))
            {
                return redirect()->route('training.live-reading.index', [$locale]);
            }

            return redirect()->route('track-record.view', [$locale, $user_training_id])->with('success', __('message.successfully_registered'));
        }
        else 
        {
            $this->not_found();
        }
    }

    /**
     * recordTime
     *
     * Enregistre le temps passé sur la tâche courante SANS redirection.
     * Destiné à être appelé via navigator.sendBeacon() lorsque l'utilisateur
     * quitte la page (bouton Précédent du navigateur, fermeture d'onglet) sans
     * soumettre le formulaire. On ne touche qu'à la durée/last_stop pour ne pas
     * écraser la réponse (answer_points) ni l'état d'avancement.
     */
    public function recordTime(Request $request, $locale)
    {
        $last_start = Session::get('last_start');
        $last_stop = strtotime('now');

        $track_record_id = $request->input('track_record_id');
        $track_record = TrackRecord::find($track_record_id);

        if (!$track_record || !$last_start) {
            return response()->json(['success' => false], 200);
        }

        // Sécurité multi-tenant : la tâche doit appartenir à la compagnie courante.
        try {
            $this->check_company($track_record->user_training);
        } catch (\Throwable $e) {
            return response()->json(['success' => false], 200);
        }

        // Temps réellement passé sur cette tâche durant la session courante.
        $session_duration = max(0, $last_stop - $last_start);

        if ($session_duration > 0) {
            // CUMUL : on AJOUTE le temps de la session courante à la durée déjà
            // accumulée sur la tâche (au lieu de l'écraser), pour que le "Temps pris"
            // reflète bien tâche1 + tâche2 + ... et le temps cumulé par tâche.
            $track_record->last_start = $last_start;
            $track_record->last_stop = $last_stop;
            $track_record->duration = (int) $track_record->duration + $session_duration;
            $track_record->save();

            // Réinitialiser le point de départ pour éviter de recompter ce segment
            // lors d'un éventuel second appel (ex. pagehide puis beforeunload).
            Session::put('last_start', $last_stop);
        }

        return response()->json(['success' => true], 200);
    }

    /**
     * next
     */
    public function next(Request $request, $locale)
    {
        $liveReadingController = new LiveReadingController($request);
        $result_live_reading = $liveReadingController->redirect_live_reading($locale);
        if ($result_live_reading)
        {
            return $result_live_reading;
        }

        Session::put('answer', 'NEXT');

        $track_record_id = $request->input('track_record_id') ? : $request->track_record_id;

        $track_record = TrackRecord::find($track_record_id);
        if ($track_record) 
        {
            $user_training = UserTraining::find($track_record->user_training_id);
            if (!$user_training) {
                return redirect()->back()
                    ->with('error', __('message.training_not_found'));
            }

            $training = $user_training->training;
            if ($training && $training->exists && $training->randomize && $track_record->module->type == 'Exam' && $training->exam_locked)
            {
                $next_track_record_id = false;
                $next_track_record_object = false;
                $next_track_record = TrackRecord::select('*')
                                            ->where('user_training_id', $user_training->id)
                                            ->where('module_id', $track_record->module->id)
                                            // ->where('answer_points', '<=', 0)
                                            ->where('duration', '=', 0)
                                            ->inRandomOrder()
                                            ->first();
                if ($next_track_record)
                {
                    $next_track_record_id = $next_track_record->id;
                    $next_track_record_object = $next_track_record;
                }
            }
            else 
            {
                $next_track_records = TrackRecord::select('id', 'module_id')
                                        ->where('user_training_id', $user_training->id)
                                        ->orderBy('module_order', 'asc')
                                        ->orderBy('task_order', 'asc')
                                        ->get();
                $next_track_record_id = false;
                $next_track_record_object = false;
                $next = false;
                foreach ($next_track_records as $i => $next_track_record)
                {
                    if ($next_track_record->id == $track_record->id)
                    {
                        $next = $i + 1;
                    }
                    if ($i === $next)
                    {
                        $next_track_record_id = $next_track_record->id;
                        $next_track_record_object = $next_track_record;
                    }
                }
            }

            if ($next_track_record_id)
            {
                if ($track_record->module->id == $next_track_record_object->module->id)
                {
                    if ($training && $training->exists && $training->randomize && $track_record->module->type == 'Exam' && $training->exam_locked)
                    {
                        return redirect()->route('track-record.randomize', [$locale, $next_track_record_id]);
                    }
                    else
                    {
                        return redirect()->route('track-record.exam', [$locale, $next_track_record_id])->with('success', __('message.successfully_registered'));
                    }
                }
                else
                {
                    return redirect()->route('track-record.review', [$locale, $user_training->id, $track_record->module->id])->with('success', __('message.successfully_registered'));
                }
            }
            else
            {
                return redirect()->route('track-record.review', [$locale, $user_training->id, $track_record->module->id])->with('success', __('message.successfully_registered'));
                /*
                if ($track_record->module->type == 'Exam')
                {
                    return redirect()->route('track-record.review', [$locale, $user_training->id, $track_record->module->id])->with('success', __('message.successfully_registered'));
                }
                else
                {
                    return redirect()->route('track-record.view', [$locale, $user_training->id])->with('success', __('message.successfully_registered'));
                }
                */
            }
        }
        else 
        {
            $this->not_found();
        }
    }

    /**
     * review
     */
    public function review(Request $request, $locale)
    {
        $liveReadingController = new LiveReadingController($request);
        $result_live_reading = $liveReadingController->redirect_live_reading($locale);
        if ($result_live_reading)
        {
            return $result_live_reading;
        }

        $data = [];

        Session::put('answer', 'REVIEW');

        $user_training_id = $request->user_training_id;
        $module_id = $request->module_id;

        $track_records = TrackRecord::where('user_training_id', $user_training_id)
                                ->where('module_id', $module_id)
                                // ->where('question', '!=', '')
                                // ->whereNotNull('question')
                                ->orderBy('task_order', 'asc')
                                ->get();
        if (count($track_records)) 
        {
            $count_question = count($track_records);
            $count_score_module = 0;
            $module_question_ok = true;

            $track_record = $track_records[0];

            if (!$track_record->user_training) {
                return redirect()->back()
                    ->with('error', __('message.training_not_found'));
            }

            // Récupérer le seuil de réussite configuré dans la formation (pas de valeur codée en dur)
            $training = $track_record->user_training->training;
            $passing_grade = ($training && $training->threshold > 0) ? (int) $training->threshold : 80;

            foreach ($track_records as $tr)
            {
                if ($tr->answer_points <= -1)
                {
                    $module_question_ok = false;
                }
                else
                {
                    $count_score_module++;
                }
            }
            if ($count_question == $count_score_module)
            {
                $score_module = 100;
            }
            else
            {
                $score_module = round(($count_score_module * 100) / $count_question, 0);
            }
            $module_exam_ok = $score_module >= $passing_grade;
            $style_score_module = $module_exam_ok ? 'text-success' : 'text-danger';
            $style_passing_grade = 'text-success';

            $completed_info = AppController::completed_info($track_record->user_training);
            $score = $completed_info['score'];
            $completed = $completed_info['completed'];

            $data['completed_training'] = $score >= $passing_grade && $completed;
            $data['training_score'] = $score;
            $data['module_question_ok'] = $module_question_ok;
            $data['module_exam_ok'] = $module_exam_ok;
            $data['track_records'] = $track_records;
            $data['user_training'] = $track_record->user_training;
            $data['module'] = $track_record->module;
            $data['score_module'] = '<span class="fs-9 ' . $style_score_module . '">' . $score_module . '%</span>';
            $data['passing_grade'] = '<span class="fs-8 ' . $style_passing_grade . '">' . $passing_grade . '%</span>';

            // Section pour envoyer un email si la formation est réussie (seulement pour APSM-F et APSM-FI-25)
            // Pour les formations APSM, envoyer l'email dès que la formation est complétée
            // Si la formation a des examens, vérifier aussi que le score >= 80%
            // Les modules Theory et Exercise n'ont pas de score, donc on envoie l'email dès qu'ils sont complétés
            if ($track_record->user_training->training && $track_record->user_training->training->prefix) {
                
                $training_prefix = $track_record->user_training->training->prefix;
                
                // Vérifier si le préfixe commence par "APSM-F" OU est exactement "APSM-FI-25"
                if ($training_prefix === 'APSM-FI-25' || str_starts_with($training_prefix, 'APSM-F')) {
                    // Vérifier si la formation a des modules d'examen
                    $has_exam_modules = $track_record->user_training->training->modules()
                        ->where('type', 'Exam')
                        ->exists();
                    
                    // Si la formation est complétée ET (elle n'a pas d'examens OU le score >= 80%)
                    if ($completed && (!$has_exam_modules || $score >= 80)) {
                        try {
                            // Récupérer l'utilisateur
                            $user = $track_record->user_training->user;
                          
                            // Test : Envoyer l'email directement au lieu d'utiliser les queues
                            try {
                                // Construire la liste des destinataires (email et email2)
                                $recipients = array_filter([$user->email, $user->email2]);
                                
                                // Envoyer l'email de félicitations avec le certificat
                                // Les destinataires sont également définis dans la méthode envelope() du mailable
                                Mail::to($recipients)->send(new ApsmTrainingEmail(
                                    $user, 
                                    $track_record->user_training->training, 
                                    $score_module,
                                    $track_record->user_training
                                ));
                                
                                // Log de l'envoi d'email réussi
                                \Log::info('Email de réussite APSM-F envoyé directement à ' . implode(', ', $recipients) . ' - Formation: ' . $track_record->user_training->training->name);
                                
                            } catch (\Exception $e) {
                                // Log de l'erreur d'envoi d'email
                                \Log::error('Erreur lors de l\'envoi de l\'email de réussite APSM-F: ' . $e->getMessage());
                            }
                            
                        } catch (\Exception $e) {
                            // Log de l'erreur d'envoi d'email
                            \Log::error('Erreur lors de l\'envoi de l\'email de réussite APSM-F: ' . $e->getMessage());
                        }
                    }
                }
            }

            return view('train.review', $data);
        }
        else 
        {
            $user_training = UserTraining::find($user_training_id);
            $module = Module::find($module_id);

            if (!$user_training) {
                return redirect()->back()
                    ->with('error', __('message.training_not_found'));
            }

            $completed_info = AppController::completed_info($user_training);
            $score = $completed_info['score'];
            $completed = $completed_info['completed'];

            $passing_threshold = ($user_training->training && $user_training->training->threshold > 0)
                ? (int) $user_training->training->threshold
                : 80;

            $data['completed_training'] = $score >= $passing_threshold && $completed;
            $data['training_score'] = $score;
            $data['module_question_ok'] = true;
            $data['user_training'] = $user_training;
            $data['module'] = $module;
            $data['track_records'] = [];

            return view('train.review', $data);
        }
    }



    /**
     * store_documents
     */
    public function store_documents(Request $request, $locale)
    {
        $user_training_id = $request->input('user_training_id');
        $user_training = UserTraining::find($user_training_id);

        if ($user_training)
        {
            if ($request->hasFile('documents')) 
            {
                $file_paths = $this->store_files($request->file('documents'), 'documents');
                $user_training->documents = serialize($file_paths);
                $user_training->save();

                $this->sendNotification($user_training, Notification::NOTIFY_ON_DOCUMENT_ATTACHED);
            }

            return redirect()->route('track-record.view', [$locale, $user_training->id])->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * create_track_record
     */
    public static function create_track_record($user_training, $module, $task)
    {
        $track_record = new TrackRecord();
        $track_record->user_training_id = $user_training->id;
        $track_record->module_id = $module->id;
        $track_record->module_order = $module->pivot->order;
        $track_record->module_name = $module->name;
        $track_record->task_id = $task->id;
        $track_record->task_order = $task->order;
        $track_record->task_title = $task->title;
        $track_record->task_data_path = $task->data_path;
        $track_record->data_type = $task->data_type;
        $track_record->trainee = 0;
        $track_record->instructor = 0;
        $track_record->supervisor = 0;
        $track_record->question = $task->question;
        $track_record->answer_type = $task->answer_type;
        $track_record->answer_points = -1;
        $track_record->task_duration = $task->duration;

        if ($user_training->training->category_id == 2 && $user_training->training->rev)
        {
            $exist_track_record = TrackRecord::select('track_record.last_start', 'track_record.last_stop')
                ->leftJoin('user_training', 'user_training.id', '=', 'track_record.user_training_id')
                ->where('track_record.module_id', $module->id)
                ->where('track_record.task_id', $task->id)
                ->where('track_record.trainee', 1)
                ->where('track_record.user_training_id', '!=', $user_training->id)
                ->where('user_training.user_id', $user_training->user_id)
                ->orderBy('track_record.id', 'desc')
                ->first();
            if ($exist_track_record)
            {
                $track_record->last_start = $exist_track_record->last_start;
                $track_record->last_stop = $exist_track_record->last_stop;
                $track_record->trainee = $exist_track_record->trainee;
            }
        }

        $track_record->save();

        foreach ($task->answers as $answer)
        {
            $track_record_answer = new TrackRecordAnswer();
            $track_record_answer->track_record_id = $track_record->id;
            $track_record_answer->answer = $answer->answer;
            $track_record_answer->correct = $answer->correct;
            $track_record_answer->feedback = $answer->feedback;
            $track_record_answer->filename = $answer->filename;
            $track_record_answer->filepath = $answer->filepath;
            $track_record_answer->save();
        }

        return $track_record;
    }

    /**
     * reassign
     */
    public static function reassign($user_training, $training_id=false)
    {
        if ($training_id)
        {
            $completed_assigned_trainings = AssignedTraining::where('user_id', $user_training->user_id)
                    ->where('training_id', $training_id)
                    ->where('user_training_id', '!=', $user_training->id)
                    ->get();
            $reassign_user_trainings = [];
            foreach ($completed_assigned_trainings as $completed_assigned_training)
            {
                $completed_user_training = $completed_assigned_training->user_training;
                if ($completed_user_training->exists())
                {
                    $reassign_user_trainings[] = $completed_user_training;
                }
            }
        }
        else 
        {
            $reassign_user_trainings = UserTraining::where('training_id', $user_training->training_id)
                ->where('user_id', $user_training->user_id)
                ->where('id', '!=', $user_training->id)
                ->get();
        }
        
        $attestation = 0;
        $certification = 0;
        $prev_attestations = Controller::unserialize_static($user_training->prev_attestations);
        foreach ($reassign_user_trainings as $reassign_user_training)
        {
            $attestation += $reassign_user_training->attestation;
            $certification += $reassign_user_training->certification;
            UserTrainingController::destroy_related($reassign_user_training, false, true);
            $reassign_prev_attestations = Controller::unserialize_static($reassign_user_training->prev_attestations);
            $prev_attestations = array_merge($prev_attestations, $reassign_prev_attestations);
        }

        $user_training->attestation = $user_training->attestation + $attestation;
        $user_training->certification = $user_training->certification + $certification;
        sort($prev_attestations);
        $user_training->prev_attestations = serialize($prev_attestations);
        $user_training->reassigned = 0;

        $user_training = AppController::set_result_trainer($user_training);
        
        $user_training->save();
    }

    public function validateModule(Request $request, string $locale, int $module_id, int $user_training_id)
    {
        // Get all track records for this module and user training
        $trackRecords = TrackRecord::where('module_id', $module_id)
            ->where('user_training_id', $user_training_id)
            ->get();

        $userTraining = UserTraining::find($user_training_id);
        $wasBookletCompletedByInstructor = $userTraining
            ? BookletNotificationService::isBookletCompletedByInstructor($userTraining)
            : false;

        $isSupervisor = Supervisor::where('user_training_id', $user_training_id)
            ->where('user_id', $this->user->id)
            ->exists();
            
        $isInstructor = Instructor::where('user_training_id', $user_training_id)
            ->where('user_id', $this->user->id)
            ->exists();

        $requiresTrainerSelection = $isSupervisor && $userTraining
            && BookletNotificationService::requiresTrainerSelectionForSupervisorModule($userTraining, $module_id);
        $wasBookletFullyCompleted = $userTraining
            ? BookletNotificationService::isBookletFullyCompleted($userTraining)
            : true;

        if ($requiresTrainerSelection) {
            if (!$request->isMethod('post')) {
                return redirect()->back()->with('error', __('app.trainer_required_before_confirming_last_task'));
            }

            if (!$request->filled('trainer_id')) {
                return redirect()->back()->with('error', __('app.trainer_required_before_confirming_last_task'));
            }

            $request->validate([
                'trainer_id' => 'required|exists:users,id',
            ]);

            $trainerId = BookletNotificationService::resolveTrainerIdForUser(
                (int) $request->trainer_id,
                (int) $this->company->id
            );

            if ($trainerId <= 0) {
                return redirect()->back()->with('error', __('app.trainer_required_before_confirming_last_task'));
            }

            BookletNotificationService::saveAttestorTrainer($userTraining, $trainerId);
        }

        foreach ($trackRecords as $trackRecord) {
            // Only update if trainee hasn't already validated
            if($isSupervisor){
                if ($trackRecord->supervisor !== 1) {
                    $trackRecord->supervisor = 1; // Set to "mastered" status
                }
                $trackRecord->supervisor_id = $this->user->id;
                $trackRecord->supervisor_date = date('Y-m-d H:i:s');
                $trackRecord->save();
            }

            if($isInstructor){
                if ($trackRecord->instructor !== 1) {
                    $trackRecord->instructor = 1; // Set to "mastered" status
                }
                $trackRecord->instructor_id = $this->user->id;
                $trackRecord->instructor_date = date('Y-m-d H:i:s');
                $trackRecord->save();
            }
        }

        if ($isInstructor && $userTraining && !$wasBookletCompletedByInstructor) {
            BookletNotificationService::notifySupervisorsInstructorCompleted($userTraining->fresh());
        }

        if ($userTraining) {
            BookletNotificationService::notifyAttestorIfJustFullyCompleted($userTraining, $wasBookletFullyCompleted);
        }

        return redirect()->back()->with('success', __('All tasks in module have been validated'));
    }

    public function test($locale, Request $request, TrackRecord $track_record)
    {
        $isTrainee = false;
        $isInstructor = false;
        $isSupervisor = false;

        // Check if user is an instructor for this training
        $isInstructor = Instructor::where('user_training_id', $track_record->user_training_id)
            ->where('user_id', $this->user->id)
            ->exists();

        $isSupervisor = Supervisor::where('user_training_id', $track_record->user_training_id)
            ->where('user_id', $this->user->id)
            ->exists();

        $isTrainee = $track_record->user_training->user_id === $this->user->id;


        $userID = $this->user->id;
        $trainee = UserTraining::find($track_record->user_training_id);
        $instructors = Instructor::where('user_training_id', $track_record->user_training_id)->get();
        $supervisors = Supervisor::where('user_training_id', $track_record->user_training_id)->get();

        // Logic for checkboxes and user roles

        $tasks = TrackRecord::where('user_training_id', $track_record->user_training_id)
            ->where('module_id', $track_record->module_id)
            ->orderBy('task_order')
            ->get();

        // Déterminez la première et la dernière tâche
        $firstTask = $tasks->first();
        $lastTask = $tasks->last();

        $nextTaskOrder = $track_record->task_order + 1;
        $nextTask = TrackRecord::where(['user_training_id' => $track_record->user_training_id])
            ->where(['module_id' => $track_record->module_id])
            ->where(['task_order' => $nextTaskOrder])
            ->first();

        $prevTaskOrder = $track_record->task_order - 1;
        $prevTask = TrackRecord::where(['user_training_id' => $track_record->user_training_id])
            ->where(['module_id' => $track_record->module_id])
            ->where(['task_order' => $prevTaskOrder])
            ->first();

        //    Déterminez le nom de la tâche courante
        if ($track_record->id == $firstTask->id) {
            $currentTaskName = 'first_task';
        } elseif (!$nextTask) {
            $currentTaskName = 'last_task';
        } else {
            $currentTaskName = 'next_task';
        }

        // Déterminer la page d'origine pour le bouton arrêter
        $from = $request->input('from', 'user-training.trainee');
        $returnRoute = 'user-training.trainee';
        $returnParams = [$locale, $track_record->user_training_id];
        
        if ($from === 'user-training.manage-trainee') {
            $returnRoute = 'user-training.manage-trainee';
        }

        if($request->isMethod('post')) {
            $wasBookletCompletedByTrainee = false;
            $wasBookletCompletedByInstructor = false;
            $wasBookletFullyCompleted = BookletNotificationService::isBookletFullyCompleted($track_record->user_training);

            // if($isTrainee){
            //     $validated = $request->validate([
            //         'trainee' => 'integer',
            //         'comments' => 'string',
            //     ]);
            // }else if($isInstructor){
            //     $validated = $request->validate([
            //         'instructor' => 'integer|nullable',
            //         'comments2' => 'string',
            //     ]);
            // }else{
            //     $validated = $request->validate([
            //         'supervisor' => 'integer|nullable',
            //         'comments3' => 'string',
            //     ]);
            // }

            if($isTrainee){
                $user_training = $track_record->user_training;
                $wasBookletCompletedByTrainee = BookletNotificationService::isBookletCompletedByTrainee($user_training);

                $track_record->trainee = $request->trainee;
                $track_record->trainee_date = date('Y-m-d H:i:s');
                $track_record->comments = $request->comments;
            } else if($isInstructor){
                $user_training = $track_record->user_training;
                $wasBookletCompletedByInstructor = BookletNotificationService::isBookletCompletedByInstructor($user_training);

                $track_record->instructor = $request->instructor ?? 0;
                $track_record->instructor_id = $this->user->id;;
                $track_record->instructor_date = date('Y-m-d H:i:s');
                $track_record->comments2 = $request->comments2;
            } else if($isSupervisor){
                $user_training = $track_record->user_training;
                $requiresTrainerSelection = BookletNotificationService::requiresTrainerSelectionForSupervisor($track_record);
                $wantsToConfirm = ($request->supervisor ?? 0) == 1;

                if ($requiresTrainerSelection && $request->filled('trainer_id')) {
                    $request->validate([
                        'trainer_id' => 'required|exists:users,id',
                    ]);

                    $trainerId = BookletNotificationService::resolveTrainerIdForUser(
                        (int) $request->trainer_id,
                        (int) $this->company->id
                    );

                    if ($trainerId > 0) {
                        BookletNotificationService::saveAttestorTrainer($user_training, $trainerId);
                    }
                }

                if ($requiresTrainerSelection && $wantsToConfirm && !$request->filled('trainer_id')) {
                    return redirect()->back()->withInput()->with('error', __('app.trainer_required_before_confirming_last_task'));
                }

                $track_record->supervisor = $request->supervisor ?? 0;
                $track_record->supervisor_id = $this->user->id;
                $track_record->supervisor_date = date('Y-m-d H:i:s');
                $track_record->comments3 = $request->comments3;
            }
            if ($track_record->save()) {
                if ($isTrainee && !$wasBookletCompletedByTrainee) {
                    BookletNotificationService::notifyInstructorsTraineeCompleted($track_record->user_training->fresh());
                }

                if ($isInstructor && !$wasBookletCompletedByInstructor) {
                    BookletNotificationService::notifySupervisorsInstructorCompleted($track_record->user_training->fresh());
                }

                BookletNotificationService::notifyAttestorIfJustFullyCompleted(
                    $track_record->user_training,
                    $wasBookletFullyCompleted
                );

                if ($nextTask) {
                    $from = $request->input('from', 'user-training.trainee');
                    return redirect()->route('track-record.test', [$locale, $nextTask, 'from' => $from]);
                }
            }

            return redirect()->route($returnRoute, $returnParams);
        }

        $requiresTrainerSelection = $isSupervisor
            && BookletNotificationService::requiresTrainerSelectionForSupervisor($track_record);
        $trainers = $requiresTrainerSelection
            ? BookletNotificationService::getAttestorTrainerUsers((int) $this->company->id)
            : collect();
        $selectedTrainerId = old('trainer_id', '');
        if ($selectedTrainerId === '' && !empty($track_record->user_training->booklet_attestor_trainer_id)) {
            $attestorTrainer = Trainer::find($track_record->user_training->booklet_attestor_trainer_id);
            $selectedTrainerId = $attestorTrainer?->user_id ?? '';
        }

        return view('train.test', compact(
            'track_record',
            'isTrainee',
            'isInstructor',
            'isSupervisor',
            'nextTask',
            'prevTask',
            'currentTaskName',
            'returnRoute',
            'returnParams',
            'requiresTrainerSelection',
            'trainers',
            'selectedTrainerId'
        ));
    }

    public function sendNotification($user_training, $notify_on)
    {
        // ici, cherche si une notification est programmer pour le formation, l'user, on upload un document, envoyer une notification
        Notification::dispatchScheduled($user_training, (int) $notify_on);
    }
    
    public function download_document($locale, $user_training_id, $filename)
    {
        $user_training = UserTraining::find($user_training_id);
        
        if (!$user_training) {
            abort(404, __('message.not_found'));
        }

        $decodedFilename = rawurldecode($filename);
        
        // Utiliser le helper générique pour éviter les erreurs d'unserialize
        $documents = $this->unserialize($user_training->documents);
        
        if (!is_array($documents) || !array_key_exists($decodedFilename, $documents)) {
            abort(404, __('message.file_not_found'));
        }
        
        $filePath = $documents[$decodedFilename];
        
        if (!Storage::exists($filePath)) {
            abort(404, __('message.file_not_found'));
        }
        
        return Storage::download($filePath, $decodedFilename);
    }
}
