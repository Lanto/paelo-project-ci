<?php

namespace App\Http\Controllers\User;

use Illuminate\Support\Facades\View;
use App\Http\Controllers\Controller;
use App\Models\JobTrainingGroup;
use App\Http\Controllers\TMController;
use App\Http\Controllers\Training\UserTrainingController;
use App\Mail\FriendlyReminderMail;
use App\Mail\UserCreated;
use App\Mail\ResetPassword;
use App\Models\CompetencyUser;
use App\Models\Instructor;
use App\Models\Supervisor;
use App\Models\UserTraining;
use App\Models\TrainingService;
use App\Models\User;
use App\Models\Competency;
use App\Models\PlaceOfBirth;
use App\Models\Company;
use App\Models\Trainer;
use App\Models\Department;
use App\Models\Location;
use App\Models\WorkStatus;
use App\Models\Subdepartment;
use App\Models\Employer;
use App\Models\Section;
use App\Models\Subjob;
use App\Models\Team;
use App\Models\EmployeCategory;
use App\Models\Langs;
use App\Models\PortOfRegistry;
use App\Models\Role;
use App\Models\RolesRoutes;
use App\Models\Training;
use App\Models\UsersRoles;
use App\Models\Work;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Models\Equipement;
use App\Models\Form;
use App\Models\Module;
use App\Models\Platform;
use App\Models\Report;
use App\Models\RList;
use App\Models\Signer;
use App\Models\TrainingLevel;
use App\Models\TrainingResult;
use App\Models\ExternalTrainingFolder;
use App\Models\AzureConnection;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Session;
use App\Models\Matricule;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException as QrCodeValidationException;
use App\Mail\ReinitializePasswordMail;
use App\Models\Setting;
use App\Models\Evaluation;
use App\Models\AssignedTraining;
use App\Models\CompetencyCard;
use App\Mail\TemporaryApproval;
use App\Mail\UserReactivated;
use App\Models\JobFamily;
use App\Models\Logs;
use App\Models\UserTrainingJob;

class UserController extends Controller
{
    protected $data;

    /**
     * Display the dashboard view.
     */
    public function list($locale = null, $id = null)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale ?? $this->locale)) {
            return $redirect;
        }

        $users = User::where('company_id', $this->user->company_id)->get();
        return view('management.users.list', compact('users'));
    }

    /**
     * List all users.
     */
    public function index(Request $request, $locale, $is_temporary = 0)
    {
        return $this->get_list($request, $locale, $is_temporary);
    }

    /**
     * List all users temporary.
     */
    public function index_temporary(Request $request, $locale)
    {
        $is_temporary = 1;

        return $this->get_list($request, $locale, $is_temporary);

        $request->session()->put('management.users.list.is_temporary');
    }

    /**
     * get_list
     */
    public function get_list(Request $request, $locale, $is_temporary = 0)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale)) {
            return $redirect;
        }

        $data = $this->set_data();

        $request_data = $request->all();
        $parameters = $this->set_parameter($request_data);
        $parameters['locale'] = $locale;

        $request->session()->put('management.users.list.is_temporary', $is_temporary);
        $data['is_temporary'] = $is_temporary;

        $request_data['is_temporary'] = $is_temporary;
        $request_data = $this->set_request_data($request_data);

        $qb = $this->get_qb($is_temporary);
        $perPage = $request->input('per_page');

        if ($perPage === 'all') {
            // Paginate using the total count so all results are shown on a single page
            $count = $qb->count();
            $users = $qb->paginate($count ?: 1)->appends($request->except('page'));
        } else {
            $perPage = is_numeric($perPage) ? (int) $perPage : $this->setting->paginate;
            $users = $qb->paginate($perPage)->appends($request->except('page'));
        }

        $supervisor_id = $request->input('supervisor_id', 0);
        $data['supervisors'] = User::where('id', $supervisor_id)->get();

        $users = $this->get_qb($is_temporary)->with(['team', 'section', 'subjob', 'work'])->paginate($this->setting->paginate);
        $data['users'] = $users;

        $data['parameters'] = $parameters;

        if ($is_temporary == 1) {
            $data['status'] = [-2 => __('users.pending'), -1 => __('users.authorized')];
            return view('management.users.list-temporary', $data);
        } else {
            return view('management.users.index', $data);
        }
    }

    /**
     * get_qb
     */
    public function get_qb($is_temporary)
    {
        $users_qb = User::select('users.*');
        $users_qb = $users_qb->leftJoin('users_roles', 'users_roles.user_id', '=', 'users.id');
        $users_qb = $users_qb->where('users.is_deleted', 0);
        $users_qb = $users_qb->where('users.company_id', $this->company->id);

        // Sécurité strainer1 : un opérateur strainer1 non-administrateur ne doit pas
        // voir les comptes de rôle administrator (7), pour empêcher tout "login as"
        // vers un administrateur et le contournement des restrictions.
        if ($this->strainerRestrictedToNonAdmin()) {
            $users_qb->whereNotIn('users.id', function ($sub) {
                $sub->select('user_id')
                    ->from('users_roles')
                    ->where('role_id', 7);
            });
        }

        $this->scopeContractorEmployer($users_qb);

        if ($is_temporary == 1) {
            $users_qb = $users_qb->whereIn('users.status', [-2, -1]);
            $this->restrictTemporaryProfilesToDesignatedApprover($users_qb);
        } else {
            $users_qb = $users_qb
                ->whereNotIn('users.status', [-1, -2]);

        }

        $this->set_qb('matricule_id', 'users.uid', 'like', $users_qb);
        $this->set_qb('fname', 'users.fname', 'like', $users_qb);
        $this->set_qb('lname', 'users.lname', 'like', $users_qb);
        $this->set_qb('username', 'users.username', 'like', $users_qb);
        $this->set_qb('place_of_birth_id', 'users.place_of_birth_id', '=', $users_qb);
        $this->set_qb('role_id', 'users_roles.role_id', '=', $users_qb);
        $this->set_qb('work_id', 'users.work_id', '=', $users_qb);
        $this->set_qb('job_family_id', 'users.job_family_id', '=', $users_qb);
        $this->set_qb('email', 'users.email', 'like', $users_qb);
        $this->set_qb('email2', 'users.email2', 'like', $users_qb);
        $this->set_qb('lang', 'users.lang', '=', $users_qb);
        $this->set_qb('sex', 'users.sex', '=', $users_qb);
        $this->set_qb('datestart', 'users.datestart', 'between', $users_qb);
        $this->set_qb('datestop', 'users.datestop', 'between', $users_qb);
        $this->set_qb('department_id', 'users.department_id', '=', $users_qb);
        $this->set_qb('subdepartment_id', 'users.subdepartment_id', '=', $users_qb);
        $this->set_qb('location_id', 'users.location_id', '=', $users_qb);
        $this->set_qb('employe_category_id', 'users.employe_category_id', '=', $users_qb);
        $this->set_qb('employer_id', 'users.employer_id', '=', $users_qb);
        $this->set_qb('team_id', 'users.team_id', '=', $users_qb);
        $this->set_qb('section_id', 'users.section_id', '=', $users_qb);
        $this->set_qb('job_family_id', 'users.job_family_id', '=', $users_qb);
        $this->set_qb('subjob_id', 'users.subjob_id', '=', $users_qb);
        
        // Filter by supervisor
        if (request()->filled('supervisor_id')) {
            $supervisorId = request('supervisor_id');
            $users_qb = $users_qb->whereRaw('FIND_IN_SET(?, users.supervisor)', [$supervisorId]);
        }
        
        $this->set_qb('lockout', 'users.is_lockout_resp', '=', $users_qb);
        $this->set_qb('procedure', 'users.is_procedure_resp', '=', $users_qb);
        $this->set_qb('minority', 'users.minority', '=', $users_qb);
        $this->set_qb('job_status', 'users.job_status', '=', $users_qb);
        if (request()->filled('status')) {
            $statusFilter = request('status');
            if ($statusFilter === 'active') {
                $users_qb->whereIn('users.status', User::STATUSES_ACTIVE)
                    ->where('is_deleted', '!=', 1);
            } elseif ($statusFilter === 'inactive') {
                $users_qb->whereIn('users.status', User::STATUSES_INACTIVE)
                    ->where('is_deleted', '!=', 1);
            }
            // Si c'est un nombre (ex: pour compatibilité), on garde l'ancien comportement
            elseif (is_numeric($statusFilter)) {
                $users_qb->where('users.status', (int) $statusFilter);
            }
        }
        $this->set_qb('date_last_login', 'users.last_login_at', 'between', $users_qb);

        // Gestion du tri
        $sortBy = request('sort_by', 'uid');
        $sortDir = request('sort_dir', 'asc');
        $allowed = ['uid', 'fname', 'lname', 'username','role_id','work_id','job_family_id','subjobs_id','email','email2','lang','sex','datestart','datestop','department_id','subdepartment_id','employe_category_id','employer_id','team_id','lockout','job_status','status','date_last_login'];
        $allowed = ['uid', 'fname', 'lname', 'username', 'role_id', 'work_id','job_family_id','subjobs_id','email', 'email2', 'lang', 'sex', 'datestart', 'datestop', 'section_id', 'department_id', 'subdepartment_id', 'employe_category_id', 'location_id', 'employer_id', 'lockout', 'job_status', 'status', 'date_last_login', 'dateofbirth'];

        if (!in_array($sortBy, $allowed)) $sortBy = 'uid';
        if (!in_array(strtolower($sortDir), ['asc', 'desc'])) $sortDir = 'asc';

        $users_qb->orderBy($sortBy, $sortDir);

        return $users_qb;
    }

    /**
     * Un formateur ne voit que les profils temporaires dont il a été désigné approbateur.
     */
    private function restrictTemporaryProfilesToDesignatedApprover($query): void
    {
        if ((int) optional($this->user->role_user)->role_id !== Role::TRAINER_ROLE_ID) {
            return;
        }

        $trainerId = (int) $this->user->id;

        $query->where(function ($q) use ($trainerId) {
            $q->where('users.authorizer', $trainerId)
                ->orWhereJsonContains('users.approval_responsible', $trainerId)
                ->orWhereJsonContains('users.approval_responsible', (string) $trainerId);
        });
    }


    /**
     * set_parameter
     */
    public function set_parameter($parameters)
    {
        if (!array_key_exists('matricule_id', $parameters)) $parameters['matricule_id'] = '';
        if (!array_key_exists('fname', $parameters)) $parameters['fname'] = '';
        if (!array_key_exists('lname', $parameters)) $parameters['lname'] = '';
        if (!array_key_exists('username', $parameters)) $parameters['username'] = '';
        if (!array_key_exists('place_of_birth_id', $parameters)) $parameters['place_of_birth_id'] = '';
        if (!array_key_exists('role_id', $parameters)) $parameters['role_id'] = '';
        if (!array_key_exists('work_id', $parameters)) $parameters['work_id'] = '';
        if (!array_key_exists('job_family_id', $parameters)) $parameters['job_family_id'] = '';
        if (!array_key_exists('email', $parameters)) $parameters['email'] = '';
        if (!array_key_exists('email2', $parameters)) $parameters['email2'] = '';
        if (!array_key_exists('lang', $parameters)) $parameters['lang'] = '';
        if (!array_key_exists('sex', $parameters)) $parameters['sex'] = '';
        if (!array_key_exists('datestart', $parameters)) $parameters['datestart'] = '';
        if (!array_key_exists('datestop', $parameters)) $parameters['datestop'] = '';
        if (!array_key_exists('department_id', $parameters)) $parameters['department_id'] = '';
        if (!array_key_exists('subdepartment_id', $parameters)) $parameters['subdepartment_id'] = '';
        if (!array_key_exists('location_id', $parameters)) $parameters['location_id'] = '';
        if (!array_key_exists('employe_category_id', $parameters)) $parameters['employe_category_id'] = '';
        if (!array_key_exists('employer_id', $parameters)) $parameters['employer_id'] = '';
        if (!array_key_exists('team_id', $parameters)) $parameters['team_id'] = '';
        if (!array_key_exists('section_id', $parameters)) $parameters['section_id'] = '';
        if (!array_key_exists('subjob_id', $parameters)) $parameters['subjob_id'] = '';
        if (!array_key_exists('job_family_id', $parameters)) $parameters['job_family_id'] = '';
        if (!array_key_exists('lockout', $parameters)) $parameters['lockout'] = '';
        if (!array_key_exists('procedure', $parameters)) $parameters['procedure'] = '';
        if (!array_key_exists('minority', $parameters)) $parameters['minority'] = '';
        if (!array_key_exists('job_status', $parameters)) $parameters['job_status'] = '';
        if (!array_key_exists('status', $parameters)) $parameters['status'] = '';
        if (!array_key_exists('date_last_login', $parameters)) $parameters['date_last_login'] = '';

        return $parameters;
    }

    /**
     * set_data
     */
    public function set_data()
    {
        $data = [];

        $data['place_of_births'] = PlaceOfBirth::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['roles'] = Role::where('status', 1)->get();
        $data['langs'] = Langs::all();
        $data['subdepartments'] = Subdepartment::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['departments'] = Department::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['locations'] = Location::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['employe_categories'] = EmployeCategory::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['employers'] = Employer::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['lockouts'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['procedures'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['minorities'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['status'] = [
            'inactive' => __('users.inactive'),
            'active'   => __('users.active'),
        ];
        $data['sexes'] = [0 => __('users.male'), 1 => __('users.female'), -1 => __('app.other')];
        $data['works'] = Work::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['jobs_family'] = JobFamily::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['teams'] = Team::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['sections'] = Section::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['subjobs'] = Subjob::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['supervisors'] = [];
        $job_status = WorkStatus::where('company_id', $this->company->id)->orderBy('name')->get();
        if ($job_status->isEmpty()) {
            $job_status = WorkStatus::where('company_id', 1)->orderBy('name')->get();
        }
        $data['job_status'] = $job_status;

        return $data;
    }

    /**
     * View user details.
     */
    public function view(Request $request, $locale, $id)
    {

        $editor = Auth::user(); // l'utilisateur connecté (celui qui fait l'action)
        $rols = [];
        $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])
            ->where('company_id', $this->company->id)
            ->where('user_id', $id)
            ->get();
        $competencies = Competency::where('company_id', $this->company->id)->get();
        $UserRole = UsersRoles::all();
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $users = User::where('company_id', $this->company->id)->get();
        // Eager loading des relations utilisées par les onglets "Formations" (évite un
        // N+1 massif : sans cela, chaque user_training déclenchait des dizaines de
        // requêtes pour training, modules, tasks, track_records, etc. — d'où les pages
        // qui mettaient plusieurs minutes à charger pour les gros dossiers).
        $user = User::with([
            'user_forms.form',
            'user_trainings.training.modules.tasks',
            'user_trainings.training.category',
            'user_trainings.training.platform',
            'user_trainings.training.department',
            'user_trainings.training.subdepartment',
            'user_trainings.training.section',
            'user_trainings.training.work',
            'user_trainings.training.location',
            'user_trainings.training.equipement',
            'user_trainings.user_training_modules',
            'user_trainings.track_records',
            'user_trainings.assigned_trainings',
        ])->findOrFail($id);
        $this->check_company($user); //null


        $companies = Company::all();
        $placeofbirths = PlaceOfBirth::where('company_id', $this->company->id)->get();
        $subdepartments = Subdepartment::where('company_id', $this->company->id)->get();
        $departments = Department::where('company_id', $this->company->id)->get();
        $employers = Employer::where('company_id', $this->company->id)->get();
        $sections = Section::where('company_id', $this->company->id)->get();
        $portofregistrys = PortOfRegistry::where('company_id', $this->company->id)->get();
        $locations = Location::where('company_id', $this->company->id)->get();
        $teams = Team::where('company_id', $this->company->id)->get();
        $employeeCategories = EmployeCategory::where('company_id', $this->company->id)->get();
        $jobs = Work::where('company_id', $this->company->id)->get();
        $jobs_family = JobFamily::where('company_id', $this->user->company_id)->get();
        $subjobs= Subjob::where('company_id', $this->company->id)->get();
        if ($editor && $editor->id == 1 && $editor->company_id == 1) {
            $rols = Role::all();
        } else {
            $rols = Role::where('id', '!=', 7)->get();
        }
        $langues = Langs::all();
        $documents = ExternalTrainingFolder::where('user_id', $id)->get();
        // $trainings = $training_name = Training::where('company_id', $this->company->id)->get();
        $is_temporary = $request->session()->get('management.users.list.is_temporary');
        $data = array();
        $job_training_groups = JobTrainingGroup::where('company_id', $this->company->id)->get();
        $data['job_training_groups'] = $job_training_groups;
        $trainers = Trainer::where('company_id', $this->company->id)->get();
        $trainer_ids = [];
        foreach ($trainers as $trainer) {
            $trainer_ids[] = $trainer->id;
        }
        $data['trainers'] = $trainers;

        $trainer_users = User::where('company_id', $this->company->id)->whereNotIn('id', $trainer_ids)->get();
        $data['trainer_users'] = $trainer_users;
        //TRAINING AFFICHAGE
        $categories = Category::where('id', '<=', 6)->get();
        foreach ($categories as $category) {
            $data['training_' . $category->id] = array();
        }

        /*
        $count_all_training = 0;
        $count_disable_training = 0;
        $count_paid_training = 0;
        $count_immutable_training = 0;
        $trainings = Training::where('company_id', $this->company->id)->get();
        foreach ($trainings as $i => $training) {
            $training->duration_th = $this->sec_to_time($training->duration_th);
            $training->duration_pr = $this->sec_to_time($training->duration_pr);
            $data['training_' . $training->category_id][$i] = $training;
            $count_all_training++;
            if ($training->disable) $count_disable_training++;
            if ($training->paid) $count_paid_training++;
            if ($training->is_immutable) $count_immutable_training++;
        }

        $data['count_all_training'] = $count_all_training;
        $data['count_disable_training'] = $count_disable_training;
        $data['count_paid_training'] = $count_paid_training;
        $data['count_immutable_training'] = $count_immutable_training;

        $data['forms_7'] = Form::where('company_id', $this->company->id)->where('category_id', 7)->get();

        $data['forms_9'] = Form::where('company_id', $this->company->id)->where('category_id', 9)->get();

        $data['reports'] = Report::where('company_id', $this->company->id)->get();
        */
        $categories = Category::where('id', '<=', 9)
            ->where('id', '!=', 8)
            ->orderBy('id', 'ASC')
            ->get();
        $data["categories"] = $categories;
        foreach ($categories as $category) {
            $data['user_trainings_' . $category->id] = [];
        }
        foreach ($user->user_trainings as $user_training) {
            if ($user_training->training->platform_id != 2) {
                $user_training->training->duration = $this->sec_to_time($user_training->training->duration_pr + $user_training->training->duration_pr);
                $data['user_trainings_' . $user_training->training->category_id][] = $user_training;
            }
        }

        // Récupération des formations présentielles (platform_id = 2) depuis la même table
        $user_presentiel_trainings = $user->user_trainings()
            ->where('platform_id', 2)
            ->with('assigned_trainings')
            ->get();

            // Pour les formations présentielles, récupérer le nom via la relation training
        // (training_id pointe maintenant correctement vers la table training)
        foreach ($user_presentiel_trainings as $user_training) {
            if ($user_training->training && $user_training->training->id) {
                $user_training->training->duration = $this->sec_to_time($user_training->training->duration_pr + $user_training->training->duration_th);
            } elseif ($user_training->presentiel_id) {
                // Fallback : si training_id ne résout pas, utiliser presentiel_id
                $presentiel = \App\Models\Presentiel::find($user_training->presentiel_id);
                if ($presentiel) {
                    $original_training = \App\Models\Training::find($presentiel->training_id);
                    if ($original_training) {
                        $user_training->training = $original_training;
                        $user_training->training->duration = $this->sec_to_time($original_training->duration_pr + $original_training->duration_th);
                    }
                }
            }
        }

        $data['user_forms_7'] = [];
        $data['user_forms_9'] = [];
        foreach ($user->user_forms as $user_form) {
            // Exclure les formulaires de rencontre complétés de l'affichage
            if ($user_form->form->is_meeting == 1 && $user_form->completed == 1) {
                continue;
            }

            if ($user_form->form->category_id == 7) {
                $data['user_forms_7'][] = $user_form;
            }
            if ($user_form->form->category_id == 9) {
                $data['user_forms_9'][] = $user_form;
            }
        }
        $data['user_reports'] = $user->user_reports;
        $data['is_assign'] = false;


        // Récupération des statuts avec la logique corrigée
        $job_status_collection = WorkStatus::where('company_id', $this->company->id)->get();
        if ($job_status_collection->isEmpty()) {
            // Charger tous les statuts de l'entreprise par défaut (company_id = 1)
            $job_status = WorkStatus::where('company_id', 1)->get();
        } else {
            $job_status = $job_status_collection;
        }

        // Récupérer les parcours d'emploi de l'utilisateur
        $jobItineraries = $this->getJobItineraries($id);
        $tmController = new TMController($request);
        $data = $tmController->set_result('itinerary_job', [], $data, $id);
        $result_job_training_groups = $data['result_job_training_groups'];
        $result_itinerary_job = $data['result_itinerary_job'] ?? [];
        $user_training_jobs = UserTrainingJob::with([
            'job_training_group.trainings.category',
            'job_training_group.trainings.platform',
            'job_training_group.competencies',
        ])->where('user_id', $user->id)->get();
        JobTrainingGroup::mergeUserItineraryCompetencies(
            $result_job_training_groups,
            $result_itinerary_job,
            $user->id,
            $user_training_jobs,
            CompetencyUser::where('user_id', $user->id)->get()->keyBy('competency_id')
        );
        $data['result_job_training_groups'] = $result_job_training_groups;
        $data['result_itinerary_job'] = $result_itinerary_job;

        if ($user->supervisor)
        {
            $supervisor = explode(',', $user->supervisor);
            $user->supervisor = User::whereIn('id', $supervisor)->get();
        }
        else 
        {
            $user->supervisor = [];
        }
        
        return view('management.users.view', $data, compact(
            'user',
            'langues',
            'rols',
            'employeeCategories',
            'teams',
            'locations',
            'subdepartments',
            'departments',
            'portofregistrys',
            'companies',
            'placeofbirths',
            'employers',
            'sections',
            'jobs',
            'jobs_family',
            'subjobs',
            'is_temporary',
            'trainers',
            // 'trainings',
            // 'training_name',
            'competencies',
            'competencyUsers',
            'services',
            'users',
            'job_training_groups',
            'documents',
            'job_status',
            'user_presentiel_trainings', // Ajout de la variable à la vue
            'jobItineraries' // Ajout des parcours d'emploi
        ));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(Request $request)
    {
        if (optional(Auth::user()->role_user)->role_id === 6) {
            abort(403);
        }

        $editor = Auth::user(); // l'utilisateur connecté (celui qui fait l'action)
        $rols = [];
        $companies = Company::all();
        $placeofbirths = PlaceOfBirth::where('company_id', $this->company->id)->get();
        $UserRole = UsersRoles::all();
        $subdepartments = Subdepartment::where('company_id', $this->company->id)->get();
        //$job_status = WorkStatus::where('company_id', $this->company->id)->get();
        $departments = Department::where('company_id', $this->company->id)->get();
        $employers = Employer::where('company_id', $this->company->id)->get();
        $sections = Section::where('company_id', $this->company->id)->get();
        $portofregistrys = PortOfRegistry::where('company_id', $this->company->id)->get();
        $locations = Location::where('company_id', $this->company->id)->get();
        $teams = Team::where('company_id', $this->company->id)->get();
        $employeeCategories = EmployeCategory::where('company_id', $this->company->id)->get();
        $jobs = Work::where('company_id', $this->company->id)->get();
        $jobs_family = JobFamily::where('company_id', $this->user->company_id)->get();
        $subjobs= Subjob::where('company_id', $this->company->id)->get();
        if ($editor && $editor->id == 1 && $editor->company_id == 1) {
            $rols = Role::all();
        } else {
            if ($this->user->username == 'strainer1') {
                $rols = Role::where('id', '!=', 7)->get();
            } else {
                $rols = Role::whereNotIn('id', [7, 8])->get();
            }
        }

  
        $langues = Langs::all();
        $order = [3, 1,2,4];
        $langues = $langues->sortBy(function($langue) use ($order) {
            return array_search($langue->id, $order) ?? 999;
        })->values(); 

        //$is_temporary = $request->session()->get('management.users.list.is_temporary');
        $is_temporary = $request->session()->get('management.users.list.is_temporary', 0); // Valeur par défaut 0

        $company = Company::find($this->user->company_id);

        // Récupération des statuts avec la logique corrigée
        $job_status_collection = WorkStatus::where('company_id', $this->company->id)->get();
        if ($job_status_collection->isEmpty()) {
            // Charger tous les statuts de l'entreprise par défaut (company_id = 1)
            $job_status = WorkStatus::where('company_id', 1)->get();
        } else {
            $job_status = $job_status_collection;
        }
        $is_create = true;


        return view('management.users.create', compact(
            'is_create',
            'langues',
            'rols',
            'employeeCategories',
            'teams',
            'locations',
            'subdepartments',
            'departments',
            'portofregistrys',
            'companies',
            'placeofbirths',
            'employers',
            'sections',
            'jobs',
            'subjobs',
            'jobs_family',
            'is_temporary',
            'job_status',
            'company'
        ));
    }

    /**
     * Store a newly created user in the database.
     */
    public function store($locale, Request $request): RedirectResponse
    {
        if (optional(Auth::user()->role_user)->role_id === 6) {
            abort(403);
        }

        $this->normalizeEmployerIdInput($request);

        $validatedData = $request->validate(
            $this->userFormValidationRules($request),
            $this->userFormValidationMessages()
        );

        $this->assertEmployerWhenContractorRole($request);
        $validatedData['employer_id'] = $this->resolvedEmployerIdFromRequest($request);

        // ✅ 1. Vérifier qu'au moins un email est fourni (POUR TOUS)
        if (!$request->email && !$request->email2) {
            return redirect()->back()->withErrors([
                'email' => __('users.email_or_email2_required'),
                'email2' => __('users.email_or_email2_required'),
            ])->withInput();
        }

        // ✅ 1bis. Unicité du matricule (uid) par compagnie : un matricule ne peut pas
        // être réutilisé pour plusieurs utilisateurs de la même compagnie.
        if (!empty($validatedData['uid'])) {
            $uidExists = User::where('company_id', $this->company->id)
                ->where('uid', $validatedData['uid'])
                ->where('is_deleted', 0)
                ->exists();
            if ($uidExists) {
                return redirect()->back()
                    ->withErrors(['uid' => __('users.matricule_already_used', ['matricule' => $validatedData['uid']])])
                    ->withInput();
            }
        }

        // ✅ 2. Vérification d’unicité des e-mails → selon la config Azure de la compagnie
        $companyId = $validatedData['company_id'] ?? null;
        $azureConnection = $companyId
            ? AzureConnection::where('company_id', $companyId)->first()
            : null;

        if ($azureConnection?->enforce_email_uniqueness) {
            $emailsToCheck = array_filter([$request->email, $request->email2]);
            foreach ($emailsToCheck as $mail) {
                $exists = User::where(function ($query) use ($mail) {
                    $query->where('email', $mail)->orWhere('email2', $mail);
                })->exists();

                if ($exists) {
                    return redirect()->back()
                        ->withErrors(['email' => __('users.email_already_used', ['email' => $mail])])
                        ->withInput();
                }
            }
        }

        // ✅ 3. Gestion de l’avatar
        if ($request->hasFile('avatar')) {
            $file_paths = $this->store_files($request->file('avatar'), 'images');
            $validatedData['avatar'] = current($file_paths);
        }

        $validatedData['ref'] = hash('sha256', ($validatedData['username'] ?? '') . '-' . ($validatedData['company_id'] ?? ''));

        $supervisor = $validatedData['supervisor'] ?? null;
        if ($supervisor)
        {
            $validatedData['supervisor'] = implode(',', $supervisor);
        }

        DB::beginTransaction();

        try {
            // ✅ 4. Gestion du matricule
            $matricule = Matricule::firstOrCreate(
                ['company_id' => $this->company->id],
                ['counter' => 1]
            );

            if (empty($validatedData['uid'])) {
                $company_prefix = $this->getThreeFirstLetters($this->company->name);
                do {
                    $company_matric = str_pad($matricule->counter, 5, "0", STR_PAD_LEFT);
                    $candidate = $company_prefix . $company_matric;
                    $taken = User::where('company_id', $this->company->id)
                        ->where('uid', $candidate)
                        ->where('is_deleted', 0)
                        ->exists();
                    if ($taken) {
                        $matricule->counter++;
                    }
                } while ($taken);
                $validatedData['uid'] = $candidate;
            }

            unset($validatedData['role_id']);
            
            $user = new User($validatedData);

            // ✅ 4.b Unicité du username par compagnie
            // Si aucun username fourni ou s'il existe déjà pour cette compagnie,
            // on génère automatiquement un username unique avec suffixe numérique.
            if (empty($user->username)) {
                $user->setUsername($user->lname ?? '', $user->fname ?? '');
            } else {
                $usernameAlreadyExists = User::where('company_id', $user->company_id)
                    ->where('username', $user->username)
                    ->where('is_deleted', 0)
                    ->exists();

                if ($usernameAlreadyExists) {
                    $user->username = $user->generateUsername($user->lname ?? '', $user->fname ?? '');
                }
            }

            // Met à jour le ref selon le username final et la compagnie
            $user->ref = hash('sha256', ($user->username ?? '') . '-' . ($user->company_id ?? ''));

            // ✅ 5. Règle du statut : selon la config Azure de la compagnie
            if ($azureConnection?->force_status_active) {
                $user->status = 1;
            } else {
                $status = $user->status;
                if (is_null($status) || $status === '' || $status == 1 || $status == '1') {
                    $user->status = 3;
                }
            }

            // ✅ Mot de passe en clair
            if (!empty($validatedData['password'])) {
                $user->password_plain = $validatedData['password'];
            }
            // Conserver le mot de passe en texte clair
            if (!empty($validatedData['password'])) {
                $user->password_plain = $validatedData['password'];
            }
            // Ensure password is set (Laravel will auto-hash if using 'hashed' cast)
            if (!empty($validatedData['password'])) {
                $user->password = $validatedData['password'];
                $user->password_plain = $validatedData['password'];
            } else {
                // Either require it or generate one
                throw new \Exception(__('auth.password_min_8_chars'));
            }
            $user->save();

            $role_id = $request->input('role_id');


            if ($user) {
                $matricule->counter = $matricule->counter + 1;
                $matricule->save();
            }

            // ✅ 7. Assignation du rôle
            UsersRoles::create([
                'user_id' => $user->id,
                'role_id' => $request->input('role_id'),
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            // Conserver les saisies de l'utilisateur (withInput) pour ne pas vider
            // le formulaire, et exposer le détail de l'erreur pour faciliter le
            // diagnostic côté utilisateur/support.
            return redirect()->back()
                ->withErrors(['error' => __('users.creation_failed') . ' : ' . $e->getMessage()])
                ->withInput();
        }

        // ✅ 8. Envoi d’e-mail (si statut actif) — email pro + CC personnel si les 2 existent
        $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
        if ($recipients['to'] && !in_array($user->status, [0, '0'])) {
            \App\Helper\MailHelper::send($recipients['to'], new UserCreated($user, $request->password, $recipients['to']), $recipients['cc'], 'User created - ' . \App\Helper\MailHelper::recipientToString($recipients['to']));
        }


        // Logger l'action
        LogService::logUserCreation($user, Auth::id());

        return redirect()->route('users.list', ['locale' => $locale, 'id' => 0])
            ->with('success', __('users.user_created_successfully'));
    }


    /**
     * Show the form for editing the specified user.
     */
    public function edit($locale, $id)
    {

        $editor = Auth::user(); // l'utilisateur connecté (celui qui fait l'action)
        $rols = [];
        $user = User::with('role_user')->findOrFail($id);

        $this->check_company($user);
        
        $companies = Company::where('id', $this->company->id)->get();
        $placeofbirths = PlaceOfBirth::where('company_id', $this->company->id)->get();
        $UserRole = UsersRoles::all();
        $subdepartments = Subdepartment::where('company_id', $this->company->id)->get();

        // Récupération des statuts avec la logique corrigée
        $job_status_collection = WorkStatus::where('company_id', $this->company->id)->get();

        if ($job_status_collection->isEmpty()) {
            // Charger tous les statuts de l'entreprise par défaut (company_id = 1)
            $job_status = WorkStatus::where('company_id', 1)->get();
        } else {
            $job_status = $job_status_collection;
        }

        // Toujours inclure le statut actuel de l'utilisateur s'il existe, même
        // s'il n'appartient pas à la liste de la compagnie (ex. statut global
        // company_id = 1). Sans cela, l'option n'existe pas et le select
        // n'affiche aucune valeur sélectionnée en édition.
        if ($user->job_status && !$job_status->contains('id', $user->job_status)) {
            $current_status = WorkStatus::find($user->job_status);
            if ($current_status) {
                $job_status->push($current_status);
            }
        }
        $departments = Department::where('company_id', $this->company->id)->get();
        $employers = Employer::where('company_id', $this->company->id)->get();
        $sections = Section::where('company_id', $this->company->id)->get();
        $portofregistrys = PortOfRegistry::where('company_id', $this->company->id)->get();
        $locations = Location::where('company_id', $this->company->id)->get();
        $teams = Team::where('company_id', $this->company->id)->get();
        $employeeCategories = EmployeCategory::where('company_id', $this->company->id)->get();
        $jobs = Work::where('company_id', $this->company->id)->get();
        $jobs_family = JobFamily::where('company_id', $this->user->company_id)->get();
        $subjobs = Subjob::where('company_id', $this->company->id)->get();
        if ($editor && $editor->id == 1 && $editor->company_id == 1) {
            $rols = Role::all();
        } else {
            if ($this->user->username == 'strainer1') {
                $rols = Role::where('id', '!=', 7)->get();
            } else {
                $rols = Role::whereNotIn('id', [7, 8])->get();
            }
        }
        $langues = Langs::all();
        $is_temporary = 0;
        $company = Company::find($this->user->company_id);

        // Get the user's current role
        $currentRole = UsersRoles::where('user_id', $user->id)->first();
        $user->role_id = $currentRole ? $currentRole->role_id : null;

        // Récupérer directement la valeur depuis la base de données pour s'assurer qu'elle existe
        $password_plain_db = DB::table('users')->where('id', $id)->value('password_plain');
        Log::info("Édition de l'utilisateur ID: {$id}");
        Log::info("password_plain de l'objet user: " . ($user->password_plain ?: 'Non disponible'));
        Log::info("password_plain directement de la DB: " . ($password_plain_db ?: 'Non disponible'));

        // Si la valeur n'existe pas dans l'objet mais existe dans la DB, on la copie
        if (!$user->password_plain && $password_plain_db) {
            $user->password_plain = $password_plain_db;
            Log::info("Password plain récupéré de la DB et copié dans l'objet user: " . $user->password_plain);
        }

        /*
        if ($user->supervisor)
        {
            $supervisor = explode(',', $user->supervisor);
            $user->supervisor = User::whereIn('id', $supervisor)->get();
        }
        else 
        {
            $user->supervisor = [];
        }
        */

        return view('management.users.edit', compact(
            'user',
            'langues',
            'rols',
            'employeeCategories',
            'teams',
            'locations',
            'subdepartments',
            'departments',
            'portofregistrys',
            'companies',
            'placeofbirths',
            'employers',
            'sections',
            'jobs',
            'subjobs',
            'jobs_family',
            'job_status',
            'is_temporary',
            'company'
        ));
    }

    /**
     * Update the specified user in the database.
     */
    public function update(Request $request, $locale, $id): RedirectResponse
    {
        // Récupérer l'utilisateur une seule fois
        $user = User::with('role_user')->findOrFail($id);

        $this->check_company($user);

        // Sauvegarder l'ancien statut avant toute validation/mise à jour
        $oldStatus = $user->status;

        $this->normalizeEmployerIdInput($request);

        // ✅ 1. Validation
        $validatedData = $request->validate(
            $this->userFormValidationRules($request, $user),
            $this->userFormValidationMessages()
        );

        $this->assertEmployerWhenContractorRole($request);
        $employerId = $this->resolvedEmployerIdFromRequest($request);
        $validatedData['employer_id'] = $employerId;

        // ✅ 2. Au moins un email requis (pour tous)
        if (!$request->email && !$request->email2) {
            return redirect()->back()->withErrors([
                'email' => __('users.email_or_email2_required'),
                'email2' => __('users.email_or_email2_required'),
            ])->withInput();
        }

        // ✅ 2bis. Unicité du matricule (uid) par compagnie, en excluant l'utilisateur courant.
        // Un matricule ne peut pas être réutilisé par un AUTRE utilisateur de la même compagnie.
        if (!empty($validatedData['uid'])) {
            $uidExists = User::where('company_id', $user->company_id)
                ->where('uid', $validatedData['uid'])
                ->where('is_deleted', 0)
                ->where('id', '!=', $user->id)
                ->exists();
            if ($uidExists) {
                return redirect()->back()
                    ->withErrors(['uid' => __('users.matricule_already_used', ['matricule' => $validatedData['uid']])])
                    ->withInput();
            }
        }

        // ✅ 3. Vérifier que le job_status existe (si fourni)
        if (isset($validatedData['job_status']) && !empty($validatedData['job_status'])) {
            $workStatus = WorkStatus::find($validatedData['job_status']);
            if (!$workStatus) {
                return redirect()->back()->withErrors(['job_status' => 'Invalid job status selected.'])->withInput();
            }
        }

        // ✅ 4. Gestion du mot de passe en clair et hashé (si fourni)
        if (!empty($validatedData['password'])) {
            $validatedData['password_plain'] = $validatedData['password'];
            // Hashage pour la sauvegarde dans le modèle (si le modèle ne le fait pas automatiquement)
            $validatedData['password'] = Hash::make($validatedData['password']);

            if ($user->password_plain !== $validatedData['password_plain']) {
                LogService::logAccountReinitializedPassword($user);
            }
        } else {
            // Retirer 'password' si vide pour ne pas écraser l'ancien hash
            unset($validatedData['password']);
        }

        // Enregistrer le role_id pour la gestion séparée et le retirer du tableau de mise à jour de l'utilisateur
        $role_id = $validatedData['role_id'] ?? null;
        unset($validatedData['role_id']);

        // ✅ 5. Déterminer le company_id final (nouveau ou existant)
        $companyIdFinal = $validatedData['company_id'] ?? $user->company_id;

        // ✅ 6. Vérification d’unicité des e-mails → selon la config Azure de la compagnie
        $azureConnectionFinal = $companyIdFinal
            ? AzureConnection::where('company_id', $companyIdFinal)->first()
            : null;

        if ($azureConnectionFinal?->enforce_email_uniqueness) {
            $emailsToCheck = array_filter([$request->email, $request->email2]);
            foreach ($emailsToCheck as $mail) {
                $exists = User::where('id', '!=', $user->id)
                    ->where(function ($query) use ($mail) {
                        $query->where('email', $mail)->orWhere('email2', $mail);
                    })->exists();

                if ($exists) {
                    return redirect()->back()
                        ->withErrors(['email' => __('users.email_already_used', ['email' => $mail])])
                        ->withInput();
                }
            }
        }


        // ✅ 7. Gestion fiable du statut (string-safe)
        $oldStatusStr = (string) $user->status;
        $newStatusRequested = (string) ($validatedData['status'] ?? '');
        $companyIdFinal = (string) ($validatedData['company_id'] ?? $user->company_id);

        if ($newStatusRequested === '1') {
            if ($azureConnectionFinal?->force_status_active) {
                // Azure : activation directe
                $validatedData['status'] = '1';
            } else {
                // Autres compagnies :
                if ($oldStatusStr === '0') {
                    // Réactivation → passer à 3
                    $validatedData['status'] = '3';
                } elseif (in_array($oldStatusStr, ['2', '3'])) {
                    // Ne pas forcer à 1 si déjà en attente
                    $validatedData['status'] = $oldStatusStr;
                } else {
                    // Déjà actif (1) ou autre → on peut mettre 1
                    $validatedData['status'] = '1';
                }
            }
        }
        // Si newStatusRequested N'EST PAS '1', on garde la valeur demandée (ex: '0', '-10', etc.)
        // → donc pas besoin de else

        // Le status après cette logique est le nouveau statut à sauvegarder
        $newStatus = $validatedData['status'];

        $supervisor = $validatedData['supervisor'] ?? null;
        if ($supervisor)
        {
            $validatedData['supervisor'] = implode(',', $supervisor);
        }
        else 
        {
            $validatedData['supervisor'] = null;
        }

        DB::beginTransaction();
        try {
            // Update user data (employer_id forcé pour bien persister la suppression)
            $user->update($validatedData);
            if ($request->has('employer_id')) {
                User::query()->whereKey($user->id)->update(['employer_id' => $employerId]);
                $user->employer_id = $employerId;
            }

            // Réactivation d'un compte : passage vers le statut 3 (mot de passe à changer).
            // On génère un mot de passe temporaire, on force le statut 3 et on
            // n'envoie QU'UN SEUL mail (réactivation) contenant ce mot de passe temporaire.
            if ($oldStatus != $newStatus && $newStatus == 3) {
                LogService::logUserActivation($user, Auth::id());

                // Générer un mot de passe temporaire et forcer le statut 3.
                $tempPassword = $this->generateSecurePassword();
                $user->password = Hash::make($tempPassword);
                $user->password_plain = $tempPassword;
                $user->status = User::STATUS_PASSWORDCHANGE; // = 3
                $user->save();

                // Envoyer uniquement le mail de réactivation avec le mot de passe temporaire.
                $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
                if ($recipients['to']) {
                    \App\Helper\MailHelper::send($recipients['to'], new UserReactivated($user, $tempPassword), $recipients['cc'], 'User reactivated - ' . \App\Helper\MailHelper::recipientToString($recipients['to']));
                } else {
                    \Log::info('No email found for user reactivation: ' . $user->id);
                }
            }

            // check user has been deactivated (le statut 0 est "inactif")
            if ($oldStatus != $newStatus && $newStatus == 0) {
                LogService::logUserDeactivation($user, Auth::id());
            }

            // Handle role update if role_id is provided
            $currentRoleId = (int) UsersRoles::where('user_id', $user->id)->value('role_id');
            if ($role_id && (int) $role_id !== $currentRoleId) {
                // Delete existing role
                UsersRoles::where('user_id', $user->id)->delete();

                // Create new role
                UsersRoles::create([
                    'user_id' => $user->id,
                    'role_id' => $role_id
                ]);

                LogService::logUserRoleModification($user, Auth::id());
            }

            DB::commit();
            return redirect()->route('users.index', [$locale, 0])
                ->with('success', __('users.user_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating user: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => __('users.update_failed')]);
        }
    }
    /**
     * Remove the specified user from the database.
     */
    public function destroy($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        $wasTemporary = in_array((int) $user->status, [-1, -2], true);

        // Suffixer le username et uid pour libérer ces valeurs pour un futur utilisateur
        // Format: valeur_originale__deleted_ID_TIMESTAMP
        $deletionSuffix = '__deleted_' . $user->id . '_' . time();
        
        if ($user->username) {
            $user->username = $user->username . $deletionSuffix;
        }
        if ($user->uid) {
            $user->uid = $user->uid . $deletionSuffix;
        }
        if ($user->email) {
            $user->email = $user->email . $deletionSuffix;
        }
        if ($user->email2) {
            $user->email2 = $user->email2 . $deletionSuffix;
        }
        if ($user->ref) {
            $user->ref = $user->ref . $deletionSuffix;
        }

        $user->is_deleted = 1;
        $user->status = 0;
        $user->save();

        // Logger avant la suppression
        LogService::log(
            Logs::ACTIVITY_TYPES['USER_DELETION'] ?? 20,
            "Suppression de l'utilisateur: {$user->fname} {$user->lname}",
            Auth::id()
        );

  /*      $user_trainings = UserTraining::where('user_id', $user->id)->get();
        foreach ($user_trainings as $user_training) {
            UserTrainingController::destroy_related($user_training, false);
        }

        $assigned_trainings = AssignedTraining::where('user_id', $user->id)->get();
        foreach ($assigned_trainings as $assigned_training) {
            $assigned_training->delete();
        }
*/
        if ($wasTemporary) {
            return redirect()->route('users.index_temporary', $locale)
                ->with('success', __('message.successfully_deleted'));
        }

        return redirect()->route('users.index', [$locale, 0])
            ->with('success', __('message.successfully_deleted'));
    }
    public function __construct(Request $request)
    {
        parent::__construct($request);

        $data = array();

        $data['category'] = Category::find($request->category_id);
        $data['platforms'] = Platform::get();
        $data['training_result'] = TrainingResult::get();
        $data['training_levels'] = TrainingLevel::where('company_id', $this->company->id)->get();
        $data['departments'] = Department::where('company_id', $this->company->id)->get();
        $data['subdepartments'] = Subdepartment::where('company_id', $this->company->id)->get();
        $data['job_status'] = WorkStatus::where('company_id', $this->company->id)->get();
        $data['locations'] = Location::where('company_id', $this->company->id)->get();
        $data['equipements'] = Equipement::where('company_id', $this->company->id)->get();
        $data['forms'] = Form::where('company_id', $this->company->id)->get();
        $data['surveys'] = Training::where('company_id', $this->company->id)->where('category_id', 5)->get();
        $data['signers'] = Signer::where('company_id', $this->company->id)->get();
        $data['yes_or_no_lists'] = RList::where('type', 'yes_or_no')->get();
        $data['following_trainings'] = Training::select('id', 'name', 'prefix')->where('company_id', $this->company->id)->where('active', 1)/*->where('disable', 0)*/->get();
        $data['procedure'] = $request->procedure;

        $this->data = $data;
    }

    public function select($locale, $role, $userID, $userTrainingID)
    {
        // Determine roles based on the input role
        // Pour Supervisor : inclure superformateur (1), superviseur (2), formateur (3), formateur (5)
        // Pour Instructor : inclure superformateur (1), formateur (3), formateur (5)
        $roles = $role == "Instructor" ? ["1", "2", "3", "5"] : ["2", "5", "1"];

        // Fetch all users with the specified roles
        $modelAll = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
            //->where('users.company_id', $this->user->company_id)
            ->whereIn('users_roles.role_id', $roles)
            ->where('users.is_deleted', 0)
            ->where('users.company_id', $this->company->id)
            ->select('users.id', 'users.fname', 'users.lname')
            ->distinct()
            ->get();



        $utr = $userTrainingID;
        $alreadyAssigned = [];

        // Fetch assigned supervisors and instructors
        $sups = Supervisor::where('user_training_id', $utr)->get();
        $insts = Instructor::where('user_training_id', $utr)->get();

        // Get user IDs from supervisors and instructors
        $assignedUserIds = array_merge(
            $sups->pluck('user_id')->toArray(),
            $insts->pluck('user_id')->toArray()
        );

        // Filter out users that are already assigned
        $modelAll = $modelAll->filter(function ($user) use ($assignedUserIds) {
            return !in_array($user->id, $assignedUserIds);
        });

        // Filter users not already assigned
        $model = $modelAll->filter(function ($m) use ($alreadyAssigned) {
            return !in_array($m->user_id, $alreadyAssigned);
        });

        // Return the select view with available users
        return view('management.users.select', ['model' => $model, 'role' => $role, 'userID' => $userID, 'userTrainingID' => $userTrainingID]);
    }

    public function saveSelect(Request $request, $locale, $role, $userID, $userTrainingID)
    {
        if ($request->isMethod('post')) {
            $sel = $request->selection;

            if ($sel !== null) {
                $trID = $userTrainingID;

                foreach ($sel as $s) {
                    // Determine the model based on the role
                    if ($role == 'Instructor') {
                        $mod = new Instructor();
                    } elseif ($role == 'Supervisor') {
                        $mod = new Supervisor();
                    } else {
                        return view('select', ['model' => $model]);
                    }

                    $mod->user_id = $s;
                    $mod->user_training_id = $trID;

                    // Fetch user details
                    $u = User::find($mod->user_id);
                    $mod->fname = $u->fname;
                    $mod->lname = $u->lname;

                    $mod->save();
                }

                // Redirect to the user training manage view
                return redirect()->route('user-training.manage-trainee', [$locale, 'id' => $trID]);
            }
        }
        // Determine roles based on the input role
        // Pour Supervisor : inclure superformateur (1), superviseur (2), formateur (3), formateur (5)
        // Pour Instructor : inclure superformateur (1), formateur (3), formateur (5)
        $roles = $role == "Instructor" ? ["3", "5", "1"] : ["1", "2", "3", "5"];

        // Fetch all users with the specified roles
        $modelAll = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
            //->where('users.company_id', $this->user->company_id)
            ->whereIn('users_roles.role_id', $roles)
            ->where('users.is_deleted', 0)
            ->select('users.id', 'users.fname', 'users.lname')
            ->distinct()
            ->get();

        $utr = request()->get('id');
        $alreadyAssigned = [];

        // Fetch assigned supervisors and instructors
        $sups = Supervisor::where('user_training_id', $utr)->get();
        $insts = Instructor::where('user_training_id', $utr)->get();

        // Collect already assigned user IDs
        foreach ($sups as $sup) {
            $alreadyAssigned[] = $sup->user_id;
        }
        foreach ($insts as $inst) {
            $alreadyAssigned[] = $inst->user_id;
        }

        // Filter users not already assigned
        $model = $modelAll->filter(function ($m) use ($alreadyAssigned) {
            return !in_array($m->user_id, $alreadyAssigned);
        });


        return view('management.users.select', ['model' => $model, 'role' => $role, 'userID' => $userID, 'userTrainingID' => $userTrainingID]);
    }

    public function myTrainees($locale, Request $request)
    {


        //$connected user
        $connected_user = $this->user;

        //check role
        $isSupervisor = false;
        $isInstructor = false;
        $isSuper_trainer = false;
        $isTrainee = false;
        $isContractor = false;
        $isTrainer = false;

        if ($connected_user->role_user->role_id == 2) {
            $isSupervisor = true;
        }
        if ($connected_user->role_user->role_id == 3) {
            $isInstructor = true;
        }
        if ($connected_user->role_user->role_id == 1) {
            $isSuper_trainer = true;
        }

        if ($connected_user->role_user->role_id == 4) {
            $isTrainee = true;
        }

        if ($connected_user->role_user->role_id == 5) {
            $isTrainer = true;
        }

        if ($connected_user->role_user->role_id == 6) {
            $isContractor = true;
        }

        // Super formateur et formateur voient toujours tous les apprentis de l'entreprise,
        // même s'ils sont aussi instructeur ou superviseur sur un carnet.
        $seesAllCompanyTrainees = $isSuper_trainer || $isTrainer;

        $hasSupervisorAssignments = Supervisor::withoutGlobalScope('default_order')
            ->where('user_id', $this->user->id)
            ->exists();
        $hasInstructorAssignments = Instructor::where('user_id', $this->user->id)->exists();

        if (!$seesAllCompanyTrainees) {
            $isSupervisor = $isSupervisor || $hasSupervisorAssignments;
            $isInstructor = $isInstructor || $hasInstructorAssignments;
        }

        // Récupérer le terme de recherche (ID de l'apprenti)
        $search = $request->input('search', '');

        $sortBy = $request->input('sort_by', 'fname');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSort = ['lname', 'fname', 'uid'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'fname';
        }
        if (!in_array(strtolower($sortDir), ['asc', 'desc'], true)) {
            $sortDir = 'asc';
        }

        $statusFilter = $request->input('status', 'active');
        if (!in_array($statusFilter, ['active', 'inactive', 'all'], true)) {
            $statusFilter = 'active';
        }

        $dossierFilter = $request->input('dossier', 'all');
        if (!in_array($dossierFilter, ['all', 'completed', 'in_progress', 'none', 'unassigned'], true)) {
            $dossierFilter = 'all';
        }

        // Récupérer tous les apprentis pour le select
        if (!$seesAllCompanyTrainees && ($hasSupervisorAssignments || $hasInstructorAssignments)) {
            $assignedTraineeIds = $this->getAssignedTraineeIds($this->user->id);

            $buildAssignedQuery = function () use ($assignedTraineeIds, $statusFilter) {
                $assignedQuery = User::withoutGlobalScope('default_order')
                    ->select('id', 'fname', 'lname', 'uid', 'status')
                    ->where('is_deleted', 0)
                    ->whereIn('id', $assignedTraineeIds);

                return $this->applyTraineeStatusFilter($assignedQuery, $statusFilter);
            };

            $allTrainees = $this->applyTraineeListSort($buildAssignedQuery(), 'fname', 'asc')->get();

            $query = $buildAssignedQuery();
            if ($search) {
                $query->where('id', $search);
            }

            $trainees = $this->applyTraineeListSort($query, $sortBy, $sortDir)->get();
        } else if ($isSupervisor) {
            $allTraineesQuery = Supervisor::withoutGlobalScope('default_order')
                ->join('user_training', 'supervisors.user_training_id', '=', 'user_training.id')
                ->join('users', 'user_training.user_id', '=', 'users.id')
                ->where('users.is_deleted', 0)
                ->where('supervisors.user_id', $this->user->id)
                ->select('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status')
                ->groupBy('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status');

            $this->applyTraineeStatusFilter($allTraineesQuery, $statusFilter, 'users');
            $allTrainees = $this->applyTraineeListSort($allTraineesQuery, 'fname', 'asc', 'users')->get();

            $query = Supervisor::withoutGlobalScope('default_order')
                ->join('user_training', 'supervisors.user_training_id', '=', 'user_training.id')
                ->join('users', 'user_training.user_id', '=', 'users.id')
                ->where('users.is_deleted', 0)
                ->where('supervisors.user_id', $this->user->id)
                ->select('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status')
                ->groupBy('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status');

            $this->applyTraineeStatusFilter($query, $statusFilter, 'users');

            if ($search) {
                $query->where('users.id', $search);
            }

            $trainees = $this->applyTraineeListSort($query, $sortBy, $sortDir, 'users')->get();
        } else if ($isInstructor) {
            $allTraineesQuery = Instructor::join('user_training', 'instructors.user_training_id', '=', 'user_training.id')
                ->join('users', 'user_training.user_id', '=', 'users.id')
                ->where('users.is_deleted', 0)
                ->where('instructors.user_id', $this->user->id)
                ->select('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status')
                ->groupBy('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status');

            $this->applyTraineeStatusFilter($allTraineesQuery, $statusFilter, 'users');
            $allTrainees = $this->applyTraineeListSort($allTraineesQuery, 'fname', 'asc', 'users')->get();

            $query = Instructor::join('user_training', 'instructors.user_training_id', '=', 'user_training.id')
                ->join('users', 'user_training.user_id', '=', 'users.id')
                ->where('users.is_deleted', 0)
                ->where('instructors.user_id', $this->user->id)
                ->select('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status')
                ->groupBy('users.id', 'users.fname', 'users.lname', 'users.uid', 'users.status');

            $this->applyTraineeStatusFilter($query, $statusFilter, 'users');

            if ($search) {
                $query->where('users.id', $search);
            }

            $trainees = $this->applyTraineeListSort($query, $sortBy, $sortDir, 'users')->get();
        } else {
            $allTraineesQuery = User::withoutGlobalScope('default_order')
                ->select('id', 'fname', 'lname', 'uid', 'status')
                ->where('company_id', $this->user->company_id)
                ->where('is_deleted', 0);
            $this->applyTraineeStatusFilter($allTraineesQuery, $statusFilter);
            $allTrainees = $this->applyTraineeListSort($allTraineesQuery, 'fname', 'asc')->get();

            $query = User::withoutGlobalScope('default_order')
                ->select('id', 'fname', 'lname', 'uid', 'status')
                ->where('company_id', $this->user->company_id)
                ->where('is_deleted', 0);
            $this->applyTraineeStatusFilter($query, $statusFilter);

            if ($search) {
                $query->where('id', $search);
            }

            $trainees = $this->applyTraineeListSort($query, $sortBy, $sortDir)->get();
        }

        $dossiers = $this->buildTraineeDossierProgress($trainees->pluck('id')->all());

        $dossierSummary = ['completed' => 0, 'in_progress' => 0, 'none' => 0, 'unassigned' => 0];
        foreach ($trainees as $trainee) {
            $state = $dossiers[$trainee->id]['state'] ?? 'unassigned';
            if (!isset($dossierSummary[$state])) {
                $state = 'unassigned';
            }
            $dossierSummary[$state]++;
        }

        if ($dossierFilter !== 'all') {
            $trainees = $trainees->filter(function ($trainee) use ($dossiers, $dossierFilter) {
                return ($dossiers[$trainee->id]['state'] ?? 'unassigned') === $dossierFilter;
            })->values();
        }

        $showAll = $request->input('show_all') === '1';
        $totalTrainees = $trainees->count();
        $perPage = 50;
        $page = max(1, (int) $request->input('page', 1));

        if ($showAll) {
            $trainees = new \Illuminate\Pagination\LengthAwarePaginator(
                $trainees->values(),
                $totalTrainees,
                max($totalTrainees, 1),
                1,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        } else {
            $trainees = new \Illuminate\Pagination\LengthAwarePaginator(
                $trainees->forPage($page, $perPage)->values(),
                $totalTrainees,
                $perPage,
                $page,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        }

        return view('management.users.mytrainees', [
            'trainees' => $trainees,
            'allTrainees' => $allTrainees ?? collect(),
            'isSupervisor' => $isSupervisor,
            'isInstructor' => $isInstructor,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'dossierFilter' => $dossierFilter,
            'dossiers' => $dossiers,
            'dossierSummary' => $dossierSummary,
            'showAll' => $showAll,
        ]);
    }

    /**
     * Progression du dossier par apprenti : moyenne des 4 catégories
     * (formation en ligne, lecture de procédure, carnet, environnement 3D).
     *
     * @param  array<int>  $userIds
     * @return array<int, array{overall: int, state: string, categories: array<int, array{percent: int, assigned: bool, state: string}>}>
     */
    private function buildTraineeDossierProgress(array $userIds): array
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        $dossiers = [];
        foreach ($userIds as $userId) {
            $dossiers[$userId] = $this->emptyTraineeDossier();
        }

        if ($userIds === []) {
            return $dossiers;
        }

        $buckets = [];
        foreach (array_chunk($userIds, 400) as $chunk) {
            $rows = DB::table('user_training as ut')
                ->leftJoin('track_record as tr', 'tr.user_training_id', '=', 'ut.id')
                ->whereIn('ut.user_id', $chunk)
                ->whereIn('ut.category_id', [1, 2, 3, 6])
                ->where(function ($query) {
                    $query->whereNull('ut.name')
                        ->orWhere('ut.name', 'not like', '[PREVIEW]%');
                })
                ->where(function ($query) {
                    $query->whereNull('ut.expired')
                        ->orWhere('ut.expired', 0);
                })
                ->groupBy('ut.id', 'ut.user_id', 'ut.category_id', 'ut.attestation', 'ut.attest_date', 'ut.certification', 'ut.cert_date')
                ->select([
                    'ut.id',
                    'ut.user_id',
                    'ut.category_id',
                    'ut.attestation',
                    'ut.attest_date',
                    'ut.certification',
                    'ut.cert_date',
                    DB::raw('COUNT(tr.id) as total_tasks'),
                    DB::raw('SUM(CASE WHEN tr.id IS NOT NULL AND (tr.answer_points IS NULL OR tr.answer_points <> -1) THEN 1 ELSE 0 END) as answered_tasks'),
                    DB::raw('SUM(CASE WHEN tr.id IS NOT NULL AND tr.trainee = 3 THEN 1 ELSE 0 END) as mastered_tasks'),
                    DB::raw('SUM(CASE WHEN tr.id IS NOT NULL AND tr.instructor = 1 THEN 1 ELSE 0 END) as instructor_tasks'),
                    DB::raw('SUM(CASE WHEN tr.id IS NOT NULL AND tr.supervisor = 1 THEN 1 ELSE 0 END) as supervisor_tasks'),
                    DB::raw('SUM(CASE WHEN tr.id IS NOT NULL AND CAST(tr.trainee AS SIGNED) <> 0 THEN 1 ELSE 0 END) as trainee_checked'),
                ])
                ->get();

            foreach ($rows as $row) {
                $buckets[(int) $row->user_id][(int) $row->category_id][] = $this->traineeTrainingProgress($row);
            }
        }

        foreach ($buckets as $userId => $byCategory) {
            $dossiers[$userId] = $this->summarizeTraineeDossier($byCategory);
        }

        return $dossiers;
    }

    private function emptyTraineeDossier(): array
    {
        $categories = [];
        foreach ([1, 2, 3, 6] as $categoryId) {
            $categories[$categoryId] = $this->emptyTraineeCategory();
        }

        return [
            'overall' => 0,
            'state' => 'unassigned',
            'categories' => $categories,
        ];
    }

    private function emptyTraineeCategory(): array
    {
        return [
            'percent' => 0,
            'assigned' => false,
            'state' => 'unassigned',
            'roles' => null,
        ];
    }

    private function summarizeTraineeDossier(array $byCategory): array
    {
        $categories = [];
        $assignedPercents = [];

        foreach ([1, 2, 3, 6] as $categoryId) {
            $items = $byCategory[$categoryId] ?? [];
            $assigned = $items !== [];
            $percent = $assigned
                ? (int) round(array_sum(array_column($items, 'percent')) / count($items))
                : 0;
            $category = [
                'percent' => $percent,
                'assigned' => $assigned,
                'state' => $this->traineeDossierState($assigned, $percent),
                'roles' => null,
            ];

            if ($categoryId === 3 && $assigned) {
                $roles = [];
                foreach (['trainee', 'instructor', 'supervisor'] as $role) {
                    $rolePercent = (int) round(array_sum(array_map(
                        fn (array $item) => $item['roles'][$role] ?? 0,
                        $items
                    )) / count($items));
                    $roles[$role] = [
                        'percent' => $rolePercent,
                        'state' => $this->traineeDossierState(true, $rolePercent),
                    ];
                }
                $category['roles'] = $roles;
                $category['percent'] = $roles['trainee']['percent'];
                $category['state'] = $roles['trainee']['state'];
            }

            $categories[$categoryId] = $category;
            if ($assigned) {
                $assignedPercents[] = $category['percent'];
            }
        }

        if ($assignedPercents === []) {
            $overall = 0;
            $state = 'unassigned';
        } else {
            $overall = (int) round(array_sum($assignedPercents) / count($assignedPercents));
            $state = $this->traineeDossierState(true, $overall);
        }

        return [
            'overall' => $overall,
            'state' => $state,
            'categories' => $categories,
        ];
    }

    private function traineeDossierState(bool $assigned, int $percent): string
    {
        if (!$assigned) {
            return 'unassigned';
        }
        if ($percent >= 100) {
            return 'completed';
        }
        if ($percent <= 0) {
            return 'none';
        }

        return 'in_progress';
    }

    /**
     * @return array{percent: int, roles: array{trainee: int, instructor: int, supervisor: int}|null}
     */
    private function traineeTrainingProgress(object $row): array
    {
        $categoryId = (int) $row->category_id;
        $isBooklet = $categoryId === 3;
        $completed = ($row->attestation && $row->attest_date)
            || ($row->certification && $row->cert_date);

        if ($completed) {
            return [
                'percent' => 100,
                'roles' => $isBooklet ? ['trainee' => 100, 'instructor' => 100, 'supervisor' => 100] : null,
            ];
        }

        $total = (int) $row->total_tasks;
        if ($total === 0) {
            return [
                'percent' => 0,
                'roles' => $isBooklet ? ['trainee' => 0, 'instructor' => 0, 'supervisor' => 0] : null,
            ];
        }

        // Carnet : progression distincte de l'apprenti, de l'instructeur et du superviseur.
        if ($isBooklet) {
            $roles = [
                'trainee' => (int) round(((int) $row->mastered_tasks / $total) * 100),
                'instructor' => (int) round(((int) $row->instructor_tasks / $total) * 100),
                'supervisor' => (int) round(((int) $row->supervisor_tasks / $total) * 100),
            ];

            return [
                'percent' => $roles['trainee'],
                'roles' => $roles,
            ];
        }

        $done = $categoryId === 1
            ? (int) $row->answered_tasks
            : ($categoryId === 2 ? (int) $row->trainee_checked : (int) $row->mastered_tasks);

        return [
            'percent' => (int) round(($done / $total) * 100),
            'roles' => null,
        ];
    }

    private function getAssignedTraineeIds(int $userId)
    {
        $supervisorIds = Supervisor::withoutGlobalScope('default_order')
            ->join('user_training', 'supervisors.user_training_id', '=', 'user_training.id')
            ->join('users', 'user_training.user_id', '=', 'users.id')
            ->where('users.is_deleted', 0)
            ->where('supervisors.user_id', $userId)
            ->pluck('users.id');

        $instructorIds = Instructor::join('user_training', 'instructors.user_training_id', '=', 'user_training.id')
            ->join('users', 'user_training.user_id', '=', 'users.id')
            ->where('users.is_deleted', 0)
            ->where('instructors.user_id', $userId)
            ->pluck('users.id');

        return $supervisorIds->merge($instructorIds)->unique()->values();
    }

    private function applyTraineeStatusFilter($query, string $statusFilter, string $columnPrefix = '')
    {
        $column = ($columnPrefix !== '' ? $columnPrefix . '.' : '') . 'status';

        if ($statusFilter === 'inactive') {
            return $query->whereIn($column, User::STATUSES_INACTIVE);
        }

        if ($statusFilter === 'all') {
            return $query;
        }

        return $query->whereIn($column, User::STATUSES_ACTIVE);
    }

    private function applyTraineeListSort($query, string $sortBy, string $sortDir, string $columnPrefix = '')
    {
        $p = $columnPrefix !== '' ? $columnPrefix . '.' : '';

        $query->reorder();

        if ($sortBy === 'uid') {
            return $query->orderBy($p . 'uid', $sortDir);
        }

        if ($sortBy === 'lname') {
            return $query
                ->orderByRaw('LOWER(' . $p . 'lname) ' . $sortDir)
                ->orderByRaw('LOWER(' . $p . 'fname) ' . $sortDir);
        }

        return $query
            ->orderByRaw('LOWER(' . $p . 'fname) ' . $sortDir)
            ->orderByRaw('LOWER(' . $p . 'lname) ' . $sortDir);
    }

    public function traineeDetails(Request $request, $locale, $trainee_id)
    {
        $trainee = User::findOrFail($trainee_id);

        $this->check_company($trainee);

        // Get all categories for the trainee
        $categories = Category::select('id', 'cat_name', 'new_name', 'code')
            ->where('id', '<', 9)
            ->whereNotIn('id', [7, 8])
            ->orderBy('id')
            ->get();

        // Get trainings for category 3 (Professional)
        $trainings = UserTraining::join('training', 'user_training.training_id', '=', 'training.id')
            ->where('user_training.user_id', $trainee_id)
            ->where('user_training.category_id', 3)
            ->select('user_training.*', 'training.name as training_name')
            ->get();

        // Get other trainings
        $Othertrainings = UserTraining::join('training', 'user_training.training_id', '=', 'training.id')
            ->where('user_training.user_id', $trainee_id)
            ->where('user_training.category_id', '!=', 3)
            ->select('user_training.*', 'training.name as training_name')
            ->get();


        // Get supervisors
        $supervisors = Supervisor::join('user_training', 'supervisors.user_training_id', '=', 'user_training.id')
            ->join('users', 'supervisors.user_id', '=', 'users.id')
            ->where('user_training.user_id', $trainee_id)
            ->select('users.*', 'supervisors.prime', 'user_training.id as user_training_id')
            ->get();

        // Get instructors
        $instructors = Instructor::join('user_training', 'instructors.user_training_id', '=', 'user_training.id')
            ->join('users', 'instructors.user_id', '=', 'users.id')
            ->where('user_training.user_id', $trainee_id)
            ->select('users.*', 'instructors.prime', 'user_training.id as user_training_id')
            ->get();

        // Get evaluations
        $evaluations = Evaluation::with(['job', 'instructor'])
            ->where('trainee_id', $trainee_id)
            ->orderBy('completion_date', 'desc')
            ->get();

        // Get training groups
        $training_groups = AssignedTraining::with(['platform', 'activities', 'training_group', 'category', 'training'])
            ->whereNotNull('training_group_id')
            ->where('user_id', $trainee_id)
            ->get();

        // Get all assigned trainings for global tab (including non-completed)
        // Use both user_training and assigned_training to cover all historical assignment flows.
        $assigned_trainings_from_user_training = UserTraining::join('training', 'user_training.training_id', '=', 'training.id')
            ->where('user_training.user_id', $trainee_id)
            ->whereNotNull('user_training.training_id')
            ->select(
                'user_training.training_id',
                'training.result',
                'training.name as training_name'
            )
            ->orderBy('training.name')
            ->get();

        $assigned_trainings_from_assigned_training = AssignedTraining::join('training', 'assigned_training.training_id', '=', 'training.id')
            ->where('assigned_training.user_id', $trainee_id)
            ->whereNotNull('assigned_training.training_id')
            ->select(
                'assigned_training.training_id',
                DB::raw('COALESCE(assigned_training.result, training.result) as result'),
                'training.name as training_name'
            )
            ->orderBy('training.name')
            ->get();

        $assigned_trainings = $assigned_trainings_from_user_training
            ->concat($assigned_trainings_from_assigned_training)
            ->unique(function ($item) {
                return $item->training_id . '-' . (string) $item->result;
            })
            ->sortBy('training_name')
            ->values();

        // Get competency cards for the selected trainee only
        $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])
            ->where('company_id', $this->company->id)
            ->where('user_id', $trainee_id)
            ->get();

        $services = TrainingService::where('company_id', $this->company->id)->get();
        $users = User::where('company_id', $this->company->id)->where('is_deleted', 0)->get();

        $competencies = Competency::where('company_id', $this->company->id)->get();

        $connected_user = $this->user;
        $role_id = optional(optional($connected_user->role_user)->role)->id;

        $isTrainee = false;
        $isInstructor = false;
        $isSupervisor = false;
        $isTrainer = false;

        if ($role_id == 4) {
            $isTrainee = true;
        }
        if ($role_id == 3) {
            $isInstructor = true;
        }
        if ($role_id == 2) {
            $isSupervisor = true;
        }
        if ($role_id == 5) {
            $isTrainer = true;
        }

        // Calculate overall progress
        $overall_progress = 0;
        $total_trainings = $trainings->count() + $Othertrainings->count();
        if ($total_trainings > 0) {
            $total_progress = 0;
            foreach ($trainings as $training) {
                $progress = UserTraining::calculateProgress($training->id, null, $isSupervisor, $isInstructor, $isTrainer);
                if ($progress) {
                    $total_progress += ($progress[2] + $progress[3] + $progress[4]) / 3;
                }
            }
            foreach ($Othertrainings as $training) {
                $progress = UserTraining::calculateProgress($training->id, null, $isSupervisor, $isInstructor, $isTrainer);
                if ($progress) {
                    $total_progress += $progress[2];
                }
            }
            $overall_progress = $total_progress / $total_trainings;
        }


        //calculate progress for each training
        foreach ($Othertrainings as $other_training) {
            $progress = UserTraining::calculateProgress($other_training->id, null, $isSupervisor, $isInstructor, $isTrainer);
            if ($progress) {
                $other_training['progress'] = $progress[2];
            } else {
                $other_training['progress'] = 0;
            }
        }

        //calculate progress for category 3 trainings
        foreach ($trainings as $training) {
            $progress = UserTraining::calculateProgress($training->id, null, $isSupervisor, $isInstructor, $isTrainer);
            if ($progress) {
                $training['progressA'] = $progress[2];
                $training['progressI'] = $progress[3];
                $training['progressS'] = $progress[4];
            } else {
                $training['progressA'] = 0;
                $training['progressI'] = 0;
                $training['progressS'] = 0;
            }
        }


        $data = [
            'trainee_id' => $trainee_id,
            'trainee' => $trainee,
            'categories' => $categories,
            'trainings' => $trainings,
            'Othertrainings' => $Othertrainings,
            'overall_progress' => $overall_progress,
            'isTrainee' => $isTrainee,
            'isInstructor' => $isInstructor,
            'isSupervisor' => $isSupervisor,
            'isTrainer' => $isTrainer,
            'training_supervisors' => $supervisors,
            'training_instructors' => $instructors,
            'evaluations' => $evaluations,
            'training_groups' => $training_groups,
            'assigned_trainings' => $assigned_trainings,
            'competencyUsers' => $competencyUsers,
            'services' => $services,
            'users' => $users,
            'competencies' => $competencies
        ];

        // Même préparation d'affichage que users/view (onglet itinéraires par poste)
        $tmController = new TMController($request);
        $data = $tmController->set_result('itinerary_job', [], $data, $trainee_id);
        $result_job_training_groups = $data['result_job_training_groups'] ?? [];
        $result_itinerary_job = $data['result_itinerary_job'] ?? [];
        $user_training_jobs = UserTrainingJob::with([
            'job_training_group.trainings.category',
            'job_training_group.trainings.platform',
            'job_training_group.competencies',
        ])->where('user_id', $trainee->id)->get();
        JobTrainingGroup::mergeUserItineraryCompetencies(
            $result_job_training_groups,
            $result_itinerary_job,
            $trainee->id,
            $user_training_jobs,
            CompetencyUser::where('user_id', $trainee->id)->get()->keyBy('competency_id')
        );
        $data['result_job_training_groups'] = $result_job_training_groups;
        $data['result_itinerary_job'] = $result_itinerary_job;

        return view('management.users.traineedetails', $data);
    }

    public function deleteSupervisorInstructor(Request $request, $locale, $role, $user_id, $user_training_id)
    {
        if ($role === 'supervisor') {
            // Delete supervisor record
            Supervisor::where('user_id', $user_id)
                ->where('user_training_id', $user_training_id)
                ->delete();
        } else if ($role === 'instructor') {
            // Delete instructor record
            Instructor::where('user_id', $user_id)
                ->where('user_training_id', $user_training_id)
                ->delete();
        }

        return redirect()->back()->with('success', __('app.deleted_successfully'));
    }

    /**
     * Get job itineraries for a user
     */
    public function getJobItineraries($user_id)
    {
        // Récupérer tous les parcours d'emploi assignés à l'utilisateur
        $assignedItineraries = AssignedTraining::with(['training', 'category', 'platform', 'job_training_group'])
            ->where('user_id', $user_id)
            ->whereNotNull('job_training_group_id')
            ->get()
            ->groupBy('job_training_group_id');

        return [
            'assigned' => $assignedItineraries
        ];
    }

    /**
     * Calculate progress for a training
     */
    public function calculateTrainingProgress($userTrainingId, $platformId)
    {
        if ($platformId == 1) {
            // Plateforme en ligne - utiliser TrackRecord
            $progress = UserTraining::percentageTasksCheckedBy($userTrainingId, 'trainee');
            return intval(100 * $progress);
        } else {
            // Plateforme présentiel - utiliser les activités
            $totalActivities = \App\Models\Activity::where('assigned_training_id', $userTrainingId)->count();
            $completedActivities = \App\Models\Activity::where('assigned_training_id', $userTrainingId)
                ->where('status', 'Completed')
                ->count();

            return $totalActivities > 0 ? intval((100 * $completedActivities) / $totalActivities) : 0;
        }
    }

    /**
     * Remove job itinerary from user
     */
    public function removeItinerary(Request $request, $locale, $itinerary_id, $user_id)
    {
        try {
            // Supprimer les formations assignées liées à ce parcours d'emploi
            AssignedTraining::where('user_id', $user_id)
                ->where('job_training_group_id', $itinerary_id)
                ->delete();

            // Supprimer les formations utilisateur liées à ce parcours d'emploi
            UserTraining::where('user_id', $user_id)
                ->where('job_training_group_id', $itinerary_id)
                ->delete();

            return redirect()->back()->with('success', __('app.job_itinerary_removed_successfully'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('app.error_removing_job_itinerary'));
        }
    }

    public function setPrime(Request $request, $locale, $role, $user_id, $user_training_id)
    {
        if ($role === 'supervisor') {
            // First set all supervisors for this training to not prime
            Supervisor::where('user_training_id', $user_training_id)
                ->update(['prime' => false]);

            // Then set the selected supervisor as prime
            Supervisor::where('user_id', $user_id)
                ->where('user_training_id', $user_training_id)
                ->update(['prime' => true]);
        } else if ($role === 'instructor') {
            // First set all instructors for this training to not prime
            Instructor::where('user_training_id', $user_training_id)
                ->update(['prime' => false]);

            // Then set the selected instructor as prime
            Instructor::where('user_id', $user_id)
                ->where('user_training_id', $user_training_id)
                ->update(['prime' => true]);
        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * Indique si l'utilisateur courant est le compte partagé "strainer1"
     * dont l'opérateur identifié en session n'est PAS administrateur.
     * Dans ce cas, l'accès aux comptes de rôle administrator (7) est interdit.
     */
    private function strainerRestrictedToNonAdmin(): bool
    {
        $user = Auth::user();

        if (!$user || strtolower(trim((string) $user->username)) !== 'strainer1') {
            return false;
        }

        return !session('strainer_operator_is_admin', false);
    }

    public function loginAs(Request $request, $locale, $user_id)
    {
        $targetUser = User::find($user_id);
        if ($targetUser) {
            LogService::logLoginAs($targetUser, $this->user);
        }

        // Sécurité strainer1 : interdire le "login as" vers un compte administrator (7)
        // lorsque l'opérateur strainer1 identifié n'est pas administrateur.
        if ($this->strainerRestrictedToNonAdmin()) {
            $targetHasAdminRole = \Illuminate\Support\Facades\DB::table('users_roles')
                ->where('user_id', $user_id)
                ->where('role_id', 7)
                ->exists();

            if ($targetHasAdminRole) {
                abort(403, __('message.unauthorized_access'));
            }
        }

        // Store original user id in session
        session(['original_user_id' => $this->user->id]);

        // Login as the requested user
        Auth::loginUsingId($user_id);

        return redirect()->route('admin.dashboard', $locale)->with('success', __('app.logged_in_as_user'));
    }

    public function generate_matricule_id($locale, $company_id = NULL)
    {
        $user = new User();
        $matricule = $user->generate_matricule_id($company_id);
        return response()->json(['matricule' => $matricule]);
    }

    /**
     * Export users to Excel file
     */
    public function export(string $locale)
{
        if (optional(Auth::user()->role_user)->role_id === 6) {
            abort(403);
        }

        // 1. Construire la requête avec filtres actifs
        $query = User::with([
            'department',
            'subdepartment',
            'section',
            'location',
            'employee_category',
            'employer',
            'work',
            'place_of_birth',
            'role_user.role'
        ])
            ->where('users.is_deleted', 0)
            ->where('users.company_id', $this->company->id);

        // Appliquer les filtres manuels (comme dans ton interface)
        if (request()->filled('matricule_id')) {
            $query->where('users.uid', 'LIKE', '%' . request('matricule_id') . '%');
        }
        if (request()->filled('fname')) {
            $query->where('users.fname', 'LIKE', '%' . request('fname') . '%');
        }
        if (request()->filled('lname')) {
            $query->where('users.lname', 'LIKE', '%' . request('lname') . '%');
        }
        if (request()->filled('username')) {
            $query->where('users.username', 'LIKE', '%' . request('username') . '%');
        }
        if (request()->filled('email')) {
            $query->where('users.email', 'LIKE', '%' . request('email') . '%');
        }
        if (request()->filled('email2')) {
            $query->where('users.email2', 'LIKE', '%' . request('email2') . '%');
        }
        if (request()->filled('department_id')) {
            $query->where('users.department_id', request('department_id'));
        }
        if (request()->filled('subdepartment_id')) {
            $query->where('users.subdepartment_id', request('subdepartment_id'));
        }
        if (request()->filled('role_id')) {
            $query->whereHas('role_user', fn($q) => $q->where('role_id', request('role_id')));
        }
        if (request()->filled('work_id')) {
            $query->where('users.work_id', request('work_id'));
        }
        if (request()->filled('job_family_id')) {
            $query->where('users.job_family_id', request('job_family_id'));
        }
        if (request()->filled('subjob_id')) {
            $query->where('users.subjob_id', request('subjob_id'));
        }
        if (request()->filled('sex')) {
            $query->where('users.sex', request('sex'));
        }
        if (request()->filled('lang')) {
            $query->where('users.lang', request('lang'));
        }
        if (request()->filled('job_status')) {
            $query->where('users.job_status', request('job_status'));
        }
        if (request()->filled('employer_id')) {
            $query->where('users.employer_id', request('employer_id'));
        }
        if (request()->filled('lockout')) {
            $query->where('users.is_lockout_resp', request('lockout'));
        }
        if (request()->filled('procedure')) {
            $query->where('users.is_procedure_resp', request('procedure'));
        }
        if (request()->filled('minority')) {
            $query->where('users.minority', request('minority'));
        }
        if (request()->filled('place_of_birth_id')) {
            $query->where('users.place_of_birth_id', request('place_of_birth_id'));
        }
        if (request()->filled('employe_category_id')) {
            $query->where('users.employe_category_id', request('employe_category_id'));
        }
        if (request()->filled('location_id')) {
            $query->where('users.location_id', request('location_id'));
        }
        if (request()->filled('supervisor_id')) {
            $supervisorId = request('supervisor_id');
            $query->whereRaw('FIND_IN_SET(?, users.supervisor)', [$supervisorId]);
        }

        // Filtres de date (format: start|end)
        if (request()->filled('datestart')) {
            $dates = explode('|', request('datestart'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $query->whereBetween('users.datestart', [$dates[0], $dates[1]]);
            }
        }
        if (request()->filled('datestop')) {
            $dates = explode('|', request('datestop'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $query->whereBetween('users.datestop', [$dates[0], $dates[1]]);
            }
        }
        if (request()->filled('date_last_login')) {
            $dates = explode('|', request('date_last_login'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $query->whereBetween('users.last_login_at', [$dates[0], $dates[1]]);
            }
        }

         // Filtre status
        if (request()->filled('status')) {
            $statusFilter = request('status');
            if ($statusFilter === 'active') {
                $query->whereIn('users.status', User::STATUSES_ACTIVE);
            } elseif ($statusFilter === 'inactive') {
                $query->whereIn('users.status', User::STATUSES_INACTIVE);
            } elseif (is_numeric($statusFilter)) {
                $query->where('users.status', (int) $statusFilter);
            }
        }

        // 2. Récupérer les utilisateurs filtrés
        $users = $query->get();

        // 3. Générer le fichier Excel — STYLE IDENTIQUE À TON CODE
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $row = 1;
        $isAdmin = $this->user->role_user->role->id === 1;

        $headers = [
            'A' => __('#'),
            'B' => __('users.id_matricule_num'),
            'C' => __('app.nap'),
            'D' => __('users.first_name'),
            'E' => __('users.last_name'),
            'F' => __('users.username'),
        ];
        // Colonnes sensibles : réservées au super_formateur (role_id = 1) uniquement
        if ($isAdmin) {
            $headers['G'] = __('users.date_of_birth');
            $headers['H'] = __('users.place_of_birth');
            $headers['I'] = __('users.person_id');
            $headers['J'] = __('users.role');
            $headers['K'] = __('users.corporate_e_mail');
            $headers['L'] = __('users.personal_e_mail');
            $headers['M'] = __('users.language');
            $headers['N'] = __('users.sex');
            $headers['O'] = __('users.start_date');
            $headers['P'] = __('users.stop_date');
            $headers['Q'] = __('users.department');
            $headers['R'] = __('users.sub_department');
            $headers['S'] = __('app.section_id');
            $headers['T'] = __('users.location_division');
            $headers['U'] = __('users.employee_categories');
            $headers['V'] = __('users.employer');
            $headers['W'] = __('users.job');
            $headers['X'] = __('users.sub_posts');
            $headers['Y'] = __('users.job_family');
            $headers['Z'] = __('users.supervisor');
            $headers['AA'] = __('users.is_responsible_lockout');
            $headers['AB'] = __('users.is_responsible_procedure');
            $headers['AC'] = __('users.requisition_s_adminnistrator');
            $headers['AD'] = __('users.visible_minority');
            $headers['AE'] = __('users.job_status');
            $headers['AF'] = __('users.status');
        } else {
            $headers['G'] = __('users.person_id');
            $headers['H'] = __('users.role');
            $headers['I'] = __('users.corporate_e_mail');
            $headers['J'] = __('users.personal_e_mail');
            $headers['K'] = __('users.language');
            $headers['L'] = __('users.sex');
            $headers['M'] = __('users.start_date');
            $headers['N'] = __('users.stop_date');
            $headers['O'] = __('users.department');
            $headers['P'] = __('users.sub_department');
            $headers['Q'] = __('app.section_id');
            $headers['R'] = __('users.location_division');
            $headers['S'] = __('users.employee_categories');
            $headers['T'] = __('users.employer');
            $headers['U'] = __('users.job');
            $headers['V'] = __('users.sub_posts');
            $headers['W'] = __('users.job_family');
            $headers['X'] = __('users.supervisor');
            $headers['Y'] = __('users.is_responsible_lockout');
            $headers['Z'] = __('users.is_responsible_procedure');
            $headers['AA'] = __('users.requisition_s_adminnistrator');
            $headers['AB'] = __('users.visible_minority');
            $headers['AC'] = __('users.job_status');
            $headers['AD'] = __('users.status');
        }
        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . $row, $label);
        }
        
        // Remplir les données
        $row = 2;
        foreach ($users as $user) 
        {
            $sheet->setCellValue('A' . $row, $user->id);
            $sheet->setCellValue('B' . $row, $user->uid ?? '');
            $sheet->setCellValue('C' . $row, $user->nas ?? '');
            $sheet->setCellValue('D' . $row, $user->fname ?? '');
            $sheet->setCellValue('E' . $row, $user->lname ?? '');
            $sheet->setCellValue('F' . $row, $user->username ?? '');
            if ($isAdmin) {
                $sheet->setCellValue('G' . $row, $user->dateofbirth ?? '');
                $sheet->setCellValue('H' . $row, optional($user->place_of_birth)->name ?? '');
                $sheet->setCellValue('I' . $row, $user->person_id ?? '');
                $sheet->setCellValue('J' . $row, optional($user->role_user?->role)->name ?? '');
                $sheet->setCellValue('K' . $row, $user->email ?? '');
                $sheet->setCellValue('L' . $row, $user->email2 ?? '');
                $sheet->setCellValue('M' . $row, $user->lang ?? '');
                $sheet->setCellValue('N' . $row, $user->sex ?? '');
                $sheet->setCellValue('O' . $row, $user->datestart ?? '');
                $sheet->setCellValue('P' . $row, $user->datestop ?? '');
                $sheet->setCellValue('Q' . $row, optional($user->department)->name ?? '');
                $sheet->setCellValue('R' . $row, optional($user->subdepartment)->name ?? '');
                $sheet->setCellValue('S' . $row, optional($user->section)->name ?? '');
                $sheet->setCellValue('T' . $row, optional($user->location)->location_name ?? '');
                $sheet->setCellValue('U' . $row, optional($user->employee_category)->name ?? '');
                $sheet->setCellValue('V' . $row, optional($user->employer)->name ?? '');
            } else {
                $sheet->setCellValue('G' . $row, $user->person_id ?? '');
                $sheet->setCellValue('H' . $row, optional($user->role_user?->role)->name ?? '');
                $sheet->setCellValue('I' . $row, $user->email ?? '');
                $sheet->setCellValue('J' . $row, $user->email2 ?? '');
                $sheet->setCellValue('K' . $row, $user->lang ?? '');
                $sheet->setCellValue('L' . $row, $user->sex ?? '');
                $sheet->setCellValue('M' . $row, $user->datestart ?? '');
                $sheet->setCellValue('N' . $row, $user->datestop ?? '');
                $sheet->setCellValue('O' . $row, optional($user->department)->name ?? '');
                $sheet->setCellValue('P' . $row, optional($user->subdepartment)->name ?? '');
                $sheet->setCellValue('Q' . $row, optional($user->section)->name ?? '');
                $sheet->setCellValue('R' . $row, optional($user->location)->location_name ?? '');
                $sheet->setCellValue('S' . $row, optional($user->employee_category)->name ?? '');
                $sheet->setCellValue('T' . $row, optional($user->employer)->name ?? '');
            }
            $sheet->setCellValue('W' . $row, optional($user->work)->name ?? '');
            $sheet->setCellValue('X' . $row, optional($user->subjob)->name ?? '');
            $sheet->setCellValue('Y' . $row, optional($user->job_family)->name ?? '');
            $sheet->setCellValue('Z' . $row, collect($user->supervisors)->pluck('fullnames')->implode(';'));
            $sheet->setCellValue('AA' . $row, $user->is_lockout_resp == 1 ? 'Yes' : 'No');
            $sheet->setCellValue('AB' . $row, $user->is_procedure_resp == 1 ? 'Yes' : 'No');
            $sheet->setCellValue('AC' . $row, $user->is_adminreq == 1 ? 'Yes' : 'No');
            $sheet->setCellValue('AD' . $row, $user->minority == 1 ? 'Yes' : 'No');
            $sheet->setCellValue('AE' . $row, $user->job_status ?? '');
            $sheet->setCellValue('AF' . $row, in_array($user->status, [1, 3]) ? 'Active' : 'Inactive');

            $row++;
        }

        // Auto size columns
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('AA')->setAutoSize(true);
        $sheet->getColumnDimension('AB')->setAutoSize(true);
        $sheet->getColumnDimension('AC')->setAutoSize(true);

        // Auto filter first line
        $sheet->setAutoFilter('A1:AC1');

        // Create Excel file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'users_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
}

    public function exportBlockedUsers(string $locale)
    {
        // Neutraliser temporairement 'status' pour éviter conflit avec get_qb()
        $originalStatus = request()->get('status');
        request()->merge(['status' => null]);

        try {
            // Obtenir le Query Builder comme dans showBlockedUsers
            $qb = $this->get_qb(request('is_temporary', 0));

            // Forcer les utilisateurs bloqués ET non supprimés
            $qb->where('users.status', -10)
                ->where('users.is_deleted', 0);

            $users = $qb->get();

            // --- Génération du fichier Excel (copie de export() mais avec ces users) ---
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // En-têtes (identiques à export())
            $isAdmin = $this->user->role_user->role->id === 1;
            $headers = [
                __('#'),
                __('users.id_matricule_num'),
                __('app.nap'),
                __('users.first_name'),
                __('users.last_name'),
                __('users.username'),
            ];
            if ($isAdmin) {
                $headers[] = __('users.date_of_birth');
                $headers[] = __('users.place_of_birth');
            }
            $headers = array_merge($headers, [
                __('users.person_id'),
                __('users.role'),
                __('users.job'),
                __('users.corporate_e_mail'),
                __('users.personal_e_mail'),
                __('users.language'),
                __('users.sex'),
                __('users.start_date'),
                __('users.stop_date'),
                __('users.department'),
                __('users.sub_department'),
                __('app.section_id'),
                __('users.location_division'),
                __('users.employee_categories'),
                __('users.employer'),
                __('users.is_responsible_lockout'),
                __('users.is_responsible_procedure'),
                __('users.requisition_s_adminnistrator'),
                __('users.visible_minority'),
                __('users.job_status'),
                __('users.status'),
            ]);

            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $col++;
            }

            // Données
            $row = 2;
            foreach ($users as $user) {
                $rowData = [
                    $user->id,
                    $user->uid ?? '',
                    $user->nas ?? '',
                    $user->fname ?? '',
                    $user->lname ?? '',
                    $user->username ?? '',
                ];
                // Colonnes sensibles : réservées au super_formateur (role_id = 1) uniquement
                if ($isAdmin) {
                    $rowData[] = $user->dateofbirth ?? '';
                    $rowData[] = optional($user->place_of_birth)->name ?? '';
                }
                $rowData = array_merge($rowData, [
                    $user->person_id ?? '',
                    optional($user->role_user?->role)->name ?? '',
                    optional($user->work)->name ?? '',
                    $user->email ?? '',
                    $user->email2 ?? '',
                    $user->lang ?? '',
                    $user->sex ?? '',
                    $user->datestart ?? '',
                    $user->datestop ?? '',
                    optional($user->department)->name ?? '',
                    optional($user->subdepartment)->name ?? '',
                    optional($user->section)->name ?? '',
                    optional($user->location)->location_name ?? '',
                    optional($user->employee_category)->name ?? '',
                    optional($user->employer)->name ?? '',
                    $user->is_lockout_resp == 1 ? 'Yes' : 'No',
                    $user->is_procedure_resp == 1 ? 'Yes' : 'No',
                    $user->is_adminreq == 1 ? 'Yes' : 'No',
                    $user->minority == 1 ? 'Yes' : 'No',
                    $user->job_status ?? '',
                    'Blocked',
                ]);

                $col = 'A';
                foreach ($rowData as $value) {
                    $sheet->setCellValue($col . $row, $value);
                    $col++;
                }
                $row++;
            }

            // Ajustement colonnes
            foreach (range('A', 'Z') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            foreach (['AA', 'AB', 'AC'] as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $sheet->setAutoFilter('A1:AC1');

            // Téléchargement
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $filename = 'blocked_users_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } finally {
            // Restaurer l'état initial de request()
            if ($originalStatus !== null) {
                request()->merge(['status' => $originalStatus]);
            } else {
                request()->replace(request()->except('status'));
            }
        }
    }

    public function sendNotification($locale, User $user)
    {
        return view('management.users.sendNotification', ['user' => $user]);
    }

    public function notify(Request $request, $locale, User $user)
    {
        $notification_type = $request->notification_type;
        // Send a friendly reminder to the user (email pro + CC personnel si les 2 existent)
        $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);

        // if not email, throw an error
        if (!$recipients['to']) {
            return redirect()->route('users.index', [$locale, $request->session()->get('management.users.list.is_temporary')])->with('error', __('app.no_email_found'));
        }

        switch ($notification_type) {
            case User::FRIENDLY_REMINDER_NOTIFICATION:
                $result = $this->sendFriendlyReminder($user, $recipients['to'], $recipients['cc']);
                if (!$result['success']) {
                    return redirect()->route('users.index', [$locale, $request->session()->get('management.users.list.is_temporary')])->with('error', $result['message']);
                }
                break;
        }

        return redirect()->route('users.index', [$locale, $request->session()->get('management.users.list.is_temporary')])->with('success', __('app.notification_sent_successfully'));
    }

    private function sendFriendlyReminder(User $user, $email, $cc = null)
    {
        return \App\Helper\MailHelper::send(
            $email,
            new FriendlyReminderMail($user, $cc),
            $cc,
            'Friendly reminder - user: ' . \App\Helper\MailHelper::recipientToString($email)
        );
    }

    public function ExternalTrainingFolder(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'description' => 'nullable|string|max:64',
            'filetype' => 'required|mimes:pdf,docx,doc,png,jpeg,jpg|max:50000',
        ]);
        // Sauvegarde du fichier
        $filename = $request->file('filetype')->getClientOriginalName();
        $path = $request->file('filetype')->storeAs('documents', $filename, 'public');

        $folders = new ExternalTrainingFolder();
        $folders->user_id = $validated['user_id'];
        $folders->description = $validated['description'];
        $folders->filename = $filename;
        $folders->company_id = $this->user->company_id;
        $folders->filetype = $path;
        $folders->save();

        return redirect()->back()->with('success', 'Document sauvegardé avec succès.');
    }

    /**
     * Télécharger un document du dossier de formation externe.
     */
    public function downloadExternalTrainingDocument($locale, ExternalTrainingFolder $document)
    {
        $this->check_company($document->user);
        $path = Storage::disk('public')->path($document->filetype);
        if (!file_exists($path)) {
            return redirect()->back()->with('error', __('message.file_not_found'));
        }

        return response()->download($path, $document->filename);
    }

    /**
     * Supprimer un document du dossier de formation externe.
     */
    public function destroyExternalTrainingDocument($locale, ExternalTrainingFolder $document)
    {
        $this->check_company($document->user);
        if (Storage::disk('public')->exists($document->filetype)) {
            Storage::disk('public')->delete($document->filetype);
        }
        $document->delete();

        return redirect()->back()->with('success', __('message.successfully_deleted'));
    }

    /**
     * getThreeFirstLetters
     */
    public function getThreeFirstLetters($text)
    {
        $text = preg_replace('/[^a-zA-Z\s]/', '', $text); // Remove non-letters
        $text = substr($text, 0, 3); // Get first 3 characters
        return strtoupper($text); // Convert to uppercase
    }

    /**
     * View QR code for user
     */
    public function viewQr($locale, $id)
    {
        // Get user and company info
        $user = User::findOrFail($id);

        $this->check_company($user);

        $company = Company::find($user->company_id);

        // Create password string from user info
        $mdp = $user->username . '-' .
            str_replace(' ', '_', $company->name) . '_' .
            str_replace(' ', '_', $user->fname) . '_' .
            str_replace(' ', '_', $user->lname);
        // Create second password string from user name only
        $mdp2 = str_replace(' ', '_', $user->lname) . '_' .
            str_replace(' ', '_', $user->fname);

        $result = $user->userQr($locale, $id);
        $result->saveToFile(public_path('qr-code.png'));

        return view('management.users.viewqr', [
            'qrCode' => $result->getDataUri(),
            'id' => $id,
            'mdp' => $mdp,
            'mdp2' => $mdp2,
        ]);
    }


    public function downloadQrCode($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        $qrCode = $this->viewQr($locale, $id);
        $company = Company::find($user->company_id);
        $mdp = $user->username . '-' .
            str_replace(' ', '_', $company->name) . '_' .
            str_replace(' ', '_', $user->fname) . '_' .
            str_replace(' ', '_', $user->lname);
        return response()->download(public_path('qr-code.png'), $mdp . '.png');
    }

    public function showChangeSecurityQuestion($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        return view('management.users.changeSecurityQuestion', [
            'user' => $user,
        ]);
    }

    public function updateSecurityQuestion(Request $request, $locale, $id)
    {
        $validated = $request->validate([
            'security_question' => 'required|string|max:64',
            'security_answer' => 'required|string|max:64',
        ]);

        $user = User::findOrFail($id);

        $this->check_company($user);

        $user->security_question_id = $request->security_question;
        $user->security_answer = $request->security_answer;

        if ($user->save()) {
            return redirect(route('admin.dashboard', $locale))->with('success', __('app.security_question_updated_successfully'));
        } else {
            return redirect()->back()->with('error', __('app.security_question_not_updated'));
        }
    }

    /**
     * Unlock a user account that has been locked due to too many failed login attempts.
     */
    public function unlockAccount(Request $request, $locale, $user_id)
    {
        $user = User::findOrFail($user_id);

        $this->check_company($user);

        // Check if user has security question set up
        if (!$user->security_question_id && !$user->security_answer) {
            $user->status = User::STATUS_PASSWORDCHANGE;
            $user->failed_logins = 0;
        } else {
            $user->status = User::STATUS_PASSWORDRESET;
            $user->failed_logins = 0;
        }
        $user->save();

        return redirect()->back()->with('success', __('message.account_unlocked'));
    }

    public function reinitializePassword($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        $user->status = User::STATUS_PASSWORDCHANGE;
        $user->failed_logins = 0;
        $user->save();
        // Generate random temporary password with specific format
        $tempPassword = $this->generateSecurePassword();

        // Update user password
        $user->password = Hash::make($tempPassword);
        $user->password_plain = $tempPassword;
        $user->save();

        LogService::logAccountReinitializedPassword($user);

        // Send email with temporary password (email, then fallback to email2)
        $recipientEmail = $this->resolveUserEmail($user);
        if ($recipientEmail === null) {
            return redirect()->back()->with('warning', __('app.no_email_found'));
        }
        $this->sendReinitializePasswordEmail($user, $tempPassword, $recipientEmail);

        return redirect()->route('users.index', [$locale, 0])->with('success', __('auth.temporary_password_sent'));
    }

    /**
     * Generate a secure password following specific rules:
     * - At least one uppercase letter
     * - At least one lowercase letter
     * - At least one number
     * - Excludes confusing characters like 'O', 'o', '0'
     */
    private function generateSecurePassword($length = 10)
    {
        $uppercaseChars = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // Excluding 'O'
        $lowercaseChars = 'abcdefghijkmnpqrstuvwxyz'; // Excluding 'o'
        $numbers = '123456789'; // Excluding '0'

        // Ensure we have at least one of each required character type
        $password = '';
        $password .= $uppercaseChars[random_int(0, strlen($uppercaseChars) - 1)];
        $password .= $lowercaseChars[random_int(0, strlen($lowercaseChars) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];

        // Create the remaining part of the password
        $allChars = $uppercaseChars . $lowercaseChars . $numbers;
        for ($i = 3; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }

        // Shuffle the password to avoid predictable patterns
        $password = str_shuffle($password);

        return $password;
    }

    private function sendReinitializePasswordEmail(User $user, $tempPassword, string $recipientEmail)
    {
        $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
        $to = $recipients['to'] ?: $recipientEmail;
        $context = 'Reinitialize password - ' . (is_array($to) ? implode(', ', $to) : $to);
        \App\Helper\MailHelper::send($to, new ReinitializePasswordMail($user, $tempPassword), $recipients['cc'], $context);
    }

    private function hasValidEmail(?string $email): bool
    {
        if (!$email) {
            return false;
        }

        return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
    }

    private function resolveUserEmail(User $user): ?string
    {
        $candidates = [$user->email, $user->email2];
        foreach ($candidates as $candidate) {
            if ($this->hasValidEmail($candidate)) {
                return trim((string) $candidate);
            }
        }

        return null;
    }

    /**
     * Show all blocked users
     *
     * @param string $locale
     * @return \Illuminate\View\View
     */
    public function showBlockedUsers(string $locale)
    {
        // Commencer la requête
        $query = User::with(['department', 'subdepartment']) // eager loading pour éviter N+1
            ->where('users.status', -10)
            ->where('users.is_deleted', 0)
            ->where('users.company_id', $this->company->id);

        // 🔍 Appliquer les filtres manuels depuis request()
        if (request()->filled('matricule_id')) {
            $query->where('users.uid', 'LIKE', '%' . request('matricule_id') . '%');
        }
        if (request()->filled('fname')) {
            $query->where('users.fname', 'LIKE', '%' . request('fname') . '%');
        }
        if (request()->filled('lname')) {
            $query->where('users.lname', 'LIKE', '%' . request('lname') . '%');
        }
        if (request()->filled('username')) {
            $query->where('users.username', 'LIKE', '%' . request('username') . '%');
        }
        if (request()->filled('email')) {
            $query->where('users.email', 'LIKE', '%' . request('email') . '%');
        }
        if (request()->filled('department_id')) {
            $query->where('users.department_id', request('department_id'));
        }
        if (request()->filled('subdepartment_id')) {
            $query->where('users.subdepartment_id', request('subdepartment_id'));
        }
        if (request()->filled('date_last_login')) {
            $dates = explode('|', request('date_last_login'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $query->whereBetween('users.last_login_at', [$dates[0], $dates[1]]);
            }
        }

        // 🔀 Tri
        $allowedSortColumns = [
            'uid',
            'fname',
            'lname',
            'username',
            'email',
            'department_id',
            'subdepartment_id',
            'date_last_login'
        ];

        $sortBy = in_array(request('sort_by'), $allowedSortColumns) ? request('sort_by') : 'uid';
        $sortDir = in_array(strtolower(request('sort_dir')), ['asc', 'desc']) ? strtolower(request('sort_dir')) : 'asc';

        // Mapper les noms de tri aux colonnes réelles si nécessaire
        $sortColumn = match ($sortBy) {
            'date_last_login' => 'last_login_at',
            default => $sortBy,
        };

        $query->orderBy($sortColumn, $sortDir);

        // 📄 Pagination
        $users = $query->paginate(25)->appends(request()->query());

        // 🏢 Chargement des listes déroulantes (filtrées par company)
        $companyId = $this->company->id;
        $departments = Department::where('company_id', $companyId)->orderBy('name')->get();
        $subdepartments = SubDepartment::where('company_id', $companyId)->orderBy('name')->get();
        $setting = Setting::first();

        return view('management.users.blocked-users', compact(
            'users',
            'locale',
            'setting',
            'departments',
            'subdepartments'
        ));
    }
    /**
     * Export QR codes for all users as a ZIP file
     *
     * @param string $locale
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportQrCodeUsers($locale)
    {
        // Get all active users
        $users = User::where('is_deleted', 0)
            ->where('company_id', $this->user->company_id)
            ->orderBy('lname')
            ->orderBy('fname')
            ->get();

        // Create temporary directory for QR codes
        $tempDir = storage_path('app/temp/qrcodes_' . time());
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        // Create ZIP file
        $zipFileName = 'qrcodes_' . date('Y-m-d_H-i-s') . '.zip';
        $zipFilePath = storage_path('app/temp/' . $zipFileName);

        $zip = new \ZipArchive();
        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', __('app.error_creating_zip'));
        }

        // Generate and add each QR code to the ZIP file
        foreach ($users as $user) {
            // Get QR code
            $result = $user->userQr($locale, $user->id);

            // Create a filename based on user info (sanitized for filesystem)
            $safeFilename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $user->uid . '_' . $user->lname . '_' . $user->fname);
            $qrCodePath = $tempDir . '/' . $safeFilename . '.png';

            // Save QR code to temp directory
            $result->saveToFile($qrCodePath);

            // Add to ZIP file
            $zip->addFile($qrCodePath, $safeFilename . '.png');
        }

        $zip->close();

        // Clean up temporary files after download
        register_shutdown_function(function () use ($tempDir, $zipFilePath) {
            // Delete all PNG files in temp directory
            foreach (glob($tempDir . '/*.png') as $file) {
                @unlink($file);
            }
            // Remove temp directory
            @rmdir($tempDir);
            // Delete ZIP file
            @unlink($zipFilePath);
        });

        // Return the ZIP file for download
        return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
    }

    /**
     * Enable all users
     *
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function enableAllUsers($locale)
    {
        $updated = User::where('is_deleted', 0)
            ->where('company_id', $this->user->company_id)
            ->where('status', User::STATUS_INACTIVE)
            ->update(['status' => User::STATUS_ACTIVE]);

        LogService::logUserMassActivation($updated);

        return redirect()->route('users.index', [$locale, 0])
            ->with('success', __('users.all_users_enabled', ['count' => $updated]));
    }

    /**
     * Disable all users
     *
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function disableAllUsers($locale)
    {
        // Don't disable the current user
        $updated = User::where('is_deleted', 0)
            ->where('company_id', $this->user->company_id)
            ->where('id', '!=', $this->user->id)
            ->where('status', User::STATUS_ACTIVE)
            ->update(['status' => User::STATUS_INACTIVE]);

        LogService::logUserMassDeactivation($updated);

        return redirect()->route('users.index', [$locale, 0])
            ->with('success', __('users.all_users_disabled', ['count' => $updated]));
    }

    public function bulkEditSelect($locale)
    {
        $users = User::where('is_deleted', 0)
            ->where('company_id', $this->company->id)
            ->where('username', '!=', 'strainer1')
            ->orderBy('lname')
            ->orderBy('fname')
            ->get();

        return view('management.users.bulk-edit-select', [
            'locale' => $locale,
            'users' => $users,

        ]);
    }

    public function bulkEdit(Request $request, $locale)
    {
        // Si c'est une requête POST, récupérer les IDs depuis la requête
        if ($request->isMethod('post')) {
            $selected_users = $request->input('user_ids', []);
        } else {
            // Si c'est une requête GET, récupérer les IDs depuis la session
            $selected_users = session('selected_users', []);
        }

        // Listes déroulantes filtrées par compagnie (même logique que la liste utilisateurs)
        $companyId = $this->company->id;

        $langueOrder = [3, 1, 2, 4];
        $langues = Langs::all()->sortBy(function ($langue) use ($langueOrder) {
            return array_search($langue->id, $langueOrder) ?? 999;
        })->values();

        $job_status = WorkStatus::where('company_id', $companyId)->get();
        if ($job_status->isEmpty()) {
            $job_status = WorkStatus::where('company_id', 1)->get();
        }

        $roles = Role::where('name', '!=', 'Administrator')->get();
        $portofregistrys = PortOfRegistry::where('company_id', $companyId)->get();

        session(['selected_users' => $selected_users]);

        return view('management.users.bulk-edit', [
            'locale' => $locale,
            'selected_users' => $selected_users,
            'departments' => Department::where('company_id', $companyId)->get(),
            'subdepartments' => Subdepartment::where('company_id', $companyId)->get(),
            'locations' => Location::where('company_id', $companyId)->get(),
            'teams' => Team::where('company_id', $companyId)->get(),
            'employeeCategories' => EmployeCategory::where('company_id', $companyId)->get(),
            'jobs' => Work::where('company_id', $companyId)->get(),
            'jobs_family' => JobFamily::where('company_id', $companyId)->get(),
            'subjobs' => Subjob::where('company_id', $companyId)->get(),
            'sections' => Section::where('company_id', $companyId)->get(),
            'employers' => Employer::where('company_id', $companyId)->get(),
            'roles' => $roles,
            'job_status' => $job_status,
            'portofregistrys' => $portofregistrys,
            'langues' => $langues,
        ]);
    }

    public function bulkEditStore(Request $request, $locale)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'subdepartment_id' => 'nullable|exists:subdepartments,id',
            'location_id' => 'nullable|exists:locations,id',
            'team_id' => 'nullable|exists:teams,id',
            'employe_category_id' => 'nullable|exists:employe_category,id',
            'work_id' => 'nullable|exists:works,id',
            'section_id' => 'nullable|exists:sections,id',
            'employer_id' => 'nullable|exists:employers,id',
            'role_id' => 'nullable|exists:roles,id',
            'status' => 'nullable|in:0,1',
            'sex' => 'nullable|in:0,1,-1',
            'datestart' => 'nullable|date',
            'datestop' => 'nullable|date',
            'seniority_date' => 'nullable|date',
            'job_family_id' => 'nullable|exists:jobs_family,id',
            'subjob_id' => 'nullable|exists:subjobs,id',
            'port_attach_id' => 'nullable|exists:port_attach,id',
            'job_status' => 'nullable|integer',
            'lang' => 'nullable|string|max:10',
            'supervisor' => 'nullable|array',
            'supervisor.*' => 'exists:users,id',
        ]);

        if ($request->filled('supervisor')) {
            $supervisorIds = array_filter((array) $request->input('supervisor'));
            if (!empty($supervisorIds)) {
                $validated['supervisor'] = implode(',', $supervisorIds);
            } else {
                unset($validated['supervisor']);
            }
        }

        Log::info('Bulk edit request data:', $validated);

        if (
            !empty($validated['role_id'])
            && (int) $validated['role_id'] === Role::CONTRACTOR_RESPONSIBLE_ROLE_ID
            && empty($validated['employer_id'])
        ) {
            return redirect()->back()
                ->withErrors(['employer_id' => __('users.employer_required_for_contractor_responsible')])
                ->withInput();
        }

        // Remove role_id from the update data for users table
        $updateData = array_filter($validated, function ($value, $key) {
            return $key !== 'user_ids' && $key !== 'role_id' && $value !== '' && !is_null($value);
        }, ARRAY_FILTER_USE_BOTH);

        if (empty($updateData) && !array_key_exists('role_id', $validated)) {
            return redirect()->back()->with('error', __('app.no_changes_selected'));
        }

        DB::beginTransaction();
        try {
            $updated = 0;
            $emailsSent = 0;

            // Check if status is being activated (status = 1)
            $isActivating = array_key_exists('status', $validated) && $validated['status'] == 1;

            Log::info('Debug activation:', [
                'has_status' => array_key_exists('status', $validated),
                'status_value' => $validated['status'] ?? 'NOT_SET',
                'isActivating' => $isActivating
            ]);

            if ($isActivating) {
                // Handle activation with temporary password and notification
                $users = User::whereIn('id', $validated['user_ids'])
                    ->where('company_id', $this->user->company_id)
                    ->get();

                foreach ($users as $user) {
                    // Generate temporary password
                    $temporaryPassword = $this->generateTemporaryPassword();

                    // Update user with status 3 and temporary password
                    $user->update([
                        'status' => User::STATUS_PASSWORDCHANGE, // = 3
                        'password' => bcrypt($temporaryPassword),
                        'password_plain' => $temporaryPassword
                    ]);

                    // Note: Role assignment is now handled in the role updates section below

                    // Send account creation notification with temporary password
                    try {
                        $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
                        if ($recipients['to']) {
                            \App\Helper\MailHelper::send($recipients['to'], new UserCreated($user, $temporaryPassword, $recipients['to']), $recipients['cc'], 'User created (import) - ' . \App\Helper\MailHelper::recipientToString($recipients['to']));
                        }
                        $emailsSent++;
                    } catch (\Exception $e) {
                        Log::error('Erreur envoi email pour utilisateur ' . $user->uid . ': ' . $e->getMessage());
                    }

                    $updated++;
                }
            } else {
                // Update users if there are any changes (normal update)
                if (!empty($updateData)) {
                    $updated = User::whereIn('id', $validated['user_ids'])
                        ->where('company_id', $this->user->company_id)
                        ->update($updateData);
                    Log::info('Updated users:', ['count' => $updated]);
                }
            }

            if ($isActivating) {

                // If activating users without specifying a role, assign default role (4)
                Log::info('Activating users without role specified, assigning default role (4)');

                $roleData = [];
                foreach ($validated['user_ids'] as $userId) {
                    // Check if user already has a role
                    $hasRole = UsersRoles::where('user_id', $userId)->exists();
                    if (!$hasRole) {
                        $roleData[] = [
                            'user_id' => $userId,
                            'role_id' => 4,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }
                }

                if (!empty($roleData)) {
                    $inserted = UsersRoles::insert($roleData);
                    Log::info('Inserted default roles for activated users:', ['count' => count($roleData)]);
                }
            } else {
                // Handle role updates
                // Only process role updates if role_id is provided AND has a valid non-empty value
                // This ensures we don't modify roles when the field is left empty
                if (
                    isset($validated['role_id']) &&
                    $validated['role_id'] !== null &&
                    $validated['role_id'] !== '' &&
                    $validated['role_id'] !== '0'
                ) {
                    Log::info('Processing role update. Role ID:', ['role_id' => $validated['role_id']]);

                    // Delete existing roles for these users
                    $deleted = UsersRoles::whereIn('user_id', $validated['user_ids'])->delete();
                    Log::info('Deleted existing roles:', ['count' => $deleted]);

                    // Insert new roles
                    $roleData = [];
                    foreach ($validated['user_ids'] as $userId) {
                        $roleData[] = [
                            'user_id' => $userId,
                            'role_id' => $validated['role_id'],
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }
                    $inserted = UsersRoles::insert($roleData);
                    Log::info('Inserted new roles:', ['count' => count($roleData)]);
                }
            }
            DB::commit();
            Log::info('Bulk edit completed successfully');

            $message = __('app.users_updated_successfully');
            if ($isActivating && $emailsSent > 0) {
                $message .= ' ' . __('app.emails_sent', ['count' => $emailsSent]);
            }

            return redirect()->route('users.index', [$locale, 0])
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in bulk edit:', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', __('app.error_updating_users') . ': ' . $e->getMessage());
        }
    }

    public function showBulkEditStatus($locale)
    {
        return view('management.users.bulk-edit-status', [
            'locale' => $locale
        ]);
    }

    public function bulkEditStatus(Request $request, $locale)
    {
        if ($request->isMethod('get')) {
            return view('management.users.bulk-edit-status', [
                'locale' => $locale
            ]);
        }

        $validated = $request->validate([
            'matricules' => 'required|string',
            'status' => 'required|in:0,1',
            'send_notification' => 'sometimes|boolean',
        ]);

        // Split the comma-separated matricules into an array and trim whitespace
        $matricules = array_map('trim', explode(',', $validated['matricules']));

        // Find all users with the given matricules in the current company
        $users = User::where('company_id', $this->user->company_id)
            ->whereIn('uid', $matricules)
            ->get();

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', __('app.no_users_found'));
        }

        DB::beginTransaction();
        try {
            $updated = 0;
            $emailsSent = 0;

            foreach ($users as $user) {
                // Si activation (status = 1), définir le statut à 3 (STATUS_PASSWORDCHANGE)
                if ($validated['status'] == 1) {
                    // Générer un mot de passe temporaire
                    $temporaryPassword = $this->generateTemporaryPassword();

                    // Mettre à jour l'utilisateur avec le nouveau statut et mot de passe
                    $user->update([
                        'status' => User::STATUS_PASSWORDCHANGE,
                        'password' => bcrypt($temporaryPassword),
                        'password_plain' => $temporaryPassword
                    ]);

                    // Vérifier si l'utilisateur a un rôle, sinon assigner le rôle par défaut (4)
                    $hasRole = UsersRoles::where('user_id', $user->id)->exists();
                    if (!$hasRole) {
                        UsersRoles::create([
                            'user_id' => $user->id,
                            'role_id' => 4
                        ]);
                    }

                    // Envoyer l'email de création de compte avec le mot de passe temporaire seulement si le checkbox est coché
                    if (isset($validated['send_notification']) && $validated['send_notification']) {
                        try {
                            $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
                            if ($recipients['to']) {
                                \App\Helper\MailHelper::send($recipients['to'], new UserCreated($user, $temporaryPassword, $recipients['to']), $recipients['cc'], 'User created (import notification) - ' . \App\Helper\MailHelper::recipientToString($recipients['to']));
                            }
                            $emailsSent++;
                        } catch (\Exception $e) {
                            Log::error('Erreur envoi email pour utilisateur ' . $user->uid . ': ' . $e->getMessage());
                        }
                    }
                } else {
                    // Si désactivation, utiliser le statut normal
                    $user->update(['status' => $validated['status']]);
                }

                $updated++;
            }

            DB::commit();

            LogService::logUserStatusUpdate($users, $validated['status']);

            $message = __('app.users_status_updated', ['count' => $updated]);
            if ($validated['status'] == 1 && isset($validated['send_notification']) && $validated['send_notification'] && $emailsSent > 0) {
                $message .= ' ' . __('app.emails_sent', ['count' => $emailsSent]);
            }

            return redirect()->route('users.index', [$locale, 0])
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la modification en masse des statuts: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', __('app.error_updating_users') . ': ' . $e->getMessage());
        }
    }

    public function changePassword($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        return view('management.users.changePassword', compact('user'));
    }

    public function updatePassword(Request $request, $locale, $id)
    {
        $validatedData = $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8',
            'confirm_password' => 'required|same:new_password',
            'security_question' => 'required',
            'security_answer' => 'required|string'
        ]);

        $user = User::findOrFail($id);

        $this->check_company($user);

        // Vérifier l'ancien mot de passe
        if (!Hash::check($validatedData['old_password'], $user->password)) {
            return redirect()->back()->withErrors(['old_password' => __('auth.password_incorrect')]);
        }

        // Mettre à jour le mot de passe et les informations de sécurité
        $user->password = Hash::make($validatedData['new_password']);
        $user->password_plain = $validatedData['new_password'];
        $user->security_question_id = $validatedData['security_question'];
        $user->security_answer = $validatedData['security_answer'];
        if ($user->status != User::STATUS_ACTIVE && in_array($user->status, [User::STATUS_LOCKED, User::STATUS_INACTIVE])) {
            $email = $user->email ?: $user->email2;
            $email2 = $user->email2 ?: $user->email;
            \App\Helper\MailHelper::send($email, new UserReactivated($user), $email2, 'User reactivated (password change) - ' . $email);
        }
        $user->status = User::STATUS_ACTIVE;
        $user->save();

        return redirect()->route('admin.dashboard', $locale)
            ->with('success', __('auth.password_changed_successfully'));
    }

    /**
     * Download all trainings for a user
     */
public function downloadTrainings($locale, $id)
{
    app()->setLocale($locale);

    $user = User::findOrFail($id);
    $this->check_company($user);

    // Récupérer TOUTES les formations de l'utilisateur (comme dans view())
    $allUserTrainings = $user->user_trainings()
        ->with(['training', 'training.category', 'category', 'assigned_trainings'])
        ->get();

    // ✅ Séparer présentiel et en ligne EXACTEMENT comme dans view()
    // Présentiel : platform_id = 2 sur user_training
    $presentielTrainings = $allUserTrainings->filter(function($ut) {
        return (int) ($ut->platform_id ?? 0) === 2;
    });

    // En ligne : platform_id != 2
    $onlineTrainings = $allUserTrainings->filter(function($ut) {
        return (int) ($ut->platform_id ?? 0) !== 2;
    });

    // ✅ Grouper les formations en ligne par category_id du training (comme dans view())
    $groupedByCategoryId = [];
    foreach ($onlineTrainings as $ut) {
        $catId = $ut->training ? (int) $ut->training->category_id : 0;
        if ($catId > 0) {
            if (!isset($groupedByCategoryId[$catId])) {
                $groupedByCategoryId[$catId] = [];
            }
            $groupedByCategoryId[$catId][] = $ut;
        }
    }

    // Traductions des catégories
    $categoryTranslations = [
        1 => 'Formation et évaluation en ligne',
        2 => 'Lecture de procédure en ligne',
        3 => 'Carnet de compagnonnage interactif',
        4 => 'Sondage interactif',
        5 => 'Sondage personnel',
        6 => 'Environnement 3D',
    ];

    $sections = [];

    // 1. Formation et évaluation en ligne (category_id = 1)
    if (isset($groupedByCategoryId[1]) && count($groupedByCategoryId[1]) > 0) {
        $sections[] = [
            'title' => $categoryTranslations[1],
            'count' => count($groupedByCategoryId[1]),
            'trainings' => $this->formatTrainingsForPDF($groupedByCategoryId[1])
        ];
    }

    // 2. Formations en présentiel
    if ($presentielTrainings->count() > 0) {
        $sections[] = [
            'title' => 'Formations en présentiel',
            'count' => $presentielTrainings->count(),
            'trainings' => $this->formatTrainingsForPDF($presentielTrainings->values(), true)
        ];
    }

    // 3. Lecture de procédure en ligne (category_id = 2)
    if (isset($groupedByCategoryId[2]) && count($groupedByCategoryId[2]) > 0) {
        $sections[] = [
            'title' => $categoryTranslations[2],
            'count' => count($groupedByCategoryId[2]),
            'trainings' => $this->formatTrainingsForPDF($groupedByCategoryId[2])
        ];
    }

    // 4. Carnet de compagnonnage interactif (category_id = 3)
    if (isset($groupedByCategoryId[3]) && count($groupedByCategoryId[3]) > 0) {
        $sections[] = [
            'title' => $categoryTranslations[3],
            'count' => count($groupedByCategoryId[3]),
            'trainings' => $this->formatTrainingsForPDF($groupedByCategoryId[3])
        ];
    }

    // 5. Sondage interactif (category_id = 4)
    if (isset($groupedByCategoryId[4]) && count($groupedByCategoryId[4]) > 0) {
        $sections[] = [
            'title' => $categoryTranslations[4],
            'count' => count($groupedByCategoryId[4]),
            'trainings' => $this->formatTrainingsForPDF($groupedByCategoryId[4])
        ];
    }

    // 6. Sondage personnel (category_id = 5)
    if (isset($groupedByCategoryId[5]) && count($groupedByCategoryId[5]) > 0) {
        $sections[] = [
            'title' => $categoryTranslations[5],
            'count' => count($groupedByCategoryId[5]),
            'trainings' => $this->formatTrainingsForPDF($groupedByCategoryId[5])
        ];
    }

    // 7. Environnement 3D (category_id = 6)
    if (isset($groupedByCategoryId[6]) && count($groupedByCategoryId[6]) > 0) {
        $sections[] = [
            'title' => $categoryTranslations[6],
            'count' => count($groupedByCategoryId[6]),
            'trainings' => $this->formatTrainingsForPDF($groupedByCategoryId[6])
        ];
    }

    // Générer le HTML
    $companyName = $user->company && $user->company->name ? $user->company->name : '';
    $titleHeader = e($user->fname . ' ' . $user->lname)
        . ($companyName ? ' - ' . e($companyName) : '')
        . ' - ' . __('app.trainings');

    $html = '<html><head><meta charset="utf-8"><style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h3 { font-size: 14px; margin: 0 0 12px 0; }
        h4 { 
            font-size: 12px; 
            margin: 16px 0 6px 0; 
            padding: 5px 8px; 
            background-color: #e8e8e8; 
            border-left: 4px solid #4a90e2;
            color: #333;
        }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        tr:nth-child(even) td { background-color: #f9f9f9; }
        .empty { text-align: center; color: #888; padding: 16px; }
        </style></head><body><h3>' . $titleHeader . '</h3>';

    if (count($sections) > 0) {
        foreach ($sections as $section) {
            $html .= '<h4>' . e($section['title']) . ' (' . $section['count'] . ')</h4>';
            $html .= '<table><thead><tr>
                <th>' . __('app.training_name') . '</th>
                <th>' . __('app.status') . '</th>
                <th>' . __('app.progress') . '</th>
                <th>' . __('app.completion_date') . '</th>
                </tr></thead><tbody>';

            foreach ($section['trainings'] as $training) {
                $html .= '<tr>
                    <td>' . e($training['name']) . '</td>
                    <td>' . e($training['status']) . '</td>
                    <td>' . e($training['progress']) . '</td>
                    <td>' . e($training['completion_date']) . '</td>
                </tr>';
            }
            $html .= '</tbody></table>';
        }
    } else {
        $html .= '<p class="empty">' . __('app.no_results_found') . '</p>';
    }

    $html .= '</body></html>';

    $filename = $user->fname . '_' . $user->lname . '_trainings.pdf';
    return \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
        ->setPaper('A4', 'landscape')
        ->download($filename);
}

/**
 * Formater les formations pour le PDF
 */
private function formatTrainingsForPDF($trainings, $isPresentiel = false)
{
    $formatted = [];
    $seen = [];

    foreach ($trainings as $training) {
        // Éviter les doublons
        if (isset($seen[$training->id])) continue;
        $seen[$training->id] = true;

        // Nom de la formation
        $trainingName = $training->name
            ?: ($training->training && $training->training->name ? $training->training->name : 'N/A');

        // Pour le présentiel, récupérer le nom via presentiel si nécessaire
        if ($isPresentiel && (!$training->training || !$training->training->id) && $training->presentiel_id) {
            $presentiel = \App\Models\Presentiel::find($training->presentiel_id);
            if ($presentiel && $presentiel->training_id) {
                $originalTraining = \App\Models\Training::find($presentiel->training_id);
                if ($originalTraining) {
                    $trainingName = $originalTraining->name;
                }
            }
        }

        // Progression
        $progressValue = (int) $training->progress;
        if ($isPresentiel) {
            $total = \App\Models\Activity::where('assigned_training_id', $training->id)->count();
            $done = \App\Models\Activity::where('assigned_training_id', $training->id)
                ->where('status', 'Completed')->count();
            if ($total > 0) {
                $progressValue = (int) round(100 * $done / $total);
            }
        }

        // Statut : terminé si attestation/certification obtenue (ou présentiel 100%).
        $isCompleted = ($training->attestation && $training->attest_date)
            || ($training->certification && $training->cert_date)
            || ($isPresentiel && $progressValue >= 100);

        // IMPORTANT : pour les procédures en ligne (et autres catégories), la colonne
        // user_training.progress n'est pas toujours renseignée même quand la
        // formation est terminée -> on affichait "Terminé" mais "0%". Si la
        // formation est terminée, la progression est forcément 100%.
        if ($isCompleted) {
            $progressValue = 100;
        }

        if ($isCompleted) {
            $status = __('app.completed');
        } elseif ($progressValue > 0) {
            $status = __('app.in_progress');
        } else {
            $status = __('app.not_started');
        }

        // Date de complétion
        $completionDate = 'N/A';
        if ($training->attestation && $training->attest_date) {
            $completionDate = date('Y-m-d', strtotime((string) $training->attest_date));
        } elseif ($training->certification && $training->cert_date) {
            $completionDate = date('Y-m-d', strtotime((string) $training->cert_date));
        }

        $formatted[] = [
            'name' => $trainingName,
            'status' => $status,
            'progress' => $progressValue . '%',
            'completion_date' => $completionDate,
            'is_completed' => $isCompleted,
            'progress_value' => $progressValue,
        ];
    }

    // Trier : terminés d'abord, puis par date décroissante
    usort($formatted, function ($a, $b) {
        if ($a['is_completed'] !== $b['is_completed']) {
            return $a['is_completed'] ? -1 : 1;
        }
        return 0;
    });

    return $formatted;
}

    public function employeeList($locale)
    {
        if ($this->isContractorResponsibleWithoutEmployer()) {
            return $this->redirectContractorWithoutEmployerToTm($locale);
        }

        $employees_qb = User::where('company_id', $this->user->company_id)
            ->where('is_deleted', 0)
            ->where('status', '!=', User::STATUS_TEMPORARY);
        $this->scopeContractorEmployer($employees_qb, 'employer_id');
        $employees = $employees_qb->get();

        return view('management.users.employee-list', compact('employees'));
    }

    public function deactivateEmployee($locale, $id)
    {
        if ($this->isContractorResponsibleWithoutEmployer()) {
            return $this->redirectContractorWithoutEmployerToTm($locale);
        }

        $employee = User::findOrFail($id);

        $this->check_company($employee);

        $employee->status = User::STATUS_INACTIVE;
        $employee->save();
        return redirect()->route('users.employee-list', $locale)->with('success', __('app.employee_deactivated'));
    }

    public function contractorcreate(Request $request)
    {
        // Get necessary data for the form
        $companies = Company::all();
        $placeofbirths = PlaceOfBirth::all();
        $subdepartments = Subdepartment::where('company_id', $this->user->company_id)->get();
        $departments = Department::where('company_id', $this->user->company_id)->get();
        $employers = Employer::where('company_id', $this->user->company_id)->get();
        $sections = Section::where('company_id', $this->user->company_id)->get();
        $portofregistrys = PortOfRegistry::all();
        $locations = Location::where('company_id', $this->user->company_id)->get();
        $teams = Team::where('company_id', $this->user->company_id)->get();
        $employeeCategories = EmployeCategory::all();
        $jobs_family = JobFamily::where('company_id', $this->user->company_id)->get();
        $subjobs = Subjob::where('company_id', $this->user->company_id)->get();
        $rols = Role::all();
        $langues = Langs::all();
        $company = Company::find($this->user->company_id);
        $works = Work::where('company_id', $this->user->company_id)->get();
        $companies = Company::all();
        $approvalResponsibles = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users.company_id', $this->user->company_id)
            ->where(function ($query) {
                $query->where('users_roles.role_id', 1) // Super Trainer
                    ->orWhere('users_roles.role_id', 5); // Trainer
            })
            ->where('users.is_deleted', 0)
            ->select('users.id', 'users.fname', 'users.lname')
            ->orderBy('users.lname')
            ->orderBy('users.fname')
            ->get();

        if ($request->isMethod('post')) {
            // Ensure empty birth date is treated as null (not required)
            if ($request->input('dateofbirth') === '') {
                $request->merge(['dateofbirth' => null]);
            }

            $validatedData = $request->validate([
                'fname' => 'required|string|max:60',
                'lname' => 'required|string|max:60',
                'dateofbirth' => 'nullable|date',
                'email' => 'nullable|email|max:64',
                'email2' => 'nullable|email|max:64',
                'department_id' => 'nullable|exists:departments,id',
                'subdepartment_id' => 'nullable|exists:subdepartments,id',
                'location_id' => 'nullable|exists:locations,id',
                'employer_id' => 'nullable|exists:employers,id',
                'section_id' => [
                    'nullable',
                    Rule::exists('sections', 'id')->where(
                        fn ($query) => $query->where('company_id', $this->user->company_id)
                    ),
                ],
                'employe_category_id' => 'nullable|exists:employe_category,id',
                'work_id' => 'nullable|exists:works,id',
                'team_id' => 'nullable|exists:teams,id',
                'place_of_birth_id' => 'nullable|exists:place_of_births,id',
                'port_attach_id' => 'nullable|exists:port_of_registries,id',
                'lang' => 'nullable|string|max:2',
                'sex' => 'nullable|string|max:1',
                'person_id' => 'nullable|string|max:255',
                'adress' => 'nullable|string|max:255',
                'phone_number' => 'nullable|string|max:64',
                'emergency_contact' => 'nullable|string|max:64',
                'emergency_phone_number' => 'nullable|string|max:64',
                'supervisor' => 'nullable|string|max:64',
                'datestop' => 'nullable|date',
                'datestart' => 'nullable|date',
                'approval_responsible' => 'nullable|array',
                'approval_responsible.*' => 'integer|exists:users,id',
            ]);

            // Validation personnalisée : au moins un email doit être rempli
            if (empty($validatedData['email']) && empty($validatedData['email2'])) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['email_required' => __('app.at_least_one_email_required')]);
            }

            if (!empty($validatedData['approval_responsible'])) {
                $allowedApproverIds = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
                    ->where('users.company_id', $this->user->company_id)
                    ->whereIn('users_roles.role_id', [1, 5]) // Super Trainer, Trainer
                    ->whereIn('users.id', $validatedData['approval_responsible'])
                    ->pluck('users.id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                $selectedApproverIds = array_map('intval', $validatedData['approval_responsible']);
                if (count($allowedApproverIds) !== count($selectedApproverIds)) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['approval_responsible' => __('app.invalid_approval_responsible_selection')]);
                }

                $validatedData['approval_responsible'] = array_values(array_unique($selectedApproverIds));
            }

            DB::beginTransaction();
            try {
                // Generate username (always lowercase + accents normalized)
                $lastNamePart = $this->normalizeUsernamePart($validatedData['lname'] ?? '');
                $firstNamePart = $this->normalizeUsernamePart($validatedData['fname'] ?? '');
                $username = trim($lastNamePart . '.' . $firstNamePart, '.');
                if ($username === '') {
                    $username = 'user';
                }

                // Ensure unique username
                $i = 1;
                $baseUsername = $username;
                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . $i;
                    $i++;
                }

                // Generate matricule
                $matricule = Matricule::where('company_id', $this->user->company_id)->first();
                if (!$matricule) {
                    $matricule = new Matricule();
                    $matricule->company_id = $this->user->company_id;
                    $matricule->counter = 1;
                }

                $company_prefix = $this->getThreeFirstLetters($company->name);
                do {
                    $company_matric = str_pad($matricule->counter, 5, "0", STR_PAD_LEFT);
                    $uid = $company_prefix . $company_matric;
                    $taken = User::where('company_id', $this->user->company_id)
                        ->where('uid', $uid)
                        ->where('is_deleted', 0)
                        ->exists();
                    if ($taken) {
                        $matricule->counter++;
                    }
                } while ($taken);

                // Create user
                $user = new User($validatedData);
                $user->username = $username;
                $user->uid = $uid;
                $user->company_id = $this->user->company_id;
                $user->employer_id = $this->user->employer_id;
                $user->temporary_log = 1;
                $user->ref = hash('sha256', $username . '-' . $user->company_id); // Add this line to generate ref

                // Set status based on company settings
                if ($company->temporary_profil == 1) {
                    $user->status = User::STATUS_AUTHORIZED;
                } elseif ($company->approbation_process == 1) {
                    $user->status = User::STATUS_PASSWORDCHANGE;
                } else {
                    $user->status = User::STATUS_TEMPORARY;
                }

                // Generate and set password
                $tempPassword = $this->generateSecurePassword();
                $user->password = Hash::make($tempPassword);
                $user->password_plain = $tempPassword;

                // userID when the creator has one, otherwise numeric id (read path supports both).
                $user->creator_id = $this->user->userID ?: $this->user->id;
                $user->approval_responsible = $validatedData['approval_responsible'] ?? null;
                if (!empty($validatedData['approval_responsible'])) {
                    // Keep backward compatibility with existing single-approver logic.
                    $user->authorizer = (int) $validatedData['approval_responsible'][0];
                }

                $user->save();

                // Update matricule counter
                $matricule->counter = $matricule->counter + 1;
                $matricule->save();

                // Assign Trainee role
                UsersRoles::create([
                    'user_id' => $user->id,
                    'role_id' => Role::where('name', 'Trainee')->first()->id
                ]);

                $email = $user->email ?: $user->email2;
                $password = $tempPassword;
                // Send notification emails if needed
                if ($company->approbation_process == 1) {
                    \App\Helper\MailHelper::send($email, new UserCreated($user, $password, $email), null, 'User created (approbation) - ' . $email);
                }

                if (!empty($validatedData['approval_responsible'])) {
                    $approverUsers = User::whereIn('id', $validatedData['approval_responsible'])
                        ->where('company_id', $this->user->company_id)
                        ->where('is_deleted', 0)
                        ->get();

                    foreach ($approverUsers as $approverUser) {
                        $approverEmail = $approverUser->email ?: $approverUser->email2;
                        if ($approverEmail) {
                            \App\Helper\MailHelper::send($approverEmail, new TemporaryApproval($user), null, 'Temporary approval - ' . $approverEmail);
                        }
                    }
                }

                DB::commit();

                // Gestion des redirections selon le bouton cliqué
                if ($request->has('submit_return') && $request->submit_return == 'submit-return') {
                    return redirect()->route('users.contractorcreate', app()->getLocale())
                        ->with('success', __('app.user_created_successfully'));
                }
                if ($request->has('submit_competency') && $request->submit_competency == 'submit-competency') {
                    return redirect()->route('competencyuser.create', [
                        'userID' => $user->id,
                        'locale' => app()->getLocale(),
                        'username' => $user->username
                    ])->with('success', __('app.user_created_successfully'));
                }

                return redirect()->route('users.employee-list', app()->getLocale())
                    ->with('success', __('app.user_created_successfully'));

                // // Action par défaut (simple save) - reste sur la même page
                // return redirect()->route('users.employee-list', app()->getLocale())
                //     ->with('success', __('app.user_created_successfully'));

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Contractor creation failed: ' . $e->getMessage());
                return redirect()->back()
                    ->withErrors(['error' => 'Contractor creation failed: ' . $e->getMessage()]);
            }
        }

        return view('management.users.contractor-create', [
            'companies' => $companies,
            'placeofbirths' => $placeofbirths,
            'subdepartments' => $subdepartments,
            'departments' => $departments,
            'employers' => $employers,
            'sections' => $sections,
            'works' => $works,
            'companies' => $companies,
            'portofregistrys' => $portofregistrys,
            'locations' => $locations,
            'teams' => $teams,
            'employeeCategories' => $employeeCategories,
            'jobs_family' => $jobs_family,
            'subjobs' => $subjobs,
            'rols' => $rols,
            'langues' => $langues,
            'company' => $company,
            'approvalResponsibles' => $approvalResponsibles
        ]);
    }

    /**
     * Remove accents from a string
     */
    private function removeAccents($string)
    {
        $a = ['À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'Ā', 'ā', 'Ă', 'ă', 'Ą', 'ą', 'Ć', 'ć', 'Ĉ', 'ĉ', 'Ċ', 'ċ', 'Č', 'č', 'Ď', 'ď', 'Đ', 'đ', 'Ē', 'ē', 'Ĕ', 'ĕ', 'Ė', 'ė', 'Ę', 'ę', 'Ě', 'ě', 'Ĝ', 'ĝ', 'Ğ', 'ğ', 'Ġ', 'ġ', 'Ģ', 'ģ', 'Ĥ', 'ĥ', 'Ħ', 'ħ', 'Ĩ', 'ĩ', 'Ī', 'ī', 'Ĭ', 'ĭ', 'Į', 'į', 'İ', 'ı', 'Ĳ', 'ĳ', 'Ĵ', 'ĵ', 'Ķ', 'ķ', 'Ĺ', 'ĺ', 'Ļ', 'ļ', 'Ľ', 'ľ', 'Ŀ', 'ŀ', 'Ł', 'ł', 'Ń', 'ń', 'Ņ', 'ņ', 'Ň', 'ň', 'ŉ', 'Ō', 'ō', 'Ŏ', 'ŏ', 'Ő', 'ő', 'Œ', 'œ', 'Ŕ', 'ŕ', 'Ŗ', 'ŗ', 'Ř', 'ř', 'Ś', 'ś', 'Ŝ', 'ŝ', 'Ş', 'ş', 'Š', 'š', 'Ţ', 'ţ', 'Ť', 'ť', 'Ŧ', 'ŧ', 'Ũ', 'ũ', 'Ū', 'ū', 'Ŭ', 'ŭ', 'Ů', 'ů', 'Ű', 'ű', 'Ų', 'ų', 'Ŵ', 'ŵ', 'Ŷ', 'ŷ', 'Ÿ', 'Ź', 'ź', 'Ż', 'ż', 'Ž', 'ž', 'ſ', 'ƒ', 'Ơ', 'ơ', 'Ư', 'ư', 'Ǎ', 'ǎ', 'Ǐ', 'ǐ', 'Ǒ', 'ǒ', 'Ǔ', 'ǔ', 'Ǖ', 'ǖ', 'Ǘ', 'ǘ', 'Ǚ', 'ǚ', 'Ǜ', 'ǜ', 'Ǻ', 'ǻ', 'Ǽ', 'ǽ', 'Ǿ', 'ǿ'];
        $b = ['A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o'];
        return str_replace($a, $b, $string);
    }

    /**
     * Normalize username fragment:
     * - lowercase (UTF-8)
     * - keep accents
     * - keep letters/digits, replace separators with underscores
     */
    private function normalizeUsernamePart(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = preg_replace('/[^\p{L}\p{N}]+/u', '_', $value);
        $value = trim((string) $value, '_');
        return $value;
    }

    /**
     * Affiche la page d'approbation d'un utilisateur
     */
    public function approve($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);
        
        $modelAuth = UsersRoles::where('user_id', $id)->first();
        $locations = Location::where('company_id', $this->user->company_id)->get();
        $subdepartments = Subdepartment::where('company_id', $this->user->company_id)->get();
        $departments = Department::where('company_id', $this->user->company_id)->get();
        $employers = Employer::all();
        $sections = Section::all();
        $portofregistrys = PortOfRegistry::all();
        $teams = Team::where('company_id', $this->user->company_id)->get();
        $works = Work::all();
        $companies = Company::all();


        $approvers = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users.company_id', $this->user->company_id)
            ->where(function ($query) {
                $query->where('users_roles.role_id', 1) // Super Trainer
                    ->orWhere('users_roles.role_id', 5); // Trainer
            })
            ->select('users.id', 'users.fname', 'users.lname')
            ->get()
            ->mapWithKeys(function ($user) {
                return [$user->id => $user->lname . ' ' . $user->fname];
            });

        return view('management.users.approve', [
            'user' => $user,
            'modelAuth' => $modelAuth,
            'locations' => $locations,
            'subdepartments' => $subdepartments,
            'departments' => $departments,
            'employers' => $employers,
            'sections' => $sections,
            'portofregistrys' => $portofregistrys,
            'teams' => $teams,
            'works' => $works,
            'companies' => $companies,
            'approvers' => $approvers
        ]);
    }

    public function contractorEdit($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        $locations = Location::where('company_id', $this->user->company_id)->get();
        $subdepartments = Subdepartment::where('company_id', $this->user->company_id)->get();
        $departments = Department::where('company_id', $this->user->company_id)->get();
        $employers = Employer::where('company_id', $user->company_id)->get();
        $sections = Section::where('company_id', $user->company_id)->get();
        $works = Work::where('company_id', $user->company_id)->get();
        $jobs_family = JobFamily::where('company_id', $this->user->company_id)->get();
        $subjobs = Subjob::where('company_id', $this->user->company_id)->get();
        $roles = Role::all();
        $companies = Company::all();
        $approvers = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users.company_id', $this->user->company_id)
            ->where(function ($query) {
                $query->where('users_roles.role_id', 1) // Super Trainer
                    ->orWhere('users_roles.role_id', 5); // Trainer
            })
            ->select('users.id', 'users.fname', 'users.lname')
            ->get()
            ->mapWithKeys(function ($user) {
                return [$user->id => $user->lname . ' ' . $user->fname];
            });

        return view('management.users.contractor-edit', compact('user', 'locations', 'subdepartments', 'departments', 'employers', 'sections', 'works', 'jobs_family','subjobs', 'roles', 'companies', 'approvers'));
    }

    /**
     * Update user information as a contractor
     *
     * @param Request $request
     * @param string $locale
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function contractorUpdate(Request $request, $locale, $id)
    {
        $user = User::findOrFail($id);
        $this->check_company($user);

        if ($request->input('dateofbirth') === '') {
            $request->merge(['dateofbirth' => null]);
        }
        if ($request->input('datestart') === '') {
            $request->merge(['datestart' => null]);
        }
        if ($request->input('datestop') === '') {
            $request->merge(['datestop' => null]);
        }

        $validatedData = $request->validate([
            'email' => 'nullable|email|max:64',
            'email2' => 'nullable|email|max:64',
            'lang' => 'nullable|string|max:2',
            'sex' => 'nullable|string|max:2',
            'dateofbirth' => 'nullable|date',
            'adress' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:64',
            'emergency_contact' => 'nullable|string|max:64',
            'emergency_phone_number' => 'nullable|string|max:64',
            'datestart' => 'nullable|date',
            'datestop' => 'nullable|date',
            'supervisor' => 'nullable|string|max:64',
            'location_id' => [
                'nullable',
                Rule::exists('locations', 'id')->where(
                    fn ($query) => $query->where('company_id', $user->company_id)
                ),
            ],
            'section_id' => [
                'nullable',
                Rule::exists('sections', 'id')->where(
                    fn ($query) => $query->where('company_id', $user->company_id)
                ),
            ],
            'work_id' => [
                'nullable',
                Rule::exists('works', 'id')->where(
                    fn ($query) => $query->where('company_id', $user->company_id)
                ),
            ],
            'authorizer' => 'nullable|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            $user->fill($validatedData);
            $user->save();

            $company = Company::find($this->user->company_id);
            if ($company && (int) $company->temporary_profil === 1 && !empty($validatedData['authorizer'])) {
                $approver = User::find($validatedData['authorizer']);
                if ($approver) {
                    $approverEmail = $approver->email ?: $approver->email2;
                    if ($approverEmail) {
                        \App\Helper\MailHelper::send(
                            $approverEmail,
                            new TemporaryApproval($user),
                            null,
                            'Temporary approval (update) - ' . $approverEmail
                        );
                    }
                }
            }

            DB::commit();
            return redirect()->route('users.index_temporary', $locale)
                ->with('success', __('users.update_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Contractor update failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', __('users.update_error') . ': ' . $e->getMessage());
        }
    }

    public function approved($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        DB::beginTransaction();
        try {
            // Update user status and validation info
            $user->status = User::STATUS_PASSWORDCHANGE;
            // Store userID when available, otherwise numeric id (read path supports both).
            $user->validator_id = $this->user->userID ?: $this->user->id;
            $user->validate_date = now()->format('Y-m-d');

            // Ensure user has a password_plain for notification
            if (!$user->password_plain) {
                $tempPassword = $this->generateSecurePassword();
                $user->password = Hash::make($tempPassword);
                $user->password_plain = $tempPassword;
            }

            $user->save();

            // Send notification email to user (similar to account creation)
            $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
            if ($recipients['to']) {
                try {
                    \App\Helper\MailHelper::send($recipients['to'], new UserCreated($user, $user->password_plain, $recipients['to']), $recipients['cc'], 'User approved - ' . \App\Helper\MailHelper::recipientToString($recipients['to']));
                } catch (\Exception $e) {
                    Log::error('Erreur envoi email pour utilisateur ' . $user->uid . ' lors de l\'approbation: ' . $e->getMessage());
                    // Continue even if email fails
                }
            }

            DB::commit();
            return redirect()->route('users.index_temporary', $locale)
                ->with('success', __('users.approval_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User approval failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', __('users.approval_error') . ': ' . $e->getMessage());
        }
    }

    public function refuse($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        DB::beginTransaction();
        try {
            // Mark user as deleted
            $user->is_deleted = 1;
            $user->save();

            DB::commit();
            return redirect()->route('users.index_temporary', $locale)
                ->with('success', __('users.refuse_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User refuse failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', __('users.refuse_error') . ': ' . $e->getMessage());
        }
    }

    public function authorize($locale, $id)
    {
        $user = User::findOrFail($id);

        $this->check_company($user);

        DB::beginTransaction();
        try {
            $user->status = User::STATUS_TEMPORARY;
            $user->authorizer = $this->user->id;
            $user->authorize_date = now()->format('Y-m-d');
            $user->save();

            DB::commit();
            return redirect()->route('users.index_temporary', $locale)
                ->with('success', __('users.authorize_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User authorization failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', __('users.authorize_error') . ': ' . $e->getMessage());
        }
    }

    public function bulkDeactivate(Request $request, $locale)
    {
        if ($this->isContractorResponsibleWithoutEmployer()) {
            return $this->redirectContractorWithoutEmployerToTm($locale);
        }

        $userIds = $request->input('user_ids');
        $users = User::whereIn('id', $userIds ?? [])->get();



        foreach ($users as $user) {
            $user->status = User::STATUS_INACTIVE;
            $user->save();
        }

        return redirect()->route('users.employee-list', $locale)
            ->with('success', __('app.users_deactivated'));
    }

    public function temporary_log($locale)
    {
        $query = User::select('users.*')
            ->leftJoin('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users_roles.role_id', '!=', 'Administrator')
            ->where('users.temporary_log', 1);

        $isAdmin  = $this->user->role_user->role_id == 7 ? true : false;
        $isContractor = $this->user->role_user->role_id == 6 ? true : false;
        if (!$isAdmin) {
            $query->where('company_id', $this->user->company_id);
        }

        if ($isContractor) {
            $query->where('employer_id', $this->user->employer_id);
        }

        $users = $query
            ->with(['authorize_by', 'validate_by', 'validate_by_id', 'creator'])
            ->orderBy('authorize_date', 'DESC')
            ->get();

        return view('management.users.temporary-log', [
            'users' => $users,
            'locale' => $locale
        ]);
    }

    public function contractor_inventory($locale, Request $request)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale)) {
            return $redirect;
        }

        $user = CompetencyUser::all();

        $competencyUsers_qb = CompetencyUser::with(['user', 'company', 'service', 'competency'])
            ->join('users', 'user_competencies.user_id', '=', 'users.id')
            ->leftJoin('employers', 'users.employer_id', '=', 'employers.id')
            ->select(
                'user_competencies.*',
                'users.fname',
                'users.lname',
                'employers.name as employer_name',
                'users.company_id'
            )
            ->where('users.company_id', $this->company->id);

        $this->scopeContractorEmployer($competencyUsers_qb, 'users.employer_id');

        if ($request->filled('company')) {
            $competencyUsers_qb->whereHas('company', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('company') . '%');
            });
        }

        if ($request->filled('last_name')) {
            $competencyUsers_qb->where('users.lname', 'like', '%' . $request->input('last_name') . '%');
        }

        if ($request->filled('first_name')) {
            $competencyUsers_qb->where('users.fname', 'like', '%' . $request->input('first_name') . '%');
        }

        if ($request->filled('training_service')) {
            $competencyUsers_qb->whereHas('service', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('training_service') . '%');
            });
        }

        if ($request->filled('competency')) {
            $competencyUsers_qb->whereHas('competency', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('competency') . '%');
            });
        }

        if ($request->filled('employer')) {
            $competencyUsers_qb->where('employers.name', 'like', '%' . $request->input('employer') . '%');
        }

        if ($request->filled('date')) {
            $dates = explode('|', $request->input('date'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $competencyUsers_qb->whereBetween('user_competencies.date', [$dates[0], $dates[1]]);
            }
        }

        if ($request->filled('validity') && in_array($request->input('validity'), ['valid', 'expired'], true)) {
            if ($request->input('validity') === 'valid') {
                $competencyUsers_qb->whereRaw(
                    "DATE_ADD(user_competencies.date, INTERVAL user_competencies.validity YEAR) > CURDATE()"
                );
            } else {
                $competencyUsers_qb->whereRaw(
                    "(user_competencies.date IS NULL OR DATE_ADD(user_competencies.date, INTERVAL user_competencies.validity YEAR) <= CURDATE())"
                );
            }
        }

        $certificate = $request->input('certificate');
        if ($certificate !== null && $certificate !== '' && in_array($certificate, ['1', '0'], true)) {
            if ($certificate === '1') {
                $competencyUsers_qb->whereNotNull('user_competencies.certification')
                    ->where('user_competencies.certification', '!=', '');
            } else {
                $competencyUsers_qb->where(function ($query) {
                    $query->whereNull('user_competencies.certification')
                        ->orWhere('user_competencies.certification', '');
                });
            }
        }

        $sortBy = $request->input('sort_by', 'last_name');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['company', 'last_name', 'first_name', 'training_service', 'competency', 'employer', 'date', 'validity', 'certificate'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'last_name';
        }

        match ($sortBy) {
            'company' => $competencyUsers_qb->orderBy(
                Company::select('name')->whereColumn('companies.id', 'users.company_id')->limit(1),
                $sortDir
            ),
            'last_name' => $competencyUsers_qb->orderBy('users.lname', $sortDir),
            'first_name' => $competencyUsers_qb->orderBy('users.fname', $sortDir),
            'training_service' => $competencyUsers_qb->orderBy(
                TrainingService::select('name')->whereColumn('training_services.id', 'user_competencies.service_id')->limit(1),
                $sortDir
            ),
            'competency' => $competencyUsers_qb->orderBy(
                Competency::select('name')->whereColumn('competency.id', 'user_competencies.competency_id')->limit(1),
                $sortDir
            ),
            'employer' => $competencyUsers_qb->orderBy('employers.name', $sortDir),
            'date' => $competencyUsers_qb->orderBy('user_competencies.date', $sortDir),
            'validity' => $competencyUsers_qb->orderBy('user_competencies.validity', $sortDir),
            'certificate' => $competencyUsers_qb->orderBy('user_competencies.certification', $sortDir),
            default => $competencyUsers_qb->orderBy('users.lname', $sortDir),
        };

        $competencyUsers = $competencyUsers_qb->paginate(25)->appends($request->query());

        return view('management.users.contractor-inventory', [
            '_user' => $user,
            'competencyUsers' => $competencyUsers
        ]);
    }

    public function import()
    {
        return view('management.users.import');
    }


    public function importHandle($locale, Request $request): RedirectResponse
    {
        $inserted = 0;
        $failure = 0;
        $updated = 0;

        if ($request->hasFile('users_file')) {

            $input = $request->input();
            $notify_users = $request->input('send_notifications') ? true : false;

            $model = [];
            $match = [];

            foreach ($input as $field => $value) {
                if (substr($field, -7, 7) === "_exists") {
                    if ($input[substr($field, 0, -7)] !== null) {
                        $model[substr($field, 0, -7)] = strtolower($input[substr($field, 0, -7)]);
                    }
                }
                if (substr($field, 0, 6) === "match_") {
                    $match[substr($field, 6)] = substr($field, 6);
                }
            }

            if (!isset($model['uid']) || trim((string) $model['uid']) === '') {
                return redirect()->route('users.import', $locale)->with(
                    'error',
                    __('users.users_import_matricule_required')
                );
            }

            $data = $this->convertToNamedArray($this->handleFileUpload($request), $model);

            [$inserted, $failure, $updated] = $this->handleUsersArray($data, $model, $match, $notify_users);
        }

        return redirect()->route('users.import', $locale)->with(
            'success',
            'Import completed. ' . $inserted . ' successfully imported. ' . $updated . ' successfully updated. ' . $failure . ' were not imported due to erros'
        );
    }


    private function handleUsersArray(array $data, array $model, array $match, $notify_users): array
    {
        $inserted = 0;
        $failure = 0;
        $updated = 0;

        foreach ($data as $d) {
            $user_exists = false;

            $user_data = [];

            foreach ($model as $field => $field_name) {
                if (array_key_exists($field, $d)) {
                    $value = trim($d[$field]);
                    
                    // Convertir les dates Excel (numéros de série) en format MySQL
                    if (in_array($field, ['dateofbirth', 'datestart', 'datestop', 'seniority_date']) && is_numeric($value) && $value > 0) {
                        try {
                            $dateTime = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                            
                            // Vérifier que la conversion a réussi et retourné un objet DateTime valide
                            if ($dateTime instanceof \DateTimeInterface) {
                                $value = $dateTime->format('Y-m-d');
                                \Log::info("Conversion date Excel: $field = $d[$field] → $value");
                            } else {
                                \Log::warning("Échec conversion date Excel pour $field: excelToDateTimeObject a retourné " . gettype($dateTime));
                            }
                        } catch (\Exception $e) {
                            \Log::warning("Échec conversion date Excel pour $field: " . $e->getMessage());
                        }
                    }
                    
                    $user_data[$field] = $value;
                }
            }

            $user = null;
            $hasValidMatch = false;

            foreach ($match as $m) {
                // Vérifier que la clé existe dans les données avant de l'utiliser
                if (!array_key_exists($m, $d) || empty(trim($d[$m]))) {
                    \Log::warning("Champ de correspondance '$m' manquant ou vide dans les données Excel");
                    continue;
                }
                
                $hasValidMatch = true;
                
                if (null === $user) {
                    $user = User::where('company_id', Auth::user()->company_id)->where($m, trim($d[$m]));
                } else {
                    $user = $user->where($m, trim($d[$m]));
                }
            }

            if (null !== $user && $hasValidMatch) {
                $user = $user->first();
                if ($user) {
                    \Log::info("Utilisateur existant trouvé pour mise à jour: {$user->uid} - {$user->fname} {$user->lname}");
                }
            }

            $user_exists = (null !== $user && $hasValidMatch);
            if (!$user_exists) {
                if ($this->addUser($user_data, $notify_users)) {
                    $inserted++;
                } else {
                    $failure++;
                }
            } else {
                if ($this->updateUser($user, $user_data, $notify_users)) {
                    $updated++;
                } else {
                    $failure++;
                }
            }
        }
        return [$inserted, $failure, $updated];
    }


    private function addUser(array $user_data, $notify_users)
    {

        $user = new User();

        $user->company_id = Auth::user()->company_id;

        $valid = true;
        $valid_emails = false;

        $user->lname = $user_data['lname'];
        $user->fname = $user_data['fname'];

        // Le matricule est obligatoire : aucune génération automatique à l'import
        if (!array_key_exists('uid', $user_data) || trim((string) $user_data['uid']) === '') {
            \Log::warning("Import refusé: matricule manquant pour {$user->fname} {$user->lname}");
            return false;
        }
        $user->uid = trim((string) $user_data['uid']);
        \Log::info("Matricule du fichier Excel utilisé: " . $user->uid . " pour {$user->fname} {$user->lname}");

        if (!array_key_exists('username', $user_data)) {
            $user->setUsername($user_data['lname'], $user_data['fname']);
        } else {
            $user->username = $this->generateUniqueUsernameForImport(trim((string) $user_data['username']), $user->company_id);
        }

        if (array_key_exists('corporate_e_mail', $user_data) && trim((string) $user_data['corporate_e_mail']) !== '') {
            $user->email = trim($user_data['corporate_e_mail']);
        }
        if (array_key_exists('personal_e_mail', $user_data) && trim((string) $user_data['personal_e_mail']) !== '') {
            $user->email2 = trim($user_data['personal_e_mail']);
        }
        if (empty($user->email) && empty($user->email2)) {
            return false;
        }

        if (array_key_exists('status', $user_data)) {
            $user->setStatus($user_data['status']);
        } else {
            $user->status = User::STATUS_INACTIVE;
        }

        if (array_key_exists('nas', $user_data)) {
            if (is_numeric(trim($user_data['nas']))) {
                $user->nas = str_pad(trim($user_data['nas']), 3, "0", STR_PAD_LEFT);
            }
        }

        if (array_key_exists('phone_number', $user_data)) {
            $user->phone_number = $user_data['phone_number'];
        }

        if (array_key_exists('person_id', $user_data)) {
            $user->person_id = $user_data['person_id'];
        }

        if (array_key_exists('sex', $user_data)) {
            $user->setSex($user_data['sex']);
        }

        if (array_key_exists('job_status', $user_data)) {
            \Log::info("Statut de travail du fichier Excel: '" . $user_data['job_status'] . "'");
            $user->setJobStatus($user_data['job_status']);
            \Log::info("Statut de travail après setJobStatus: " . ($user->job_status ?? 'NULL'));
        }

        if (array_key_exists('dateofbirth', $user_data)) {
            $user->setDate($user_data['dateofbirth'], 'dateofbirth');
        }

        if (array_key_exists('seniority_date', $user_data)) {
            $user->setDate($user_data['seniority_date'], 'seniority_date');
        }

        if (array_key_exists('lang', $user_data)) {
            $user->setLanguage($user_data['lang']);
        }

        if (array_key_exists('datestart', $user_data)) {
            $user->setDate($user_data['datestart'], 'datestart');
        }

        if (array_key_exists('datestop', $user_data)) {
            $user->setDate($user_data['datestop'], 'datestop');
        }

        if (array_key_exists('minority', $user_data)) {
            $user->setMinority($user_data['minority']);
        }

        if (array_key_exists('department_id', $user_data)) {
            $user->setField(Department::class, 'department_id', $user_data['department_id']);
        }

        if (array_key_exists('subdepartment_id', $user_data)) {
            $user->setField(Subdepartment::class, 'subdepartment_id', $user_data['subdepartment_id']);
        }

        if (array_key_exists('location_id', $user_data)) {
            $user->setField(Location::class, 'location_id', $user_data['location_id']);
        }

        if (array_key_exists('employer_id', $user_data)) {
            $user->setField(Employer::class, 'employer_id', $user_data['employer_id']);
        }

        if (array_key_exists('section_id', $user_data)) {
            $user->setField(Section::class, 'section_id', $user_data['section_id']);
        }

        if (array_key_exists('work_id', $user_data)) {
            $user->setField(Work::class, 'work_id', $user_data['work_id']);
        }

        if (array_key_exists('team_id', $user_data)) {
            \Log::info("Traitement équipe: '" . $user_data['team_id'] . "'");
            $user->setField(Team::class, 'team_id', $user_data['team_id']);
            \Log::info("Équipe après setField: " . ($user->team_id ?? 'NULL'));
        }

        if (array_key_exists('employe_category_id', $user_data)) {
            $user->setField(EmployeCategory::class, 'employe_category_id', $user_data['employe_category_id']);
        }

        if (array_key_exists('subjob_id', $user_data)) {
            $user->setField(Subjob::class, 'subjob_id', $user_data['subjob_id']);
        }

        if (array_key_exists('job_family_id', $user_data)) {
            $user->setField(JobFamily::class, 'job_family_id', $user_data['job_family_id']);
        }

        if (array_key_exists('place_of_birth_id', $user_data)) {
            $user->setField(PlaceOfBirth::class, 'place_of_birth_id', $user_data['place_of_birth_id']);
        }

        if (array_key_exists('port_attach_id', $user_data)) {
            $user->setField(PortOfRegistry::class, 'port_attach_id', $user_data['port_attach_id']);
        }

        if (array_key_exists('supervisor', $user_data)) {
            \Log::info("Traitement superviseur: '" . $user_data['supervisor'] . "'");
            $user->setSupervisorFromMatricules($user_data['supervisor']);
            \Log::info("Superviseur(s) assigné(s): " . ($user->supervisor ?? 'NULL'));
        }

        $user->ref = $this->generateUniqueRefForImport($user->username, $user->company_id);

        $user->generateRandomPassword();
        if (!$user->save()) return false;

        $role_id = 4;

        // Insérer l'entrée dans la table user_role
        UsersRoles::create([
            'user_id' => $user->id,  // ID de l'utilisateur nouvellement créé
            'role_id' => $role_id,  // Récupérer l'ID du rôle du formulaire
        ]);

        // choose email and send email here with password

        if ($notify_users && 3 === $user->status) {
            $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
            if ($recipients['to']) {
                \App\Helper\MailHelper::send(
                    $recipients['to'],
                    new UserCreated($user, $user->password_plain, $recipients['to']),
                    $recipients['cc'],
                    'User created (import) - ' . \App\Helper\MailHelper::recipientToString($recipients['to'])
                );
            }
        }

        return true;
    }

    private function generateUniqueUsernameForImport(string $baseUsername, int $companyId): string
    {
        $candidate = trim($baseUsername);
        if ($candidate === '') {
            $candidate = 'user';
        }

        $i = 0;
        while (
            User::where('company_id', $companyId)
                ->where('username', $candidate)
                ->exists()
        ) {
            $i++;
            $candidate = trim($baseUsername) !== '' ? trim($baseUsername) . $i : 'user' . $i;
        }

        return $candidate;
    }

    private function generateUniqueRefForImport(string $username, int $companyId): string
    {
        $attempt = 0;
        $ref = hash('sha256', $username . '-' . $companyId);

        while (User::where('ref', $ref)->exists()) {
            $attempt++;
            $ref = hash('sha256', $username . '-' . $companyId . '-' . $attempt);
        }

        return $ref;
    }

    private function updateUser(User $user, array $user_data, $notify_users)
    {
        $old_status = $user->status;

        $user->lname = $user_data['lname'];
        $user->fname = $user_data['fname'];

        if (!array_key_exists('uid', $user_data) || trim((string) $user_data['uid']) === '') {
            \Log::warning("Mise à jour refusée: matricule manquant pour l'utilisateur {$user->id}");
            return false;
        }
        $user->uid = trim((string) $user_data['uid']);

        if (!array_key_exists('username', $user_data)) {
            $user->setUsername($user_data['lname'], $user_data['fname']);
        } else {
            $user->username = $user_data['username'];
        }

        if (array_key_exists('corporate_e_mail', $user_data) && trim((string) $user_data['corporate_e_mail']) !== '') {
            $user->email = trim($user_data['corporate_e_mail']);
        }
        if (array_key_exists('personal_e_mail', $user_data) && trim((string) $user_data['personal_e_mail']) !== '') {
            $user->email2 = trim($user_data['personal_e_mail']);
        }
        if (empty($user->email) && empty($user->email2)) {
            return false;
        }

        if (array_key_exists('status', $user_data)) {
            $user->setStatus($user_data['status']);
            if ($old_status === 0 && $user->status === 3) {
                $user->generateRandomPassword();
            }
        } else {
            $user->status = User::STATUS_INACTIVE;
        }

        if (array_key_exists('nas', $user_data)) {
            if (is_numeric(trim($user_data['nas']))) {
                $user->nas = str_pad(trim($user_data['nas']), 3, "0", STR_PAD_LEFT);
            }
        }

        if (array_key_exists('phone_number', $user_data)) {
            $user->phone_number = $user_data['phone_number'];
        }

        if (array_key_exists('person_id', $user_data)) {
            $user->person_id = $user_data['person_id'];
        }

        if (array_key_exists('sex', $user_data)) {
            $user->setSex($user_data['sex']);
        }

        if (array_key_exists('job_status', $user_data)) {
            $user->setJobStatus($user_data['job_status']);
        }

        if (array_key_exists('dateofbirth', $user_data)) {
            $user->setDate($user_data['dateofbirth'], 'dateofbirth');
        }
        
        if (array_key_exists('seniority_date', $user_data)) {
            $user->setDate($user_data['seniority_date'], 'seniority_date');
        }

        if (array_key_exists('lang', $user_data)) {
            $user->setLanguage($user_data['lang']);
        }

        if (array_key_exists('datestart', $user_data)) {
            $user->setDate($user_data['datestart'], 'datestart');
        }

        if (array_key_exists('datestop', $user_data)) {
            $user->setDate($user_data['datestop'], 'datestop');
        }

        if (array_key_exists('minority', $user_data)) {
            $user->setMinority($user_data['minority']);
        }

        if (array_key_exists('department_id', $user_data)) {
            $user->setField(Department::class, 'department_id', $user_data['department_id']);
        }

        if (array_key_exists('subdepartment_id', $user_data)) {
            $user->setField(Subdepartment::class, 'subdepartment_id', $user_data['subdepartment_id']);
        }

        if (array_key_exists('location_id', $user_data)) {
            $user->setField(Location::class, 'location_id', $user_data['location_id']);
        }

        if (array_key_exists('employer_id', $user_data)) {
            $user->setField(Employer::class, 'employer_id', $user_data['employer_id']);
        }

        if (array_key_exists('section_id', $user_data)) {
            $user->setField(Section::class, 'section_id', $user_data['section_id']);
        }

        if (array_key_exists('work_id', $user_data)) {
            $user->setField(Work::class, 'work_id', $user_data['work_id']);
        }

        if (array_key_exists('team_id', $user_data)) {
            \Log::info("Traitement équipe (update): '" . $user_data['team_id'] . "'");
            $user->setField(Team::class, 'team_id', $user_data['team_id']);
            \Log::info("Équipe après setField (update): " . ($user->team_id ?? 'NULL'));
        }

        if (array_key_exists('employe_category_id', $user_data)) {
            $user->setField(EmployeCategory::class, 'employe_category_id', $user_data['employe_category_id']);
        }

        if (array_key_exists('subjob_id', $user_data)) {
            $user->setField(Subjob::class, 'subjob_id', $user_data['subjob_id']);
        }

        if (array_key_exists('job_family_id', $user_data)) {
            $user->setField(JobFamily::class, 'job_family_id', $user_data['job_family_id']);
        }

        if (array_key_exists('place_of_birth_id', $user_data)) {
            $user->setField(PlaceOfBirth::class, 'place_of_birth_id', $user_data['place_of_birth_id']);
        }

        if (array_key_exists('port_attach_id', $user_data)) {
            $user->setField(PortOfRegistry::class, 'port_attach_id', $user_data['port_attach_id']);
        }

        if (array_key_exists('supervisor', $user_data)) {
            \Log::info("Traitement superviseur (update): '" . $user_data['supervisor'] . "'");
            $user->setSupervisorFromMatricules($user_data['supervisor']);
            \Log::info("Superviseur(s) assigné(s) (update): " . ($user->supervisor ?? 'NULL'));
        }

        // Ne pas recalculer ref en mise à jour : il est unique et défini à la création.
        // Le recalculer pourrait provoquer un doublon si un autre user a le même username+company_id.

        if (!$user->update()) return false;

        if ($notify_users && 0 === $old_status && 3 === $user->status) {
            $recipients = \App\Helper\MailHelper::resolveUserRecipients($user);
            if ($recipients['to']) {
                \App\Helper\MailHelper::send(
                    $recipients['to'],
                    new UserCreated($user, $user->password_plain, $recipients['to']),
                    $recipients['cc'],
                    'User created (status change) - ' . \App\Helper\MailHelper::recipientToString($recipients['to'])
                );
            }
        }

        return true;
    }



    private function handleFileUpload(Request $request): array
    {
        $sheet_name = $request->input('worksheet');
        $extension =  $request->file('users_file')->clientExtension();
        $path = $request->file('users_file')->store('documents', 'public');
        $filePath = Storage::path("public/" . $path);

        if ($extension == 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        } elseif ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        }

        $reader->setReadDataOnly(true);
        
        // DÉBOGAGE : Charger d'abord le fichier pour voir les feuilles disponibles
        $datasheet = $reader->load($filePath);
        
        // Logger les informations de débogage
        \Log::info('=== DÉBOGAGE IMPORT EXCEL ===');
        \Log::info('Nom de feuille demandé: "' . $sheet_name . '"');
        \Log::info('Nombre de feuilles dans le fichier: ' . $datasheet->getSheetCount());
        
        $availableSheets = [];
        foreach ($datasheet->getAllSheets() as $s) {
            $availableSheets[] = $s->getTitle();
        }
        \Log::info('Feuilles disponibles: ' . json_encode($availableSheets));
        
        // Essayer de trouver la feuille demandée
        $sheet = null;
        
        if (!empty($sheet_name)) {
            $sheet = $datasheet->getSheetByName($sheet_name);
        }
        
        if ($sheet !== null) {
            \Log::info('✓ Feuille trouvée: "' . $sheet->getTitle() . '"');
        } else {
            \Log::warning('✗ Feuille "' . $sheet_name . '" non trouvée. Utilisation de la première feuille.');
            
            if ($datasheet->getSheetCount() > 0) {
                $sheet = $datasheet->getSheet(0);
                \Log::info('→ Utilisation de: "' . $sheet->getTitle() . '"');
            } else {
                \Log::error('Aucune feuille disponible dans le fichier Excel !');
                throw new \Exception('Le fichier Excel ne contient aucune feuille.');
            }
        }
        
        $data = $sheet->toArray();

        return $data;
    }


    private function convertToNamedArray(array $data, $model): array
    {
        $index = null;
        $keys = array_shift($data);
        $keys = array_map('strtolower', $keys);

        $new_keys = [];
        foreach ($keys as $k) {
            // if($k === "") continue;
            $new_keys[] = array_search($k, $model);
        }

        //to declare new set of array
        $named = [];
        // to loop the remaining array
        foreach ($data as $ln => $vals) {
            $vals = array_map('trim', $vals);
            $key = !is_null($index) ? $vals[$index] : $ln;
            $named[strtolower($key)] = array_combine($new_keys, $vals);
        }

        return $named;
    }

    /**
     * Génère un mot de passe temporaire sécurisé suivant la norme établie
     *
     * @return string
     */
    private function generateTemporaryPassword(): string
    {
        return $this->generateSecurePassword();
    }

    /**
     * Count active users in the current company.
     */
    public function countActiveUsers()
    {
        return User::where('company_id', $this->company->id)
            ->whereIn('users.status', User::STATUSES_ACTIVE)
            ->where('users.is_deleted', 0)
            ->count();
    }

    public function getMaxUsersLimit()
    {
        return $this->company->max_users ?? 0;
    }

    /**
     * countAllUsers
     */
    public function countAllUsers()
    {
        return User::where('company_id', $this->company->id)
            ->where(['>', 'status', 0])
            ->where('users.is_deleted', 0)
            ->count();
    }
    /**
     * ajax_search
     */
    public function ajax_search(Request $request)
    {
        $search = $request->search;
        $ids = $request->ids;

        $company_id = $this->company->id;
        $users_qb = User::select('id', 'lname', 'fname', 'uid', 'nas')
            ->where(function ($query) use ($search, $company_id,)
            {
                $query->where('company_id', $company_id)
                ->whereIn('status', [1, 3, -10, 0])->where('is_deleted', 0)
                ->where(function ($query) use ($search)
                {
                    $query->where('lname', 'LIKE', "%$search%")
                        ->orWhere('fname', 'LIKE', "%$search%")
                        ->orWhere('uid', 'LIKE', "%$search%")
                        ->orWhere('nas', 'LIKE', "%$search%")
                        ->orWhereRaw("CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')) LIKE ?", ["%{$search}%"])
                        ->orWhereRaw("CONCAT(COALESCE(fname, ''), ', ', COALESCE(lname, '')) LIKE ?", ["%{$search}%"])
                    ;
                });

                $ajax_search_param = session()->get('ajax_search_param', []);
                foreach ($ajax_search_param as $key => $val)
                {
                    $query = $query->where($key, '=', $val);
                }
            });
        if ($ids)
        {
            $users_qb = $users_qb->OrWhereIn('id', $ids);
        }
        $users = $users_qb->limit(50)->get();

        return response()->json(
            $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'text' => $user->fullnames
                ];
            })
        );
    }
    
    /**
     * ajax_search_param
     */
    public function ajax_search_param(Request $request)
    {
        $request_data = $request->all();
        
        $request_data_search = [];
        foreach ($request_data as $key => $val)
        {
            if (!in_array($key, ['_token', 'locale']))
            {
                $request_data_search[$key] = $val;
            }
        }
        session()->put('ajax_search_param', $request_data_search);

        return $request_data_search;
    }

    /**
     * Find duplicates
     */
    public function duplicate_find(Request $request, $locale, $id)
    {
        $dateofbirth = $request->input('dateofbirth', 0);

        $selected_user = User::find($id);

        if (!$selected_user)
        {
            $this->not_found();
        }
        $this->check_company($selected_user);

        $qb_duplicate_users = User::where('fname', $selected_user->fname)
            ->where('company_id', $this->company->id)
            ->where('lname', $selected_user->lname)
            ->where('is_deleted', 0)
            ->where('id', '!=', $selected_user->id);
        if ($dateofbirth)
        {
            $qb_duplicate_users = $qb_duplicate_users->where('dateofbirth', $selected_user->dateofbirth);
        }
        $duplicate_users = $qb_duplicate_users->paginate($this->setting->paginate);

        $data = [
            'selected_user' => $selected_user, 
            'duplicate_users' => $duplicate_users,
            'dateofbirth' => $dateofbirth
        ];
        
        $data['roles'] = Role::where('status', 1)->get();
        $data['langs'] = Langs::all();
        $data['minorities'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['status'] = [
            'inactive' => __('users.inactive'),
            'active'   => __('users.active'),
        ];
        $data['sexes'] = [0 => __('users.male'), 1 => __('users.female'), -1 => __('app.other')];

        return view('management.users.duplicate-find', $data);
    }

    /**
     * Export duplicate users to Excel file
     */
    public function duplicate_find_export(Request $request, $locale, $id)
    {
        $dateofbirth = $request->dateofbirth ?? 0;

        $selected_user = User::find($id);

        if (!$selected_user)
        {
            $this->not_found();
        }
        $this->check_company($selected_user);

        $qb_duplicate_users = User::where('fname', $selected_user->fname)
            ->where('company_id', $this->company->id)
            ->where('lname', $selected_user->lname)
            ->where('is_deleted', 0)
            ->where('id', '!=', $selected_user->id);
        if ($dateofbirth)
        {
            $qb_duplicate_users = $qb_duplicate_users->where('dateofbirth', $selected_user->dateofbirth);
        }
        $duplicate_users = $qb_duplicate_users->get();


        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $row = 1;
        $sheet->setCellValue('A' . $row, __('users.id_matricule_num'));
        $sheet->setCellValue('B' . $row, __('users.first_name'));
        $sheet->setCellValue('C' . $row, __('users.last_name'));
        $sheet->setCellValue('D' . $row, __('users.username'));
        $sheet->setCellValue('E' . $row, __('users.date_of_birth'));
        $sheet->setCellValue('F' . $row, __('users.place_of_birth'));
        $sheet->setCellValue('G' . $row, __('users.person_id'));
        $sheet->setCellValue('H' . $row, __('users.role'));
        $sheet->setCellValue('I' . $row, __('users.corporate_e_mail'));
        $sheet->setCellValue('J' . $row, __('users.personal_e_mail'));
        $sheet->setCellValue('K' . $row, __('users.lang'));
        $sheet->setCellValue('L' . $row, __('users.sex'));
        $sheet->setCellValue('M' . $row, __('users.start_date'));
        $sheet->setCellValue('N' . $row, __('users.stop_date'));
        $sheet->setCellValue('O' . $row, __('users.visible_minority'));
        $sheet->setCellValue('P' . $row, __('users.status'));
        $sheet->setCellValue('Q' . $row, __('users.last_login'));
        
        $row = 2;
        foreach ($duplicate_users as $duplicate_user) 
        {
            $sheet->setCellValue('A' . $row, $duplicate_user->uid);
            $sheet->setCellValue('B' . $row, $duplicate_user->fname ?? '');
            $sheet->setCellValue('C' . $row, $duplicate_user->lname ?? '');
            $sheet->setCellValue('D' . $row, $duplicate_user->username ?? '');
            $sheet->setCellValue('E' . $row, $duplicate_user->dateofbirth ?? '');
            $sheet->setCellValue('F' . $row, optional($duplicate_user->place_of_birth)->name);
            $sheet->setCellValue('G' . $row, $duplicate_user->person_id ?? '');
            $sheet->setCellValue('H' . $row, optional($duplicate_user->role_user?->role)->name ?? '');
            $sheet->setCellValue('I' . $row, $duplicate_user->email ?? '');
            $sheet->setCellValue('J' . $row, $duplicate_user->email2 ?? '');
            $sheet->setCellValue('K' . $row, $duplicate_user->lang ?? '');
            $sheet->setCellValue('L' . $row, $duplicate_user->sex ?? '');
            $sheet->setCellValue('M' . $row, $duplicate_user->datestart ?? '');
            $sheet->setCellValue('N' . $row, $duplicate_user->datestop ?? '');
            $sheet->setCellValue('O' . $row, $duplicate_user->minority == 1 ? 'Yes' : 'No');
            $sheet->setCellValue('P' . $row, in_array($duplicate_user->status, [1, 3]) ? 'Active' : 'Inactive');
            $sheet->setCellValue('Q' . $row, $duplicate_user->last_login_at ?? '');

            $row++;
        }

        // Auto size columns
        foreach (range('A', 'Q') as $col) 
        {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Auto filter first line
        $sheet->setAutoFilter('A1:Q1');

        // Create Excel file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'duplicate_users_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }

    /**
     * Handle duplicates
     */
    public function duplicate_handle(Request $request, $locale, $id1, $id2)
    {
        $user1 = User::find($id1);
        if (!$user1)
        {
            $this->not_found();
        }
        $this->check_company($user1);

        $user2 = User::find($id2);
        if (!$user2)
        {
            $this->not_found();
        }
        $this->check_company($user2);

        $trainings_user1 = [];
        foreach ($user1->assigned_training as $assigned_training)
        {
            if ($assigned_training->training->name)
            {
                $trainings_user1[$assigned_training->training_id] = $assigned_training->training;
            }
        }
        foreach ($user1->user_trainings as $user_training)
        {
            if ($user_training->training->name)
            {
                $trainings_user1[$user_training->training_id] = $user_training->training;
            }
        }

        $trainings_user2 = [];
        foreach ($user2->assigned_training as $assigned_training)
        {
            if ($assigned_training->training->name)
            {
                $trainings_user2[$assigned_training->training_id] = $assigned_training->training;
            }
        }
        foreach ($user2->user_trainings as $user_training)
        {
            if ($user_training->training->name)
            {
                $trainings_user2[$user_training->training_id] = $user_training->training;
            }
        }

        $competency_user1 = CompetencyUser::where('user_id', $user1->id)->get();
        $competencies_user1 = [];
        foreach ($competency_user1 as $competency_user)
        {
            if ($competency_user->competency->name)
            {
                $competencies_user1[$competency_user->id] = $competency_user;
            }
        }

        $competency_user2 = CompetencyUser::where('user_id', $user2->id)->get();
        $competencies_user2 = [];
        foreach ($competency_user2 as $competency_user)
        {
            if ($competency_user->competency->name)
            {
                $competencies_user2[$competency_user->id] = $competency_user;
            }
        }
        
        $data = [
            'user1' => $user1, 
            'user2' => $user2,
            'users' => [1 => $user1, 2 => $user2],
            'trainings_user1' => $trainings_user1,
            'trainings_user2' => $trainings_user2,
            'competencies_user1' => $competencies_user1,
            'competencies_user2' => $competencies_user2
        ];

        return view('management.users.duplicate-handle', $data);
    }

    /**
     * Handle duplicates store
     */
    public function duplicate_handle_store(Request $request)
    {
        $id1 = $request->input('id1', 0);
        $user1 = User::find($id1);
        if (!$user1)
        {
            $this->not_found();
        }
        $this->check_company($user1);

        $id2 = $request->input('id2', 0);
        $user2 = User::find($id2);
        if (!$user2)
        {
            $this->not_found();
        }
        $this->check_company($user2);

        $type = $request->input('type');
        if ($type == '1to2')
        {
            $src_user = $user1;
            $dst_user = $user2;
        }
        else if ($type == '2to1')
        {
            $src_user = $user2;
            $dst_user = $user1;
        }

        $action = $request->input('action');
        if ($action == 'copy_personnal')
        {
            $data = collect($src_user->getAttributes())
                ->except(['id', 'uid', 'ref', 'created_at', 'updated_at'])
                ->toArray();
            $dst_user->fill($data);
            $dst_user->save();

            $role_user = $dst_user->role_user;
            $role_user->role_id = $src_user->role_user->role_id;
            $role_user->save();
        }
        if ($action == 'move_training')
        {
            $user_trainings = UserTraining::where('user_id', $src_user->id)->get();
            foreach ($user_trainings as $user_training) 
            {
                $user_trainings_dst = UserTraining::where('user_id', $dst_user->id)
                    ->where('training_id', $user_training->training_id)
                    ->get();
                $this->move_object_training($user_training, $user_trainings_dst, $dst_user, true);
            }

            $assigned_trainings = AssignedTraining::where('user_id', $src_user->id)->get();
            foreach ($assigned_trainings as $assigned_training) 
            {
                $assigned_trainings_dst = AssignedTraining::where('user_id', $dst_user->id)
                    ->where('training_id', $assigned_training->training_id)
                    ->get();
                $this->move_object_training($assigned_training, $assigned_trainings_dst, $dst_user, false);
            }
        }
        if ($action == 'move_competency')
        {
            $competencies_user = CompetencyUser::where('user_id', $src_user->id)->get();
            foreach ($competencies_user as $competency_user)
            {
                $competencies_user_dst = CompetencyUser::where('user_id', $dst_user->id)
                    ->where('competency_id', $competency_user->competency_id)
                    ->get();
                if (!count($competencies_user_dst))
                {
                    $competency_user->user_id = $dst_user->id;
                    $competency_user->save();
                }
                else 
                {
                    foreach ($competencies_user_dst as $competency_user_dst)
                    {
                        if ($competency_user_dst->date > $competency_user->date)
                        {
                            $competency_user->delete();
                        }
                        else 
                        {
                            $competency_user_dst->delete();
                            $competency_user->user_id = $dst_user->id;
                            $competency_user->save();
                        }
                    }
                }            
            }
        }
        
        if (in_array($action, ['copy_personnal', 'move_training', 'move_competency'], true) && isset($src_user, $dst_user)) {
            LogService::logDuplicateUserMerge($src_user, $dst_user, $action, Auth::id());
        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * Handle attest/cert date
     */
    public function get_result_date($object_training, $is_user_training = true)
    {
        $date = null;

        if ($is_user_training)
        {
            $user_training = $object_training;
            if ($user_training->attestation && $user_training->attest_date)
            {
                $date = $user_training->attest_date;
            }

            if ($user_training->certification && $user_training->cert_date)
            {
                $date = $user_training->cert_date;
            }
        }
        else 
        {
            $assigned_training = $object_training;
            if (/*$assigned_training->training->result == 1 && */$assigned_training->attest_date)
            {
                $date = $assigned_training->attest_date;
            }

            if (/*$assigned_training->training->result == 2 && */$assigned_training->cert_date)
            {
                $date = $assigned_training->cert_date;
            }
        }

        return $date;
    }

    /**
     * Hande move object training
     */
    public function move_object_training($object_training, $object_trainings_dst, $dst_user, $is_user_training = true)
    {
        if (!count($object_trainings_dst))
        {
            $object_training->user_id = $dst_user->id;
            $object_training->save();
        }
        else 
        {
            $result_date = $this->get_result_date($object_training, $is_user_training);
            if ($result_date)
            {
                foreach ($object_trainings_dst as $object_training_dst)
                {
                    $result_date_dst = $this->get_result_date($object_training_dst, $is_user_training);
                    if ($result_date_dst)
                    {
                        if ($result_date_dst > $result_date)
                        {
                            $object_training->delete();
                        }
                        else
                        {
                            $object_training_dst->delete();
                            $object_training->user_id = $dst_user->id;
                            $object_training->save();
                        }
                    }
                    else 
                    {
                        $object_training_dst->delete();
                        $object_training->user_id = $dst_user->id;
                        $object_training->save();
                    }
                }
            }
            else 
            {
                foreach ($object_trainings_dst as $object_training_dst)
                {
                    $object_training->delete();
                }
            }
        }
    }
    public function cancelApiNomadis()
    {
        DB::table('nomadis_staging')->delete();
 
        return redirect()->route('users.index', ['locale' => app()->getLocale(), 'is_temporary' => 0]);
    }
 
    // -------------------------------------------------------------------------
    // Main entry point
    //   GET  → preview (stage users, render review blade)
    //   POST → confirm (save selected users, redirect with flash)
    // -------------------------------------------------------------------------
 
    public function importApiNomadis(Request $request)
    {
        if ($request->isMethod('post')) {
            // L'enregistrement lit nomadis_staging (rempli à l'aperçu) : inutile de rappeler l'API.
            // --- SAVE PHASE ---
            [$created, $updated] = $this->parseUsers(
                save:     true,
                userList: $request->input('users', [])
            );
 
            return redirect()
                ->route('users.index', ['locale' => app()->getLocale(), 'is_temporary' => 0])
                ->with('success', __(':created users have been created and :updated have been updated.', [
                    'created' => $created,
                    'updated' => $updated,
                ]));
        }
 
        // --- PREVIEW PHASE ---
        // Récupération des utilisateurs depuis l'API Nomadis
        set_time_limit(300);
        try {
            $users = json_decode(Company::sendNomadisAPIrequestUsersGet([]), true);
        } catch (\Throwable $e) {
            Log::error('Import Nomadis échoué', ['error' => $e->getMessage()]);
            return redirect()
                ->route('users.index', ['locale' => app()->getLocale(), 'is_temporary' => 0])
                ->with('error', $e->getMessage());
        }

        // L'API doit renvoyer une liste de profils ; un objet (ex. {"message": ...}) n'est pas exploitable.
        if (!is_array($users) || (!empty($users) && !array_is_list($users))) {
            Log::error('Import Nomadis : format inattendu', ['payload' => mb_substr(json_encode($users), 0, 500)]);
            return redirect()
                ->route('users.index', ['locale' => app()->getLocale(), 'is_temporary' => 0])
                ->with('error', 'API Nomadis : format de réponse inattendu.');
        }

        $this->stageUsers($users);
 
        [$created, $updated, $toBeCreated, $toBeUpdated] = $this->parseUsers(save: false);
 
        return view('management.users.import-nomadis-review', compact(
            'created',
            'updated',
            'toBeCreated',   // array of ['matriculeID', 'fname', 'lname']
            'toBeUpdated',
        ));
    }
 
    // -------------------------------------------------------------------------
    // Clear and repopulate nomadis_staging from the API payload.
    // Skips users whose EndDate is in the past.
    // Returns the count of staged rows.
    // -------------------------------------------------------------------------
 
    private function stageUsers(array $users): int
    {
        DB::table('nomadis_staging')->delete();
 
        $count = 0;
 
        foreach ($users as $u) {
            // Skip expired users
            if (array_key_exists('EndDate', $u)) {
                $endDate = new \DateTime($u['EndDate']);
                $today   = new \DateTime(date('Y-m-d'));
                $diff    = $endDate->diff($today);
 
                // Skip if end date is in the past (diff->days > 0 and not inverted means past)
                if ($diff->days > 0 && !$diff->invert) {
                    continue;
                }
            }
 
            $email     = null;
            $email2    = null;
            $birthdate = null;
 
            if (array_key_exists('BirthDate', $u)) {
                $birthdate = explode('T', $u['BirthDate'])[0];
            }
 
            if (array_key_exists('Emails', $u)) {
                foreach ($u['Emails'] as $e) {
                    if ($e['EmailType'] === 'Work') {
                        $email = $e['EmailAddress'];
                    }
                    if ($e['EmailType'] === 'Personal') {
                        $email2 = $e['EmailAddress'];
                    }
                }
            }
 
            DB::table('nomadis_staging')->insert([
                'matricule_id' => $u['Key'],
                'fname'       => $u['FirstName'],
                'lname'       => $u['LastName'],
                'email'       => $email,
                'email2'      => $email2,
                'birthdate'   => $birthdate,
            ]);
 
            $count++;
        }
 
        return $count;
    }
 
    // -------------------------------------------------------------------------
    // Read staging table, create or update local users.
    //
    // Returns [$created, $updated, $toBeCreated, $toBeUpdated]
    // where $toBeCreated / $toBeUpdated are arrays of user-row arrays,
    // ready for the Blade view to render as checkboxes.
    // -------------------------------------------------------------------------
 
    private function parseUsers(bool $save, array $userList = []): array
    {
        $created     = 0;
        $updated     = 0;
        $toBeCreated = [];
        $toBeUpdated = [];
 
        $query = DB::table('nomadis_staging');
 
        if (!empty($userList)) {
            $query->whereIn('matricule_id', $userList);
        }
 
        $stagedUsers = $query->get();
 
        foreach ($stagedUsers as $u) {
            $u = (array) $u; // Cast stdClass to array for uniform access
 
            $userExists = User::where('company_id', Auth::user()->company_id)
                              ->where('uid', trim($u['matricule_id']))
                              ->where('is_deleted', 0)
                              ->first();
 
            if (!$userExists) {
                if ($this->nomadisCreateUser($save, $u)) {
                    $toBeCreated[] = $u;
                    $created++;
                }
            } else {
                if ($this->nomadisUpdateUser($save, $u, $userExists)) {
                    $toBeUpdated[] = $u;
                    $updated++;
                }
            }
 
            if ($save) {
                DB::table('nomadis_staging')
                    ->where('id', $u['id'])
                    ->delete();
            }
        }
 
        // Final sweep — clean up anything left if saving
        if ($save) {
            DB::table('nomadis_staging')->delete();
        }
 
        return [$created, $updated, $toBeCreated, $toBeUpdated];
    }
 
    // -------------------------------------------------------------------------
    // Build and optionally persist a new User from a staging row.
    // Returns TRUE when the user is valid (preview) or saved (save).
    // -------------------------------------------------------------------------
 
    private function nomadisCreateUser(bool $save, array $u): bool
    {
        $user = new User();
        $user->uid = $u['matricule_id'];
        $user->fname = $u['fname'];
        $user->lname = $u['lname'];
        $user->email = $u['email'];
        $user->email2 = $u['email2'];
        $user->setDate($u['birthdate'], 'dateofbirth');
        $user->setStatus(1);
        $user->company_id = Auth::user()->company_id;
        $user->username = $user->generateUsername($u['fname'], $u['lname']);
        
        // $noEmail = empty($u['email']) && empty($u['email2']);
        // if ($noEmail) {
        //     $user->scenario = User::SCENARIO_OLD_USER;
        // }
            
        if ($save) {
            $user->generateRandomPassword();
            $user->ref = $this->generateUniqueRefForImport($user->username, $user->company_id);
            if ($user->save()) {
                $role_id = 4;

                // Insérer l'entrée dans la table user_role
                UsersRoles::create([
                    'user_id' => $user->id,  // ID de l'utilisateur nouvellement créé
                    'role_id' => $role_id,  // Récupérer l'ID du rôle du formulaire
                ]);
 
                return true;
            }
 
            // Log validation errors instead of dumping them
            // logger()->error('Nomadis create user failed', ['errors' => $user->errors]);
            return false;
        }
 
        return true;
    }
 
    // -------------------------------------------------------------------------
    // Update an existing User from a staging row if any field changed.
    // Preview mode: returns TRUE when at least one field differs (dirty).
    // Save mode:    returns TRUE only when the record was actually persisted.
    // -------------------------------------------------------------------------
 
    private function nomadisUpdateUser(bool $save, array $u, User $user): bool
    {
        $dirty = false;
 
        if ($user->fname !== trim($u['fname'])) {
            $user->fname = $u['fname'];
            $dirty = true;
        }
        if ($user->lname !== trim($u['lname'])) {
            $user->lname = $u['lname'];
            $dirty = true;
        }
        if ($user->email !== trim($u['email'])) {
            $user->email = $u['email'];
            $dirty = true;
        }
        if ($user->email2 !== trim($u['email2'])) {
            $user->email2 = $u['email2'];
            $dirty = true;
        }
        if ($user->dateofbirth !== $u['birthdate']) {
            $user->setDate($u['birthdate'], 'dateofbirth');
            $dirty = true;
        }
 
        // if (empty($user->email) && empty($user->email2)) {
        //     $user->setScenario(User::SCENARIO_OLD_USER);
        // }
 
        if ($save && $dirty) {
            if ($user->save()) {
                return true;
            }
 
            // logger()->error('Nomadis update user failed', ['errors' => $user->errors]);
            return false;
        }
 
        // Preview: report whether the record would change
        return $dirty;
    }


    /**
     * Rôle choisi dans le formulaire (pas le rôle encore en base).
     * Obligatoire pour exiger l'employeur quand on passe de trainee à contracteur responsable.
     */
    private function submittedRoleRequiresEmployer(Request $request): bool
    {
        if (!$request->has('role_id')) {
            return false;
        }

        return (int) $request->input('role_id') === Role::CONTRACTOR_RESPONSIBLE_ROLE_ID;
    }

    private function assertEmployerWhenContractorRole(Request $request): void
    {
        if (!$this->submittedRoleRequiresEmployer($request)) {
            return;
        }

        if ($this->resolvedEmployerIdFromRequest($request) === null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'employer_id' => __('users.employer_required_for_contractor_responsible'),
            ]);
        }
    }

    private function resolvedEmployerIdFromRequest(Request $request): ?int
    {
        if (!$request->has('employer_id')) {
            return null;
        }

        $raw = $request->input('employer_id');

        if ($raw === null || $raw === '' || $raw === '0') {
            return null;
        }

        return (int) $raw;
    }

    private function normalizeEmployerIdInput(Request $request): void
    {
        if (!$request->has('employer_id')) {
            return;
        }

        $raw = $request->input('employer_id');
        if ($raw === '' || $raw === '0') {
            $request->merge(['employer_id' => null]);
        }
    }

    private function userFormValidationRules(Request $request, ?User $user = null): array
    {
        $isContractorResponsible = fn () => $this->submittedRoleRequiresEmployer($request);

        return [
            'uid' => 'nullable|string|max:64',
            'fname' => 'nullable|string|max:60',
            'lname' => 'nullable|string|max:60',
            'username' => 'nullable|string|max:64',
            'password' => 'nullable|string|max:64',
            'name' => 'nullable|string|max:255',
            'person_id' => 'nullable|string|max:255',
            'remember_token' => 'nullable|string|max:100',
            'role_id' => 'nullable|exists:roles,id',
            'lang' => 'nullable|string|max:2',
            'email' => 'nullable|string|email|max:64',
            'email2' => 'nullable|string|email|max:64',
            'company_id' => 'nullable|string|max:64',
            'department_id' => 'nullable|string|max:64',
            'datestart' => 'nullable|string|max:64',
            'datestop' => 'nullable|string|max:64',
            'work_id' => 'nullable|string|max:64',
            'nas' => 'nullable|string|max:64',
            'sex' => 'nullable|string|max:64',
            'minority' => 'nullable|string|max:64',
            'subdepartment_id' => 'nullable|string|max:64',
            'employer_id' => [
                Rule::requiredIf($isContractorResponsible),
                'nullable',
                Rule::when(
                    fn () => $this->resolvedEmployerIdFromRequest($request) !== null,
                    ['exists:employers,id']
                ),
            ],
            'status' => 'required|string|max:64',
            'location_id' => 'nullable|string|max:64',
            'job_status' => 'nullable|string|max:64',
            'section_id' => 'nullable|string|max:64',
            'dateofbirth' => 'nullable|string|max:64',
            'seniority_date' => 'nullable|string|max:64',
            'employe_category_id' => 'nullable|string|max:64',
            'place_of_birth_id' => 'nullable|string|max:64',
            'port_attach_id' => 'nullable|string|max:64',
            'adress' => 'nullable|string|max:64',
            'phone_number' => 'nullable|string|max:64',
            'emergency_contact' => 'nullable|string|max:64',
            'emergency_phone_number' => 'nullable|string|max:64',
            'iscontractor' => 'nullable|boolean',
            'cross_id' => 'nullable|integer',
            'is_deleted' => 'nullable|boolean',
            'failed_logins' => 'nullable|integer',
            'security_answer' => 'nullable|string|max:255',
            'is_lockout_resp' => 'nullable|string|max:255',
            'is_adminreq' => 'nullable|string|max:255',
            'is_procedure_resp' => 'nullable|string|max:255',
            'team_id' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'supervisor' => 'nullable',
            'job_family_id' => 'nullable|string|max:64',
            'subjob_id' => 'nullable|string|max:64',
        ];
    }

    private function userFormValidationMessages(): array
    {
        return [
            'employer_id.required' => __('users.employer_required_for_contractor_responsible'),
            'employer_id.exists' => __('users.employer_required_for_contractor_responsible'),
        ];
    }
}
