<?php

namespace App\Http\Controllers\Training;

use App\Helper\TableView;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\User\TrackRecordController;
use App\Models\AssignedTraining;
use App\Models\Category;
use App\Models\Company;
use App\Models\Department;
use App\Models\EmployeCategory;
use App\Models\Employer;
use App\Models\Langs;
use App\Models\Location;
use App\Models\PlaceOfBirth;
use App\Models\Platform;
use App\Models\Role;
use App\Models\Subdepartment;
use App\Models\Team;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\Notification;
use App\Models\WorkStatus;
use App\Models\User;
use App\Models\UserTraining;
use App\Services\LogService;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use App\Mail\ApsmTrainingEmail;
use App\Models\JobFamily;
use App\Models\Section;
use App\Models\Subjob;
use App\Models\Work;
use Illuminate\Support\Facades\Storage;

class AssignedTrainingController extends Controller
{
    protected $request_data;

    private function sendCompletionNotificationIfConfigured(UserTraining $user_training): void
    {
        Notification::dispatchScheduled($user_training, Notification::NOTIFY_ON_COMPLETED, true);
    }

    /**
     * contruct
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    /**
     * attestation_update
     */
    public function attestation_update(Request $request, $locale)
    {
        $id = $request->id;
        $presentiel_id = $request->presentiel_id;
        $attest_date = $request->input('attest_date');
        $trainer_id = $request->input('trainer_id');

        $assigned_training = AssignedTraining::find($id);
        if ($assigned_training) 
        {
            $this->check_company($assigned_training);

            $assigned_training->trainer_id = $trainer_id;
            $user_training = $assigned_training->user_training;

            foreach ($assigned_training->activities as $activity) 
            {
                $activity->completed = 1;
                $activity->status = 'Completed';
                $activity->duration =  $activity->activity_presentiel->duration * 60; // #conversion-time-v2 (to second)
                $activity->save();
            }

            if ($user_training) 
            {
                foreach($user_training->track_records as $track_record)
                {
                    if ($user_training->training->category_id == 2)
                    {
                        $track_record->trainee = 1;
                    }
                    else
                    {
                        $track_record->answer_points = $track_record->task->id;
                    }
                    $track_record->save();
                }

                foreach ($user_training->user_training_modules as $user_training_module)
                {
                    $user_training_module->completion_date = date('Y-m-d');
                    $user_training_module->score = 100;
                    $user_training_module->save();
                }
                
                AppController::save_training($user_training, $assigned_training, $this->user->id, $attest_date);

                foreach ($user_training->track_records as $track_record) 
                {
                    $track_record = AppController::save_track_record($track_record);
                }

                // Déclencher la notification "on completion" (attestation/certification manuelle)
                $this->sendCompletionNotificationIfConfigured($user_training);

                if ($user_training->reassigned)
                {
                    if ($presentiel_id)
                    {
                        TrackRecordController::reassign($user_training, $assigned_training->training_id);
                    }
                    else 
                    {
                        TrackRecordController::reassign($user_training);
                    }
                }
                
                // Envoyer une notification si c'est une formation APSM (préfixe commençant par APSM-F)
                if ($assigned_training->training && $assigned_training->training->prefix && str_starts_with($assigned_training->training->prefix, 'APSM-F')) {
                    try {
                        // Récupérer l'utilisateur
                        $user = $user_training->user;
                        
                        // Récupérer le score de la formation
                        $completed_info = AppController::completed_info($user_training);
                        $score = $completed_info['score'] ?? null;
                        
                        // Construire la liste des destinataires (email et email2)
                        $recipients = array_filter([$user->email, $user->email2]);
                        
                        if (!empty($recipients)) {
                            // Envoyer l'email de notification avec le certificat
                            Mail::to($recipients)->send(new ApsmTrainingEmail(
                                $user, 
                                $assigned_training->training, 
                                $score,
                                $user_training
                            ));
                            
                            // Log de l'envoi d'email réussi
                            \Log::info('Email de notification APSM-F envoyé après attestation à ' . implode(', ', $recipients) . ' - Formation: ' . $assigned_training->training->name);
                        }
                        
                    } catch (\Exception $e) {
                        // Log de l'erreur d'envoi d'email
                        \Log::error('Erreur lors de l\'envoi de l\'email de notification APSM-F après attestation: ' . $e->getMessage());
                    }
                }
            }
        } else {
            $this->not_found();
        }

        if ($presentiel_id) {
            return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
        } else {
            $parameters = Session::get('assigned_training_filter', []);
            $parameters['locale'] = $locale;

            return redirect()->route('assigned-training.result', $parameters)->with('success', __('message.successfully_registered'));
        }
    }

    /**
     * attestation_remove
     */
    public function attestation_remove(Request $request, $locale)
    {
        $presentiel_id = $request->presentiel_id;
        $assigned_training_id = $request->assigned_training_id;

        $assigned_training = AssignedTraining::find($assigned_training_id);
        if ($assigned_training) 
        {
            $this->check_company($assigned_training);

            // Remettre l'assigned_training en état non-complété
            $assigned_training->attest_date = null;
            $assigned_training->cert_date = null;
            $assigned_training->result = 0;
            $assigned_training->status = 'In Progress';
            $assigned_training->training_passed = 0;
            $assigned_training->completed = 0;
            $assigned_training->save();

            // Remettre les activités associées en état non-complété
            foreach ($assigned_training->activities as $activity)
            {
                $activity->completed = 0;
                $activity->status = 'Not Completed';
                $activity->save();

                // Remettre l'activity_presentiel parent si nécessaire
                if ($activity->activity_presentiel_id)
                {
                    $activity_presentiel = \App\Models\ActivityPresentiel::find($activity->activity_presentiel_id);
                    if ($activity_presentiel && $activity_presentiel->completed)
                    {
                        $activity_presentiel->completed = 0;
                        $activity_presentiel->status = 'Not Completed';
                        $activity_presentiel->save();
                    }
                }
            }

            // Remettre le présentiel en état non-complété pour permettre la ré-attestation
            if ($presentiel_id)
            {
                $presentiel = \App\Models\Presentiel::find($presentiel_id);
                if ($presentiel && $presentiel->completed)
                {
                    $presentiel->completed = 0;
                    $presentiel->save();
                }
            }

            // Propager au user_training (dossier utilisateur + suivi de formation + statistiques)
            // Remettre la formation en état NON COMPLÉTÉ (rouge, sans étoile) PARTOUT
            $user_training = $assigned_training->user_training;
            if ($user_training && $user_training->id) {
                $user_training->attestation = 0;
                $user_training->attest_date = null;
                $user_training->attest_assigner = null;
                $user_training->certification = 0;
                $user_training->cert_date = null;
                $user_training->cert_assigner = null;
                $user_training->prev_attestations = null;
                $user_training->refresh_date = null;
                $user_training->expired = null;
                $user_training->progress = 0;
                $user_training->save();

                // Supprimer les attestations et remettre non-complété dans TOUS les assigned_trainings du même user_training
                foreach ($user_training->assigned_trainings as $at) {
                    $at->attest_date = null;
                    $at->cert_date = null;
                    $at->refresh_date = null;
                    $at->result = 0;
                    $at->status = 'In Progress';
                    $at->training_passed = 0;
                    $at->completed = 0;
                    $at->save();
                }

                // Supprimer aussi les attestations réassignées à d'autres formations
                // identiques (même utilisateur + même formation) pour ce trainee
                $relatedUserTrainings = \App\Models\UserTraining::where('user_id', $user_training->user_id)
                    ->where('training_id', $user_training->training_id)
                    ->where('id', '!=', $user_training->id)
                    ->get();
                foreach ($relatedUserTrainings as $related) {
                    $related->attestation = 0;
                    $related->attest_date = null;
                    $related->attest_assigner = null;
                    $related->certification = 0;
                    $related->cert_date = null;
                    $related->cert_assigner = null;
                    $related->prev_attestations = null;
                    $related->refresh_date = null;
                    $related->expired = null;
                    $related->progress = 0;
                    $related->save();

                    foreach ($related->assigned_trainings as $at) {
                        $at->attest_date = null;
                        $at->cert_date = null;
                        $at->refresh_date = null;
                        $at->result = 0;
                        $at->status = 'In Progress';
                        $at->training_passed = 0;
                        $at->completed = 0;
                        $at->save();
                    }
                }
            }

            // Log de la suppression d'attestation
            \App\Services\LogService::logUserTrainingAttestation($user_training, \Illuminate\Support\Facades\Auth::id());
        } 
        else 
        {
            $this->not_found();
        }
        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * filter
     */

    public function filter(Request $request, $locale)
    {
        // Nettoyer la session
        Session::forget(['ref_data', 'assigned_training_filter']);

        // Recharger les données
        $data = $this->set_data();

        // S'assurer que les paramètres sont vides pour un filtre neuf
        $parameters = [];
        $data['parameters'] = $parameters;

        return view('training.assigned.filter', $data);
    }
    /**
     * result
     */
    public function result(Request $request, $locale)
    {
        $request_data = $request->all();

        Session::put('assigned_training_filter', $request_data);
        $parameters = $request_data;
        $parameters['locale'] = $locale;

        $request_data = $this->set_request_data($request_data);

        $data = $this->set_data();

        $supervisor_id = $request->supervisor_id ?? $request->input('supervisor_id', 0);
        $data['supervisors'] = User::where('id', $supervisor_id)->get();

        $data['parameters'] = $parameters;
        $data['parameters_all_data'] = $parameters;
        if (isset($data['parameters_all_data']['page'])) {
            unset($data['parameters_all_data']['page']);
        }

        $assigned_trainings_qb = $this->get_qb();

        $paginate = $this->setting->paginate;
        if (isset($request_data['all']) && $request_data['all']) {
            $paginate = 1000;
        }
        $assigned_trainings = count($request_data) ? $assigned_trainings_qb->distinct('assigned_training.id')->paginate($paginate) : $assigned_trainings_qb->where('assigned_training.id', 0)->paginate($paginate);

        $data['assigned_trainings'] = $assigned_trainings;

        $mapping = $this->get_mapping($request);
        $maps = $mapping['maps'];
        $data['maps'] = $maps;

        return view('training.assigned.result', $data);
    }

    /**
     * get_qb
     */
    public function get_qb()
    {
        $is_training_administrator = $this->user->role_user->role_id == 8;

        $assigned_trainings_qb = AssignedTraining::select('assigned_training.*');
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('users', 'users.id', '=', 'assigned_training.user_id');
        // Exclure les utilisateurs marqués comme supprimés et inactifs (status = 0)
        $assigned_trainings_qb = $assigned_trainings_qb->where('users.is_deleted', 0);
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('users_roles', 'users_roles.user_id', '=', 'assigned_training.user_id');
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('training', 'training.id', '=', 'assigned_training.training_id');
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('activities', 'activities.assigned_training_id', '=', 'assigned_training.id');
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('training_demand', 'training_demand.id', '=', 'assigned_training.training_demand_id');
        if (!$is_training_administrator)
        {
            $assigned_trainings_qb = $assigned_trainings_qb->where('assigned_training.company_id', $this->company->id);
        }
        else 
        {
            $this->set_qb('company_id', 'assigned_training.company_id', '=', $assigned_trainings_qb);
        }
        $this->set_qb('matricule_id', 'users.uid', 'like', $assigned_trainings_qb);
        $this->set_qb('user_id', 'users.id', '=', $assigned_trainings_qb);
        $this->set_qb('username', 'users.username', 'like', $assigned_trainings_qb);
        $this->set_qb('role_id', 'users_roles.role_id', '=', $assigned_trainings_qb);
        $this->set_qb('department_id', 'users.department_id', '=', $assigned_trainings_qb);
        $this->set_qb('subdepartment_id', 'users.subdepartment_id', '=', $assigned_trainings_qb);
        $this->set_qb('employer_id', 'users.employer_id', '=', $assigned_trainings_qb);
        $this->set_qb('location_id', 'users.location_id', '=', $assigned_trainings_qb);
        $this->set_qb('team_id', 'users.team_id', '=', $assigned_trainings_qb);
        $this->set_qb('employe_category_id', 'users.employe_category_id', '=', $assigned_trainings_qb);
        $this->set_qb('place_of_birth_id', 'users.place_of_birth_id', '=', $assigned_trainings_qb);
        $this->set_qb('minority', 'users.minority', '=', $assigned_trainings_qb);
        $this->set_qb('sex', 'users.sex', '=', $assigned_trainings_qb);
        $this->set_qb('job_status', 'users.job_status', '=', $assigned_trainings_qb);
        $this->set_qb('procedure', 'users.is_procedure_resp', '=', $assigned_trainings_qb);
        $this->set_qb('lockout', 'users.is_lockout_resp', '=', $assigned_trainings_qb);
        $this->set_qb('lang', 'users.lang', '=', $assigned_trainings_qb);
        // Filtre statut utilisateur : "actif" / "inactif" doivent suivre la convention
        // User::STATUSES_ACTIVE / STATUSES_INACTIVE et non un simple "= 1".
        // Sinon le choix "actif" ne récupérait que status = 1 et excluait les
        // statuts 2, 3 et -10 (également actifs), faussant résultats/export/stats.
        $user_status_filter = $this->request_data['user_status'] ?? '';
        if ($user_status_filter !== '' && $user_status_filter !== null) {
            if ((string) $user_status_filter === '1') {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('users.status', User::STATUSES_ACTIVE);
            } elseif ((string) $user_status_filter === '0') {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('users.status', User::STATUSES_INACTIVE);
            } else {
                $assigned_trainings_qb = $assigned_trainings_qb->where('users.status', $user_status_filter);
            }
        }
        $this->set_qb('work_id', 'users.work_id', '=', $assigned_trainings_qb);
        $this->set_qb('subjob_id', 'users.subjob_id', '=', $assigned_trainings_qb);
        $this->set_qb('job_family_id', 'users.job_family_id', '=', $assigned_trainings_qb);
        $this->set_qb('section_id', 'users.section_id', '=', $assigned_trainings_qb);
        $supervisor_id = $this->request_data['supervisor_id'] ?? false;
        if ($supervisor_id)
        {
            $assigned_trainings_qb = $assigned_trainings_qb->whereRaw('FIND_IN_SET(?, users.supervisor)', [$supervisor_id]);
        }

        $this->set_qb('platform_id', 'training.platform_id', '=', $assigned_trainings_qb);
        $this->set_qb('category_id', 'training.category_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_id', 'training.id', '=', $assigned_trainings_qb);
        $this->set_qb('training_prefix', 'training.prefix', 'like', $assigned_trainings_qb);
        $this->set_qb('assigned_date', 'assigned_training.start_date', 'between', $assigned_trainings_qb);
        $this->set_qb('due_date', 'assigned_training.due_date', 'between', $assigned_trainings_qb);
        $this->set_qb('completion_date', 'assigned_training.completion_date', 'between', $assigned_trainings_qb);
        $this->set_qb('refresh_date', 'assigned_training.refresh_date', 'between', $assigned_trainings_qb);
        $this->set_qb('activity_date', 'activities.date', 'between', $assigned_trainings_qb);
        $this->set_qb('training_status', 'assigned_training.status', '=', $assigned_trainings_qb);
        $this->set_qb('training_department_id', 'training.department_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_section_id', 'training.section_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_work_id', 'training.work_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_subdepartment_id', 'training.subdepartment_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_location_id', 'training.location_id', '=', $assigned_trainings_qb);
        $this->set_qb('trainer_id', 'assigned_training.trainer_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_demand_team_id', 'training_demand.team_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_demand_id', 'assigned_training.training_demand_id', '=', $assigned_trainings_qb);
        $this->set_qb('comments', 'assigned_training.comments', '=', $assigned_trainings_qb);
        $this->set_qb('result', 'training.result', '=', $assigned_trainings_qb);

        // Filtrer automatiquement par employeur pour le contracteur responsable (role_id = 6)
        if (auth()->check() && auth()->user()->role_user && auth()->user()->role_user->role_id == 6) {
            $assigned_trainings_qb->where('users.employer_id', auth()->user()->employer_id);
        }

        return $assigned_trainings_qb;
    }

    /**
     * set_data
     */
    private function set_data()
    {
        $data = [];

        // Filtrer les données selon le rôle de l'utilisateur
        if (auth()->check() && auth()->user()->role_user && auth()->user()->role_user->role_id == 6) {
            // Pour le contracteur responsable, filtrer par son employeur
            $data['users'] = User::where('company_id', $this->company->id)
                ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                ->where('employer_id', auth()->user()->employer_id)
                ->select('id', 'lname', 'fname', 'ref', 'uid')
                ->get();
            $data['employers'] = Employer::where('company_id', $this->company->id)
                ->where('id', auth()->user()->employer_id)
                ->get();
        } else {
            // Pour les autres rôles, afficher toutes les données
            $data['users'] = User::where('company_id', $this->company->id)
                ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                ->select('id', 'lname', 'fname', 'ref', 'uid')->get();
            $data['employers'] = Employer::where('company_id', $this->company->id)->orderBy('name')->get();
        }

        $group_company_id = $this->company->group_company_id;
        $company_list = [$this->company->id => $this->company];
        if ($group_company_id)
        {
            $groups_companies = Company::where('group_company_id', $group_company_id)->orderBy('name', 'asc')->get();
            foreach ($groups_companies as $company)
            {
                $company_list[$company->id] = $company;
            }
        }
        
        $data['group_company_id'] = $group_company_id;
        $data['is_training_administrator'] = $this->user->role_user->role_id == 8;
        $data['company_list'] = $company_list;
        $data['roles'] = Role::where('status', 1)->get();
        $data['departments'] = Department::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['subdepartments'] = Subdepartment::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['locations'] = Location::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['teams'] = Team::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['employe_categories'] = EmployeCategory::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['place_of_births'] = PlaceOfBirth::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['minorities'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['sexes'] = [0 => __('users.male'), 1 => __('users.female'), -1 => __('app.other')];
        $company_work_statuses = WorkStatus::where('company_id', $this->company->id)->orderBy('name')->get();

        if ($company_work_statuses->count() > 0) {
            $data['jobs_status'] = $company_work_statuses;
        } else {
            $data['jobs_status'] = WorkStatus::where('company_id', 1)->orderBy('name')->get();
        }
        $data['procedures'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['lockouts'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['langs'] = Langs::all();
        $data['user_status'] = [0 => __('users.inactive'), 1 => __('users.active')];
        $data['training_valid'] = [0 => __('app.no'), 1 => __('app.yes')];

        $data['platforms'] = Platform::whereIn("id", [1, 2, 4])->get();
        $data['categories'] = Category::whereIn("id", [1, 2, 3, 6])->get();
        $company_ids = Company::where('is_admin_paid_training', 1)->orWhere('id', $this->company->id)->pluck('id');
        $data['trainings'] = Training::whereIn('company_id', $company_ids)->where('active', 1)->select('id', 'name', 'prefix')->get();
        $data['training_status'] = ['In Progress' => __('app.in_progress'), 'Need for Practice' => __('app.need_for_practice'), 'Completed' => __('app.completed')];
        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['sections'] = Section::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['subjobs'] = Subjob::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['works'] = Work::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['jobs_family'] = JobFamily::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['supervisors'] = [];

        $data['format']  = ['csv' => __('app.CSV'), 'html' => __('app.HTML'), 'txt' => __('app.Text'), 'pdf' => __('app.PDF'), 'xls' => __('app.Excel_95'), 'xlsx' => __('app.Excel_2007')];

        Session::put('ref_data', $data);

        return $data;
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $assigned_training = AssignedTraining::find($id);

        $parameters = Session::get('assigned_training_filter', []);
        $parameters['locale'] = $locale;

        if ($assigned_training) {
            $this->check_company($assigned_training);

            $documents = $this->unserialize($assigned_training->documents);
            if ($documents) {
                $this->delete_paths($documents);
            }

            UserTrainingController::destroy_related($assigned_training->user_training, $assigned_training);

            return redirect()->route('assigned-training.result', $parameters)->with('success', __('message.successfully_deleted'));
        } else {
            return redirect()->route('assigned-training.result', $parameters)->with('error', __('message.error_deleting'));
        }
    }

    /**
     * get
     */
    public function get(Request $request, $locale)
    {
        $id = $request->id ?: 0;

        $assigned_training = AssignedTraining::find($id);

        if ($assigned_training) {
            $this->check_company($assigned_training);
            $documents = $this->unserialize($assigned_training->documents);
            Session::put('downloads', $documents);
            $documents_html = '';
            foreach ($documents as $document_name => $document_path) {
                $link_path = route('other.download', [$locale, $document_name]);
                $documents_html .= '
                    <div class="mt-2">
                        <a href="' . $link_path . '">
                            <h5>' . $document_name . ' <i class="ti ti-download fs-5"></i></h5>
                        </a>
                    </div>
                ';
            }
            if (!$documents_html) {
                $documents_html = '<h5>' . __("app.nothing_uploaded_yet") . '</h5>';
            }
            $assigned_training->documents_html = $documents_html;
            $assigned_training->training = $assigned_training->training;
        }

        return $assigned_training;
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->id;
        $trainer_id = $request->input('trainer_id');
        $attest_date = $request->input('attest_date');
        $cert_date = $request->input('cert_date');
        $due_date = $request->input('due_date');
        $start_date = $request->input('start_date');
        $comments = $request->input('comments');
        $assigned_training = AssignedTraining::find($id);

        $parameters = Session::get('assigned_training_filter', []);
        $parameters['locale'] = $locale;

        if ($assigned_training) {
            $this->check_company($assigned_training);

            $user_training = $assigned_training->user_training;

            $previousAttestDate = $assigned_training->attest_date;
            $previousCertDate = $assigned_training->cert_date;

            $assigned_training->trainer_id = $trainer_id;
            if ($assigned_training->training->result == 2) {
                $assigned_training->cert_date = $cert_date;
                $user_training->cert_date = $cert_date;
                if ($cert_date) {
                    $assigned_training->status = "Completed";
                    $assigned_training->completed = 1;
                }
            }
            if ($assigned_training->training->result == 1) {
                $assigned_training->attest_date = $attest_date;
                $user_training->attest_date = $attest_date;
                if ($attest_date) {
                    $assigned_training->status = "Completed";
                    $assigned_training->completed = 1;
                }
            }
            if ($comments) {
                $assigned_training->comments = $comments;
            }

            if ($assigned_training->training->platform->id != 2) {
                $assigned_training->due_date = $due_date;
                $assigned_training->start_date = $start_date;
                $user_training->due_date = $due_date;
                $user_training->assigned_date = $start_date;
                $user_training->activate_on = $start_date;
            }

            if ($start_date && old('start_date') !== $start_date) {
                LogService::logAssignmentDateModification($assigned_training->training->name, $start_date, Auth::id());
            }
            if ($due_date && old('due_date') !== $due_date) {
                LogService::logDueDateModification($assigned_training->training->name, $due_date, Auth::id());
            }

            $assigned_training->save();
            if ($user_training && isset($user_training->category_id))
            {
                $user_training->save();
            }

            // Déclencher la notification "on completion" aussi pour attestation/certification manuelle
            // (uniquement lors du passage de vide -> renseigné, pour éviter les doublons).
            $attestationJustAdded = empty($previousAttestDate) && !empty($assigned_training->attest_date);
            $certificationJustAdded = empty($previousCertDate) && !empty($assigned_training->cert_date);
            if (($attestationJustAdded || $certificationJustAdded) && $user_training) {
                $this->sendCompletionNotificationIfConfigured($user_training);
            }

            return redirect()->route('assigned-training.result', $parameters)->with('success', __('message.successfully_registered'));
        } else {
            return redirect()->route('assigned-training.result', $parameters)->with('error', __('message.not_found'));
        }
    }

    /**
     * upload
     */
    public function upload(Request $request, $locale)
    {
        $data = [];

        $id = $request->id;

        $assigned_training = AssignedTraining::find($id);

        if (!$assigned_training) {
            $this->not_found();
        }

        $data["assigned_training"] = $assigned_training;

        $parameters = Session::get('assigned_training_filter', []);
        $parameters['locale'] = $locale;
        $data['parameters'] = $parameters;

        return view('training.assigned.upload', $data);
    }

    /**
     * store_upload
     */
    public function store_upload(Request $request, $locale)
    {
        $assigned_training_id = $request->input('assigned_training_id');
        $is_modal_dialog = $request->input('is_modal_dialog') ?? false;
        $assigned_training = AssignedTraining::find($assigned_training_id);

        if ($assigned_training) 
        {
            $old_documents = $this->unserialize($assigned_training->documents);
            if ($request->hasFile('documents')) 
            {
                $file_paths = $this->store_files($request->file('documents'), 'documents');
                $new_documents = array_merge($old_documents, $file_paths);
                $assigned_training->documents = serialize($new_documents);
                $assigned_training->save();
            }

            if ($is_modal_dialog)
            {
                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
            else 
            {
                $parameters = Session::get('assigned_training_filter', []);
                $parameters['locale'] = $locale;

                return redirect()->route('assigned-training.result', $parameters)->with('success', __('message.successfully_registered'));
            }
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * complete
     */
    public static function complete($assigned_training_id)
    {
        if (!$assigned_training_id) {
            return false;
        }
        $assigned_training = AssignedTraining::find($assigned_training_id);
        if (!$assigned_training) {
            return false;
        }

        $is_completed = true;
        foreach ($assigned_training->activities as $activity) {
            if ($activity->status != 'Completed') {
                $is_completed = false;
            }
        }

        if ($is_completed && $assigned_training->status != 'Completed' && $assigned_training->completed != 1) {
            $assigned_training->status = 'Completed';
            $assigned_training->completed = 1;
        } else {
            $assigned_training->status = 'In Progress';
            $assigned_training->completed = 0;

            $assigned_training->save();
        }

        return $assigned_training;
    }

    /**
     * export_csv
     */
    public function export_csv(Request $request)
    {
        $this->request_data = Session::get('request_data_csv', []);
        $assigned_trainings = $this->get_qb()->distinct('assigned_training.id')->get();
        $ref_data = Session::get('ref_data', []);

        $is_visible_list = TableView::is_visible('visible_results');
        $col_user_visible = 0;
        foreach ($is_visible_list as $var => $val)
        {
            $str = '$' . $var . ' = ' . $val . ';';
            eval($str);
            if ($val)
            {
                $col_user_visible++;
            }
        }
        $col_training = 25;
        $cols = (!in_array($this->user->role_user->role->id, [2, 3, 5])) ? $col_training + $col_user_visible : $col_training + $col_user_visible - 4;
        
        $is_visible_training_list = TableView::is_visible_training('visible_results');
        $col_training_visible = 0;
        foreach ($is_visible_training_list as $var => $val)
        {
            $str = '$' . $var . ' = ' . $val . ';';
            eval($str);
            if ($val)
            {
                $col_training_visible++;
            }
        }
        $cols += $col_training_visible;

        $data = ['head' => [
                __("app.matricule_id"),
                __("app.full_name"),
            ]
        ];
        if ($is_visible_username ?? 0) $data['head'][] = __("users.username");
        if ($is_visible_role ?? 0) $data['head'][] = __("users.role");
        if ($is_visible_person_id ?? 0) $data['head'][] = __("users.person_id");
        $data['head'][] = __("app.training_name");
        $data['head'][] = __("app.duration_of_theory");
        $data['head'][] = __("app.duration_of_practice");
        $data['head'][] = __("app.training_demand_id");
        $data['head'][] = __("app.training_demand_team");
        $data['head'][] = __("app.platform");
        if ($is_visible_training_department_id ?? 0) $data['head'][] = __('app.training_department');
        if ($is_visible_training_subdepartment_id ?? 0) $data['head'][] = __('app.training_sub_department');
        if ($is_visible_training_location_id ?? 0) $data['head'][] = __('app.training_location_division');
        $data['head'][] = __("app.attestation");
        $data['head'][] = __("app.certification");
        $data['head'][] = __("app.lms");
        $data['head'][] = __("app.theory_by_trainer");
        $data['head'][] = __("app.practice_by_trainer");
        $data['head'][] = __("app.category");
        $data['head'][] = __("app.prefix");
        if (!in_array($this->user->role_user->role->id, [2, 3, 5]))
        {
            if ($is_visible_email ?? 0) $data['head'][] = __("users.corporate_e_mail");
            if ($is_visible_email2 ?? 0) $data['head'][] = __("users.personal_e_mail");
        }
        if ($is_visible_department_id ?? 0) $data['head'][] = __('users.department');
        if ($is_visible_subdepartment_id ?? 0) $data['head'][] = __('users.sub_department');
        if ($is_visible_employer_id ?? 0) $data['head'][] = __('users.employer');
        if ($is_visible_supervisor ?? 0) $data['head'][] = __('users.supervisor');
        if ($is_visible_location_id ?? 0) $data['head'][] = __('users.location_division');
        if ($is_visible_team_id ?? 0) $data['head'][] = __('users.team');
        if ($is_visible_lang ?? 0) $data['head'][] = __('users.language');
        // Informations personnelles sensibles : réservées au super_formateur (role_id = 1) uniquement
        if ($this->user->role_user->role->id === 1)
        {
            if ($is_visible_place_of_birth_id ?? 0) $data['head'][] = __("users.place_of_birth");
            if ($is_visible_dateofbirth ?? 0) $data['head'][] = __("users.date_of_birth");
            if ($is_visible_seniority_date ?? 0) $data['head'][] = __("users.seniority_date");
        }
        if ($is_visible_employe_category_id ?? 0) $data['head'][] = __('app.employee_category');
        if ($is_visible_job_status ?? 0) $data['head'][] = __('users.job_status');
        if ($is_visible_section_id ?? 0) $data['head'][] = __('users.section');
        if ($is_visible_work_id ?? 0) $data['head'][] = __('users.job');
        if ($is_visible_sub_job_id ?? 0) $data['head'][] = __('menus.sub_postes');
        if ($is_visible_job_family_id ?? 0) $data['head'][] = __('users.job_family');
        if ($is_visible_minority ?? 0) $data['head'][] = __('app.minority');
        if ($is_visible_sex ?? 0) $data['head'][] = __('users.sex');
        if ($is_visible_status ?? 0) $data['head'][] = __('app.user_status');
        if ($is_visible_datestart ?? 0) $data['head'][] = __('users.start_date');
        if ($is_visible_datestop ?? 0) $data['head'][] = __('users.stop_date');
        if ($is_visible_is_procedure_resp ?? 0) $data['head'][] = __('app.procedure_responsible');
        if ($is_visible_is_lockout_resp ?? 0) $data['head'][] = __('app.lockout_responsible');
        if ($is_visible_equipement_id ?? 0)$data['head'][] = __('app.equipment');
        $data['head'][] = __('app.trainer');
        $data['head'][] = __('app.assigned_date');
        $data['head'][] = __('app.due_date');
        $data['head'][] = __('app.comments');
        $data['head'][] = __('app.result');
        $data['head'][] = __('app.status');
        $data['head'][] = __('app.refresh_date');
        $data['head'][] = __('app.training_valid');
        
        foreach ($assigned_trainings as $assigned_training) 
        {
            $data[$assigned_training->id] = [
                $assigned_training->user->uid,
                $assigned_training->user->lname . ', ' . $assigned_training->user->fname
            ];
            if ($is_visible_username ?? 0) $data[$assigned_training->id][] = $assigned_training->user->username;
            if ($is_visible_role ?? 0) $data[$assigned_training->id][] = $assigned_training->user->role_user->role->name;
            if ($is_visible_person_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->person_id;
            $data[$assigned_training->id][] = $assigned_training->training->name;
            $data[$assigned_training->id][] = $assigned_training->training->duration_th;
            $data[$assigned_training->id][] = $assigned_training->training->duration_pr;
            $data[$assigned_training->id][] = $assigned_training->training_demand->id;
            $data[$assigned_training->id][] = $assigned_training->training_demand->team->name;
            $data[$assigned_training->id][] = $assigned_training->training->platform->type;
            if ($is_visible_training_department_id ?? 0) $data[$assigned_training->id][] = $assigned_training->training->department->name;
            if ($is_visible_training_subdepartment_id ?? 0) $data[$assigned_training->id][] = $assigned_training->training->subdepartment->name;
            if ($is_visible_training_location_id ?? 0) $data[$assigned_training->id][] = $assigned_training->training->location->name;
            $data[$assigned_training->id][] = $assigned_training->attest_date;
            $data[$assigned_training->id][] = $assigned_training->cert_date;
            $data[$assigned_training->id][] = $assigned_training->training->platform->type == 'LMS' && $assigned_training->theory ? __('app.yes') : __('app.no');
            $data[$assigned_training->id][] = $assigned_training->theory ? __('app.yes') : __('app.no');
            $data[$assigned_training->id][] = $assigned_training->practice ? __('app.yes') : __('app.no');
            $data[$assigned_training->id][] = $assigned_training->training->category->new_name;
            $data[$assigned_training->id][] = $assigned_training->training->prefix;
            if (!in_array($this->user->role_user->role->id, [2, 3, 5]))
            {
                if ($is_visible_email ?? 0) $data[$assigned_training->id][] = $assigned_training->user->email;
                if ($is_visible_email2 ?? 0) $data[$assigned_training->id][] = $assigned_training->user->email2;
            }
            if ($is_visible_department_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->department->name;
            if ($is_visible_subdepartment_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->subdepartment->name;
            if ($is_visible_employer_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->employer->name;
            if ($is_visible_supervisor ?? 0) $data[$assigned_training->id][] = collect($assigned_training->user->supervisors)->pluck('fullnames')->implode(';');
            if ($is_visible_location_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->location->name;
            if ($is_visible_team_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->team->name;
            if ($is_visible_lang ?? 0) $data[$assigned_training->id][] = $assigned_training->user->LangCode;
            // Informations personnelles sensibles : réservées au super_formateur (role_id = 1) uniquement
            if ($this->user->role_user->role->id === 1)
            {
                if ($is_visible_place_of_birth_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->place_of_birth->name ?? '';
                if ($is_visible_dateofbirth ?? 0) $data[$assigned_training->id][] = $assigned_training->user->dateofbirth ?? '';
                if ($is_visible_seniority_date ?? 0) $data[$assigned_training->id][] = $assigned_training->user->seniority_date ?? '';
            }
            if ($is_visible_employe_category_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->employee_category->name ?? '';
            if ($is_visible_job_status ?? 0) $data[$assigned_training->id][] = isset($job_status->name) ? __('app.' . $job_status->name) : '';
            if ($is_visible_section_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->section->name ?? '';
            if ($is_visible_work_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->work->name ?? '';
            if ($is_visible_sub_job_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->subjob->name ?? '';
            if ($is_visible_job_family_id ?? 0) $data[$assigned_training->id][] = $assigned_training->user->job_family->name ?? '';
            if ($is_visible_minority ?? 0) $data[$assigned_training->id][] = $ref_data["minorities"][$assigned_training->user->minority] ?? '';
            if ($is_visible_sex ?? 0) $data[$assigned_training->id][] = $ref_data["sexes"][$assigned_training->user->sex] ?? '';
            if ($is_visible_status ?? 0) $data[$assigned_training->id][] = $ref_data["user_status"][$assigned_training->user->status] ?? '';
            if ($is_visible_datestart ?? 0) $data[$assigned_training->id][] = $assigned_training->user->datestart;
            if ($is_visible_datestop ?? 0) $data[$assigned_training->id][] = $assigned_training->user->datestop;
            if ($is_visible_is_procedure_resp ?? 0) $data[$assigned_training->id][] = $ref_data["procedures"][$assigned_training->user->is_procedure_resp] ?? '';
            if ($is_visible_is_lockout_resp ?? 0) $data[$assigned_training->id][] = $ref_data["lockouts"][$assigned_training->user->is_lockout_resp] ?? '';
            if ($is_visible_equipement_id ?? 0) $data[$assigned_training->id][] = $assigned_training->training->equipement->name;
            $data[$assigned_training->id][] = $assigned_training->trainer->lname . ' ' . $assigned_training->trainer->fname;
            $data[$assigned_training->id][] = $assigned_training->start_date;
            $data[$assigned_training->id][] = $assigned_training->due_date;
            $data[$assigned_training->id][] = $assigned_training->comments;
            $data[$assigned_training->id][] = $assigned_training->result;
            $data[$assigned_training->id][] = $ref_data['training_status'][$assigned_training->status] ?? '';
            $data[$assigned_training->id][] = $assigned_training->refresh_date;
            $data[$assigned_training->id][] = $ref_data['training_valid'][$assigned_training->completed] ?? '';
        }

        $format   = $request->input('format', 'csv');
        $filename = "export_assigned_training_" . date('Ymd_His') . "." . $format;

        // ── XLSX / XLS : vrai fichier Excel via PhpSpreadsheet ──────────────────
        if (in_array($format, ['xlsx', 'xls'])) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Export');

            $rowIndex = 1;
            foreach ($data as $row) {
                $colIndex = 1;
                foreach ($row as $cell) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++);
                    $coordinate = "{$colLetter}{$rowIndex}";
                    $value = $cell !== null ? (string) $cell : '';

                    // Préserver les zéros de tête (ex. matricule "0000123456") : on force le
                    // type TEXTE pour qu'Excel ne convertisse pas la valeur en nombre (perte des 0).
                    if ($value !== '' && preg_match('/^0\d*$/', $value)) {
                        $sheet->setCellValueExplicit(
                            $coordinate,
                            $value,
                            \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                        );
                        $sheet->getStyle($coordinate)
                            ->getNumberFormat()
                            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
                    } else {
                        $sheet->setCellValue($coordinate, $value);
                    }
                }
                $rowIndex++;
            }

            // En-tête en gras
            $highestCol = $sheet->getHighestColumn();
            $sheet->getStyle("A1:{$highestCol}1")->getFont()->setBold(true);

            // Largeur automatique
            $highestColIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestCol);
            for ($col = 1; $col <= $highestColIndex; $col++) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }

            if ($format === 'xlsx') {
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                $contentType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            } else {
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
                $contentType = 'application/vnd.ms-excel';
            }

            $tempPath = tempnam(sys_get_temp_dir(), 'export_') . '.' . $format;
            $writer->save($tempPath);

            return Response::download($tempPath, $filename, [
                'Content-Type'        => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ])->deleteFileAfterSend();
        }

        // ── CSV : UTF-8 BOM pour Excel ──────────────────────────────────────────
        if ($format === 'csv') {
            $tempPath = tempnam(sys_get_temp_dir(), 'export_') . '.csv';
            $handle = fopen($tempPath, 'w');
            // BOM UTF-8 pour que Excel ouvre correctement les accents
            fwrite($handle, "\xEF\xBB\xBF");
            $isHead = true;
            foreach ($data as $row) {
                $mapped = array_map(function ($v) use ($isHead) {
                    $s = $v !== null ? (string) $v : '';
                    // Préserver les zéros de tête (ex. matricule "0000123456") à l'ouverture
                    // du CSV dans Excel : on enveloppe la valeur en formule texte ="...".
                    // (Ne s'applique pas à la ligne d'en-tête.)
                    if (!$isHead && $s !== '' && preg_match('/^0\d*$/', $s)) {
                        return '="' . $s . '"';
                    }
                    return $s;
                }, $row);
                fputcsv($handle, $mapped, ';');
                $isHead = false;
            }
            fclose($handle);

            return Response::download($tempPath, $filename, [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ])->deleteFileAfterSend();
        }

        // ── HTML ────────────────────────────────────────────────────────────────
        if ($format === 'html') {
            $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>th{background:#E5E5E5;}td,th{border:1px solid #ccc;padding:4px;}</style></head><body><table>';
            foreach ($data as $k => $row) {
                $tag = ($k === 'head') ? 'th' : 'td';
                $html .= '<tr>';
                foreach ($row as $cell) {
                    $html .= "<{$tag}>" . htmlspecialchars((string)($cell ?? ''), ENT_QUOTES, 'UTF-8') . "</{$tag}>";
                }
                $html .= '</tr>';
            }
            $html .= '</table></body></html>';

            $tempPath = tempnam(sys_get_temp_dir(), 'export_') . '.html';
            file_put_contents($tempPath, $html);

            return Response::download($tempPath, $filename, [
                'Content-Type' => 'text/html; charset=UTF-8',
            ])->deleteFileAfterSend();
        }

        // ── PDF ─────────────────────────────────────────────────────────────────
        if ($format === 'pdf') {
            $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-size:7px;}th{background:#E5E5E5;}td,th{border:1px solid #ccc;padding:2px;}</style></head><body><table width="100%">';
            foreach ($data as $k => $row) {
                $tag = ($k === 'head') ? 'th' : 'td';
                $html .= '<tr>';
                foreach ($row as $cell) {
                    $html .= "<{$tag}>" . htmlspecialchars((string)($cell ?? ''), ENT_QUOTES, 'UTF-8') . "</{$tag}>";
                }
                $html .= '</tr>';
            }
            $html .= '</table></body></html>';

            $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');
            return $pdf->download($filename);
        }

        // ── TXT (tab-separated) ─────────────────────────────────────────────────
        $tempPath = tempnam(sys_get_temp_dir(), 'export_') . '.txt';
        $handle = fopen($tempPath, 'w');
        fwrite($handle, "\xEF\xBB\xBF");
        foreach ($data as $row) {
            fputcsv($handle, array_map(fn($v) => $v !== null ? (string) $v : '', $row), "\t");
        }
        fclose($handle);

        return Response::download($tempPath, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ])->deleteFileAfterSend();
    }

    /**
     * export_activity
     */
    public function export_activity(Request $request, $locale)
    {
        $format = $request->input('format');

        $this->request_data = Session::get('request_data_csv', []);
        $assigned_trainings = $this->get_qb()->distinct('assigned_training.id')->get();

        $mapping = $this->get_mapping($request);
        $mapping_keys = $mapping['keys'];
        $mapping_vals = $mapping['vals'];

        $data = [];
        $data['th'] = [__("app.total_duration_th")];
        $data['pr'] = [__("app.total_duration_pr")];
        $data['head'] = $mapping_keys;

        $total_duration_th = 0;
        $total_duration_pr = 0;
        foreach ($assigned_trainings as $assigned_training) {
            foreach ($assigned_training->activities as $activity) {
                if ($activity->type == 'Theory') {
                    $total_duration_th += $activity->duration;
                }
                if ($activity->type == 'Practice') {
                    $total_duration_pr += $activity->duration;
                }
                foreach ($mapping_vals as $i => $val) {
                    $str = '$val = ' . $val . ';';
                    eval($str);
                    $data[$activity->id][$i] = $val;
                }
            }
        }
        $data['th'] = [__("app.total_duration_th", ['total_duration_th' => $this->sec_to_time_full($total_duration_th)])];
        $data['pr'] = [__("app.total_duration_pr", ['total_duration_pr' => $this->sec_to_time_full($total_duration_pr)])];

        $filename = "export_activities_" . date('Ymd_His') . "." . $format;

        // ── XLSX / XLS : vrai fichier Excel via PhpSpreadsheet ──────────────────
        if (in_array($format, ['xlsx', 'xls'])) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Export');

            // Totaux en haut
            $sheet->setCellValue('A1', $data['th'][0]);
            $sheet->setCellValue('A2', $data['pr'][0]);

            $rowIndex = 3;
            foreach ($data as $k => $row) {
                if (in_array($k, ['th', 'pr'])) continue;
                $colIndex = 1;
                foreach ($row as $cell) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++);
                    $coordinate = "{$colLetter}{$rowIndex}";
                    $value = $cell !== null ? (string) $cell : '';

                    // Préserver les zéros de tête (ex. matricule "0000123456") : si la valeur
                    // est une suite de chiffres commençant par 0, on force le type TEXTE
                    // pour qu'Excel ne la convertisse pas en nombre (ce qui retirait les 0).
                    if ($value !== '' && preg_match('/^0\d*$/', $value)) {
                        $sheet->setCellValueExplicit(
                            $coordinate,
                            $value,
                            \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                        );
                        $sheet->getStyle($coordinate)
                            ->getNumberFormat()
                            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
                    } else {
                        $sheet->setCellValue($coordinate, $value);
                    }
                }
                $rowIndex++;
            }

            // En-tête (ligne 3 = head) en gras
            $highestCol = $sheet->getHighestColumn();
            $sheet->getStyle("A3:{$highestCol}3")->getFont()->setBold(true);

            $highestColIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestCol);
            for ($col = 1; $col <= $highestColIndex; $col++) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }

            if ($format === 'xlsx') {
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                $contentType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            } else {
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
                $contentType = 'application/vnd.ms-excel';
            }

            $tempPath = tempnam(sys_get_temp_dir(), 'export_') . '.' . $format;
            $writer->save($tempPath);

            return Response::download($tempPath, $filename, [
                'Content-Type'        => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ])->deleteFileAfterSend();
        }

        if ($format === 'pdf') {
            $html = '<!DOCTYPE html><html lang="' . $locale . '"><head><meta charset="UTF-8"><style>body{font-size:5px;}th{background-color:#E5E5E5;}td,th{border:1px solid #ccc;padding:2px;}</style></head><body>';
            $html .= "<p>" . htmlspecialchars($data['th'][0], ENT_QUOTES, 'UTF-8') . "</p>";
            $html .= "<p>" . htmlspecialchars($data['pr'][0], ENT_QUOTES, 'UTF-8') . "</p>";
            $html .= "<table border='1' cellspacing='0' width='100%'><thead><tr>";
            foreach ($mapping_keys as $key) {
                $html .= "<th>" . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . "</th>";
            }
            $html .= "</tr></thead><tbody>";
            foreach ($data as $k => $row) {
                if (in_array($k, ['th', 'pr', 'head'])) continue;
                $html .= "<tr>";
                foreach ($row as $cell) {
                    $html .= "<td>" . htmlspecialchars((string)($cell ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                }
                $html .= "</tr>";
            }
            $html .= "</tbody></table></body></html>";
            $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');
            return $pdf->download($filename);
        }

        // ── HTML ────────────────────────────────────────────────────────────────
        if ($format === 'html') {
            $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>th{background:#E5E5E5;}td,th{border:1px solid #ccc;padding:4px;}</style></head><body>';
            $html .= "<p>" . htmlspecialchars($data['th'][0], ENT_QUOTES, 'UTF-8') . "</p>";
            $html .= "<p>" . htmlspecialchars($data['pr'][0], ENT_QUOTES, 'UTF-8') . "</p>";
            $html .= "<table border='1' cellspacing='0' width='100%'><thead><tr>";
            foreach ($mapping_keys as $key) {
                $html .= "<th>" . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . "</th>";
            }
            $html .= "</tr></thead><tbody>";
            foreach ($data as $k => $row) {
                if (in_array($k, ['th', 'pr', 'head'])) continue;
                $html .= "<tr>";
                foreach ($row as $cell) {
                    $html .= "<td>" . htmlspecialchars((string)($cell ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                }
                $html .= "</tr>";
            }
            $html .= "</tbody></table></body></html>";
            $tempPath = tempnam(sys_get_temp_dir(), 'export_') . '.html';
            file_put_contents($tempPath, $html);
            return Response::download($tempPath, $filename, ['Content-Type' => 'text/html; charset=UTF-8'])->deleteFileAfterSend();
        }

        // ── CSV / TXT : UTF-8 BOM ───────────────────────────────────────────────
        $separator = ($format === 'txt') ? "\t" : ';';
        $tempPath  = tempnam(sys_get_temp_dir(), 'export_') . '.' . $format;
        $handle    = fopen($tempPath, 'w');
        fwrite($handle, "\xEF\xBB\xBF");
        foreach ($data as $k => $row) {
            if ($k === 'head') {
                fputcsv($handle, array_map(fn($v) => (string)($v ?? ''), $row), $separator);
                continue;
            }
            // Préserver les zéros de tête (ex. matricule "0000123456") à l'ouverture
            // du CSV dans Excel : on enveloppe la valeur en formule texte ="...".
            // (Uniquement pour le CSV ; le TXT reste inchangé.)
            fputcsv($handle, array_map(function ($v) use ($format) {
                $s = (string)($v ?? '');
                if ($format === 'csv' && $s !== '' && preg_match('/^0\d*$/', $s)) {
                    return '="' . $s . '"';
                }
                return $s;
            }, $row), $separator);
        }
        fclose($handle);

        $contentType = ($format === 'txt') ? 'text/plain; charset=UTF-8' : 'text/csv; charset=UTF-8';
        return Response::download($tempPath, $filename, ['Content-Type' => $contentType])->deleteFileAfterSend();
    }

    /**
     * get_mapping
     */
    private function get_mapping($request)
    {
        $isAdmin = $this->user->role_user->role->id === 1;

        $alls = [
            '#' => '$activity->id',
            'app.last_name' => '$assigned_training->user->lname',
            'app.first_name' => '$assigned_training->user->fname',
            'app.matricule_id' => '$assigned_training->user->uid',
            'users.person_id' => '$assigned_training->user->person_id ?? ""',
            'app.nap' => '$assigned_training->user->nas',
            'users.department' => '$assigned_training->user->department->name',
            'users.sub_department' => '$assigned_training->user->subdepartment->name',
            'users.employer' => '$assigned_training->user->employer->name',
            'users.location_division' => '$assigned_training->user->location->name',
            'users.team' => '$assigned_training->user->team->name',
            'users.language' => '$assigned_training->user->lang',
            'app.employee_category' => '$assigned_training->user->employee_category->name ?? ""',
            'app.training_name' => '$assigned_training->training->name',
            'app.prefix' => '$assigned_training->training->prefix',
            'app.type' => '$activity->type',
            'app.trainer_id' => '$assigned_training->trainer->lname . " " . $assigned_training->trainer->fname',
            'app.date' => '$activity->date',
            'app.status' => '$activity->status',
            'app.duration_hms' => '$this->sec_to_time_full($activity->duration)',
            'app.notes' => '$activity->notes',
            'app.platform_name' => '$assigned_training->training->platform->type',
            'app.attest_date' => '$assigned_training->attest_date',
            'app.cert_date' => '$assigned_training->cert_date',
            'app.cat_name' => '$assigned_training->training->category->new_name',
            'app.training_passed' => '$assigned_training->completed',
            'users.job'           => '$assigned_training->user->work->name ?? ""',
            'users.section'       => '$assigned_training->user->section->name ?? ""',
            'app.training_department'        => '$assigned_training->training->department->name ?? ""',
            'app.training_sub_department'    => '$assigned_training->training->subdepartment->name ?? ""',
            'app.training_location_division' => '$assigned_training->training->location->name ?? ""',
        ];

        // Colonnes réservées au super_formateur (role_id = 1) uniquement
        if ($isAdmin) {
            $alls['users.place_of_birth'] = '$assigned_training->user->place_of_birth->name ?? ""';
            $alls['users.date_of_birth']  = '$assigned_training->user->dateofbirth ?? ""';
        }
        $request_data = $request->all();
        $format = $request_data['format'] ?? '';
        unset($request_data['_token']);
        unset($request_data['format']);
        $alls_new = [];
        if (count($request_data) && $format) {
            foreach ($alls as $key => $val) {
                if (in_array($key, $request_data)) {
                    $alls_new[$key] = $val;
                }
            }
            $alls = $alls_new;
        }

        $keys = [];
        $vals = [];
        $maps = [];
        foreach ($alls as $key => $val) {
            $keys[] = __($key);
            $vals[] = $val;
            $maps[$key] = __($key);
        }
        return [
            'alls' => $alls,
            'keys' => $keys,
            'vals' => $vals,
            'maps' => $maps
        ];
    }

    /**
     * documents
     */
    public function documents(Request $request, $locale)
    {
        $assigned_training_id = $request->id;
        $assigned_training = AssignedTraining::find($assigned_training_id);

        if ($assigned_training) 
        {
            $documents = $this->unserialize($assigned_training->documents);
            Session::put('downloads', $documents);
            $result_html = '';
            foreach ($documents as $document_name => $document_path)
            {
                $link_path = route('other.download', [$locale, $document_name]);
                $action = route('assigned-training.document.delete', [$locale, $document_name]);
                $id = $assigned_training->id;
                $name = $document_name;
                $message_question = __('message.training_confirm_delete_file');
                $message_warning = '';
                $action = "set_data_delete('" .  $action . "', '" .  $id . "', '" .  addslashes($name) . "', '" .  $message_warning . "', '" .  $message_question . "')";
                $result_html .= '
                    <div class="row m-2">
                        <div class="col-md-9">
                            <a href="' . $link_path . '">' . $document_name . '</a>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="' .  $link_path . '" class="text-primary edit" data-bs-toggle-tooltip="' . __('app.download') . '">
                                <i class="ti ti-download fs-5"></i>
                            </a>
                            <!--
                            <a href="#" onclick="' . $action . '" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="'.  __('title.delete') .'">
                                <i class="ti ti-trash fs-5"></i>
                            </a>
                            -->
                            <a href="javascript:void()" onclick="delete_document(\''. $document_name . '\', ' . $id .')" class="text-danger delete" data-bs-toggle-tooltip="'.  __('title.delete') .'">
                                <i class="ti ti-trash fs-5"></i>
                            </a>
                        </div>
                    </div>
                ';
            }

            return $result_html;
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * delete_document
     */
    public function delete_document(Request $request, $locale)
    {
        $assigned_training_id = $request->id;
        $filename = $request->filename;
        $assigned_training = AssignedTraining::find($assigned_training_id);

        if ($assigned_training)
        {
            $this->check_company($assigned_training);

            $documents = $this->unserialize($assigned_training->documents);

            if (array_key_exists($filename, $documents))
            {
                if (Storage::exists($documents[$filename]))
                {
                    Storage::delete($documents[$filename]);
                }
                unset($documents[$filename]);
                $assigned_training->update(["documents" => serialize($documents)]);
            }
        }

        return $this->documents($request, $locale);
    }
}
