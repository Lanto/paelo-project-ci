<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Form;
use App\Models\UserForm;
use App\Models\UserTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrainController extends Controller
{
    /**
     * index
     */
    public function index(Request $request, $locale)
    {
        $data = array();

        $category_id = $request->category_id;
        $category = Category::find($category_id);

        if ($category)
        {
            $data['tutorial_video'] = $this->get_tutorial_video($category, $locale);
            $data['category'] = $category;
            $user_trainings = [];
            if (in_array($category_id, [7, 9]))
            {
                $user_forms = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_meeting', 0)
                                    ->where(function ($query) {
                                        $query->where('forms.is_supervisor', 0)
                                            ->orWhere(function ($supervisorQuery) {
                                                $supervisorQuery->where('forms.is_supervisor', 1)
                                                    ->where('user_forms.trainee_can_view', 1);
                                            });
                                    })
                                    ->get();
                // Formulaires de rencontre originaux (vierges - non complétés)
                $meeting_user_forms_original = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 0)
                                    ->where('forms.is_meeting', 1)
                                    ->where('user_forms.completed', 0)
                                    ->get();
                
                // Formulaires de rencontre remplis (complétés) - exclure les archivés
                $meeting_user_forms_completed = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 0)
                                    ->where('forms.is_meeting', 1)
                                    ->where('user_forms.completed', 1)
                                    ->where('user_forms.is_archived', 0)
                                    ->get();
                // Formulaires de superviseur assignés à l'utilisateur (affichés dans "Formulaire original")
                // Inclut :
                // 1. Les formulaires assignés qui n'ont jamais été sauvegardés (answers NULL ou vide)
                // 2. Les formulaires assignés qui ont été soumis (is_submitted = 1)
                // EXCLUT les formulaires sauvegardés mais non soumis (brouillons) - ceux-ci vont dans le 2ème tableau
                // IMPORTANT: On utilise innerJoin pour s'assurer qu'on ne récupère que les formulaires qui existent dans user_forms
                $supervisor_user_forms = UserForm::select('user_forms.*')
                                    ->join('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 1)
                                    ->where(function($query) {
                                        // Formulaires jamais sauvegardés (answers NULL ou vide) et non complétés
                                        $query->where(function($q) {
                                            $q->whereNull('user_forms.answers')
                                              ->orWhere('user_forms.answers', '');
                                        })->where(function($q) {
                                            $q->where('user_forms.completed', 0)
                                              ->orWhereNull('user_forms.completed');
                                        });
                                    })
                                    ->orderBy('user_forms.id', 'DESC')
                                    ->get();
                $supervisor_forms = [];
                $users_supervisor_user_forms = [];
                $is_supervisor = false;
                if (in_array($this->user->role_user->role->id, [1, 2]))
                {
                    $is_supervisor = true;
                    // Récupérer les IDs des formulaires déjà assignés à l'utilisateur
                    $assigned_form_ids = UserForm::where('user_id', $this->user->id)
                                                ->where('category_id', $category_id)
                                                ->where('active', 1)
                                                ->pluck('form_id')
                                                ->toArray();
                    // Formulaires de superviseur disponibles mais NON assignés à l'utilisateur
                    // (pour permettre aux superviseurs de créer de nouveaux formulaires)
                    $supervisor_forms_query = Form::where('company_id', $this->company->id)
                                            ->where('category_id', $category_id)
                                            ->where('is_supervisor', 1);
                    // Exclure les formulaires déjà assignés
                    if (count($assigned_form_ids) > 0) {
                        $supervisor_forms_query->whereNotIn('id', $assigned_form_ids);
                    }
                    $supervisor_forms = $supervisor_forms_query->get();
                    // Formulaires de superviseur sauvegardés mais NON SOUMIS (affichés dans "Formulaire de l'utilisateur pas encore soumis")
                    // Inclut les formulaires assignés qui ont été sauvegardés (answers non vide) mais non soumis
                    // ET les formulaires créés directement par le superviseur via fill
                    // IMPORTANT: On utilise innerJoin pour s'assurer qu'on ne récupère que les formulaires qui existent dans user_forms
                    $supervisor_user_forms_ids = $supervisor_user_forms->pluck('id')->toArray();
                    $users_supervisor_user_forms_query = UserForm::select('user_forms.*')
                                                ->join('forms', 'forms.id', '=', 'user_forms.form_id')
                                                ->where('user_forms.user_id', $this->user->id)
                                                ->where('user_forms.category_id', $category_id)
                                                ->where('user_forms.active', 1)
                                                ->where('forms.is_supervisor', 1)
                                                ->where(function($query) {
                                                    $query->where('user_forms.is_submitted', 0)
                                                          ->orWhereNull('user_forms.is_submitted');
                                                })
                                                ->whereNotNull('user_forms.answers')
                                                ->where('user_forms.answers', '!=', '');
                    // Exclure les formulaires qui sont déjà dans supervisor_user_forms
                    if (count($supervisor_user_forms_ids) > 0) {
                        $users_supervisor_user_forms_query->whereNotIn('user_forms.id', $supervisor_user_forms_ids);
                    }
                    $users_supervisor_user_forms = $users_supervisor_user_forms_query->get();
                }
                $data['is_supervisor'] = $is_supervisor;
                $data['user_forms'] = $user_forms;
                $data['meeting_user_forms_original'] = $meeting_user_forms_original;
                $data['meeting_user_forms_completed'] = $meeting_user_forms_completed;
                $data['supervisor_forms'] = $supervisor_forms;
                $data['supervisor_user_forms'] = $supervisor_user_forms;
                $data['users_supervisor_user_forms'] = $users_supervisor_user_forms;
            }
            else
            {
                $user_trainings = UserTraining::where('user_id', $this->user->id)
                                    ->where('company_id', $this->company->id)
                                    ->where('platform_id', 1)
                                    ->where('category_id', $category_id)
                                    ->where('active', 1)
                                    ->whereHas('training', function ($query) {
                                        $query->where('platform_id', '!=', 2);
                                    })
                                    ->orderBy('id')
                                    ->get();
                foreach ($user_trainings as $i => $user_training)
                {
                    $image = $this->unserialize($user_training->training->image);
                    $user_training->training->image = $image;
                    $track_record_duration = 0;
                    foreach ($user_training->track_records as $track_record)
                    {
                        $track_record_duration += $track_record->duration;
                    }
                    $user_training->track_record_duration_second = $track_record_duration;
                    $user_training->track_record_duration = $this->sec_to_time_full($track_record_duration);
                    // $completed_info = $this->completed_info($user_training);
                    $completed_info = AppController::completed_info($user_training, true);
                    $is_completed = $completed_info['completed'];

                    // RÈGLE : si la formation a un examen (score calculé sur les
                    // modules de type Exam) et que le score obtenu est INFÉRIEUR
                    // au seuil de réussite configuré, la formation reste "en cours"
                    // (carte jaune, bouton "Continuer") même si toutes les questions
                    // ont été répondues. Un examen échoué n'est pas une réussite.
                    // Le score vaut 100 quand aucun examen n'existe (voir completed_info),
                    // donc la comparaison au seuil est sans effet pour ces formations.
                    $passing_threshold = ($user_training->training && $user_training->training->threshold > 0)
                        ? (int) $user_training->training->threshold
                        : 80;
                    $exam_failed = false;
                    if ($is_completed && (int) $completed_info['score'] < $passing_threshold) {
                        $is_completed = false;
                        $exam_failed = true; // examen tenté mais seuil non atteint
                    }

                    $user_training->passing_threshold = $passing_threshold;
                    $user_training->exam_failed = $exam_failed;
                    $user_training->is_completed = $is_completed;
                    $user_training->score = $completed_info['score'];
                    $user_training->date = $completed_info['date'];

                    // Rang de tri (même logique d'affichage que la vue train.index) :
                    // 0 = en cours (jaune) : non terminée mais commencée, ou examen échoué
                    // 1 = à faire (rouge) : non terminée et jamais commencée
                    // 2 = terminée (vert)
                    if ($is_completed) {
                        $sort_rank = 2;
                    } elseif ($track_record_duration > 0 || $exam_failed) {
                        $sort_rank = 0;
                    } else {
                        $sort_rank = 1;
                    }
                    $user_training->sort_rank = $sort_rank;

                    $user_trainings[$i] = $user_training;
                }

                // Toujours afficher : en cours (jaune), puis à faire (rouge), puis terminées (vert).
                // On conserve l'ordre d'origine (par id) à l'intérieur de chaque groupe.
                $user_trainings = $user_trainings
                    ->sortBy('sort_rank', SORT_REGULAR, false)
                    ->values();
            }
            $data["user_trainings"] = $user_trainings;
            $data["category_id"] = $category_id;
        }
        else
        {
            $this->not_found();
        }
        return view('train.index', $data);
    }

    /**
     * completed_info
     */
    protected function completed_info($user_training)
    {
        $completed = count($user_training->track_records) ? true : false;
        $timestamp = false;

        foreach ($user_training->track_records as $i => $track_record)
        {
            if (!$track_record->answer_points)
            {
                $track_record->answer_points = -1;
            }
            if ($i == 0)
            {
                $timestamp = $track_record->last_stop;
            }
            if ($track_record->answer_points == -1)
            {
                $completed = false;
                break;
            }
            if ($timestamp < $track_record->last_stop)
            {
                $timestamp = $track_record->last_stop;
            }
        }

        $date = false;
        if ($timestamp) 
        {
            $date = date("Y-m-d", $timestamp);
        }
        return ['completed' => $completed, 'date' => $date];
    }

    /**
     * get_tutorial_video
     */
    protected function get_tutorial_video($category, $locale)
    {
        $video = "video_$locale";
        $tutorial_video = $category->$video;
        
        // Retourner null si la catégorie n'a pas de vidéo configurée
        if (!$tutorial_video || trim($tutorial_video) === '') {
            return null;
        }

        return Storage::url($tutorial_video);
    }

    /**
     * archivedForms
     */
    public function archivedForms(Request $request, $locale, $category_id)
    {
        $category = Category::find($category_id);

        if (!$category)
        {
            $this->not_found();
        }

        if (!in_array($category_id, [7, 9]))
        {
            return redirect()->route('train-user.index', [$locale, $category_id]);
        }

        $archived_user_forms = UserForm::select('user_forms.*')
                                ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                ->where('user_forms.user_id', $this->user->id)
                                ->where('user_forms.category_id', $category_id)
                                ->where('user_forms.active', 1)
                                ->where('forms.is_supervisor', 0)
                                ->where('forms.is_meeting', 1)
                                ->where('user_forms.completed', 1)
                                ->where('user_forms.is_archived', 1)
                                ->get();

        $data = [
            'category' => $category,
            'category_id' => $category_id,
            'archived_user_forms' => $archived_user_forms,
            'locale' => $locale,
        ];

        return view('train.archived-forms', $data);
    }

    /**
     * do_not_show_again
     */
    public function do_not_show_again(Request $request)
    {
        $do_not_show_again = $request->do_not_show_again;

        session()->put("do_not_show_again", $do_not_show_again);

        return $do_not_show_again;
    }
}
