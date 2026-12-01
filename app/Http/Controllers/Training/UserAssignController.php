<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TMController;
use App\Models\Category;
use App\Models\CompetencyUser;
use App\Models\Form;
use App\Models\JobTrainingGroup;
use App\Models\UserTrainingJob;
use App\Models\Department;
use App\Models\Employer;
use App\Models\Group;
use App\Models\Location;
use App\Models\Subdepartment;
use App\Models\Training;
use App\Models\Role;
use App\Models\TrainingGroup;
use App\Models\User;
use App\Models\UserTraining;
use App\Models\Section;
use App\Models\Team;
use App\Models\EmployeCategory;
use App\Models\PlaceOfBirth;
use App\Models\Langs;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAssignController extends Controller
{
    /**
     * users
     */
    public function users(Request $request, $locale)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale)) {
            return $redirect;
        }

        $data = array();

        /*
        $users = DB::table('users')
                    ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                    ->whereIn('users_roles.role_id', [4])
                    ->where('users.status', '=', 1)
                    ->where('users.company_id', $this->company->id)
                    ->select(['users.*'])
                    ->orderBy('users.fname', 'asc')
                    ->orderBy('users.lname', 'asc')
                    ->orderBy('users.id', 'asc')
                    ->get();
        */

        $request_data = $request->all();
        $this->request_data = $request_data;
        $parameters = $request_data;
        $parameters['locale'] = $locale;
        $parameters['department_id'] = $parameters['department_id'] ?? '';
        $parameters['user_status'] = $parameters['user_status'] ?? '';

        $paginate = $this->setting->paginate;
        $users_qb = User::where('company_id', $this->company->id)
                         ->where('is_deleted', 0)
                         ->whereIn('status', [0, 1, 2, 3, -10]);
        $this->scopeContractorEmployer($users_qb, 'employer_id');
        $this->set_qb('uid', 'users.uid', 'like', $users_qb);
        $this->set_qb('nas', 'users.nas', 'like', $users_qb);
        $this->set_qb('fname', 'users.fname', 'like', $users_qb);
        $this->set_qb('lname', 'users.lname', 'like', $users_qb);
        $this->set_qb('username', 'users.username', 'like', $users_qb);
        $this->set_qb('department_id', 'users.department_id', '=', $users_qb);
        $this->set_qb('user_status', 'users.status', '=', $users_qb);

        // Tri par colonne
        $sortable_columns = ['uid', 'nas', 'fname', 'lname', 'username', 'status'];
        $sort_by = $request->get('sort_by', 'fname');
        $sort_dir = $request->get('sort_dir', 'asc');
        if (!in_array($sort_by, $sortable_columns)) $sort_by = 'fname';
        if (!in_array($sort_dir, ['asc', 'desc'])) $sort_dir = 'asc';
        
        $users = $users_qb->orderBy($sort_by, $sort_dir)->paginate($paginate);

        $data['sort_by'] = $sort_by;
        $data['sort_dir'] = $sort_dir;

        

        $data['users'] = $users;
        $data['user_status'] = [0 => __('users.inactive'), 1 => __('users.active')];
        $data['departments'] = Department::where('company_id', $this->company->id)->get();
        $data['parameters'] = $parameters;


        return view('training.user-assign.users', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($request->route('locale'))) {
            return $redirect;
        }

        $data = array();

        $id = $request->id;
        $user = User::with(['user_forms.form'])->find($id);
        if ($user)
        {
            $this->check_company($user);

            $is_contractor_responsible = optional($this->user->role_user)->role_id == Role::CONTRACTOR_RESPONSIBLE_ROLE_ID;

            $data["user"] = $user;
            $data['is_contractor_responsible'] = $is_contractor_responsible;

            $categories = Category::where('id', '<=', 9)
                            ->where('id', '!=', 8)
                            ->orderBy('id', 'ASC')
                            ->get();
            foreach ($categories as $category)
            {
                if ($category->id <= 6)
                {
                    $data['user_trainings_' . $category->id] = [];
                }
            }
            $data["categories"] = $categories;
            foreach ($user->user_trainings as $user_training)
            {
                if ($user_training->training->platform_id != 2)
                {
                    if ($is_contractor_responsible && !(int) $user_training->training->contractor_assign) {
                        continue;
                    }

                    $user_training->training->duration = $this->minute_to_time($user_training->training->duration_th + $user_training->training->duration_pr); // #conversion-time (sec_to_time)
                    $data['user_trainings_' . $user_training->training->category_id][] = $user_training;
                }
            }

            $data['user_forms_7'] = [];
            $data['user_forms_9'] = [];
            foreach ($user->user_forms as $user_form)
            {
                if ($is_contractor_responsible && !(int) $user_form->form->contractor_assign) {
                    continue;
                }

                // Exclure les formulaires de rencontre complétés de l'affichage
                if ($user_form->form->is_meeting == 1 && $user_form->completed == 1) {
                    continue;
                }
                
                // Exclure les formulaires de superviseur qui sont des brouillons (sauvegardés mais non soumis)
                // Garder les formulaires vierges (answers NULL ou vide) et les formulaires complétés
                if ($user_form->form->is_supervisor == 1 && $user_form->completed == 0) {
                    $has_answers = !empty($user_form->answers) && 
                                   $user_form->answers !== '' && 
                                   $user_form->answers !== 'a:0:{}';
                    // Exclure uniquement si le formulaire a des réponses (brouillon)
                    if ($has_answers) {
                        continue;
                    }
                }
                
                if ($user_form->form->category_id == 7)
                {
                    $data['user_forms_7'][] = $user_form;
                }
                if ($user_form->form->category_id == 9)
                {
                    $data['user_forms_9'][] = $user_form;
                }
            }
            $data['user_reports'] = $user->user_reports;

            $data['visible_contractor_category_ids'] = [];
            if ($is_contractor_responsible) {
                $data['visible_contractor_category_ids'] = array_values(array_unique(array_merge(
                    Training::where('company_id', $this->company->id)
                        ->where('contractor_assign', 1)
                        ->where('active', 1)
                        ->where('is_archived', 0)
                        ->distinct()
                        ->pluck('category_id')
                        ->map(fn ($categoryId) => (int) $categoryId)
                        ->all(),
                    Form::where('company_id', $this->company->id)
                        ->where('contractor_assign', 1)
                        ->where('is_archived', 0)
                        ->distinct()
                        ->pluck('category_id')
                        ->map(fn ($categoryId) => (int) $categoryId)
                        ->all()
                )));
            }

            $data['is_assign'] = true;

            $tmController = new TMController($request);
            $data = $tmController->set_result('itinerary_job', [], $data, $id);
            $result_job_training_groups = $data['result_job_training_groups'] ?? [];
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
            $data['result_users'] = [$user->id => $user];
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-assign.view', $data);
    }

    /**
     * Page de maintenance temporaire de l'assignation par groupe.
     */
    public function maintenance(Request $request)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($request->route('locale'))) {
            return $redirect;
        }

        return view('training.user-assign.maintenance');
    }

    /**
     * groups
     */
    public function groups(Request $request)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($request->route('locale'))) {
            return $redirect;
        }

        return redirect()->route('assign-groups.maintenance', [
            'locale' => $request->route('locale'),
        ]);

        // Code d'assignation conservé sous ce retour, le temps de la maintenance.
        $data = array();

        // Récupérer toutes les catégories pour les dropdowns (exclure category_id = 8)
        $categories = Category::where('id', '<=', 9)
            ->where('id', '!=', 8)
            ->orderBy('id', 'ASC')
            ->get();

        // Récupérer tous les départements avec le nombre d'utilisateurs
        $departments = Department::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function($department) {
                $userCount = User::where('company_id', $this->company->id)
                    ->where('department_id', $department->id)
                    ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                    ->count();
                $department->user_count = $userCount;
                return $department;
            });

        // Récupérer tous les groupes d'utilisateurs avec le nombre d'utilisateurs
        $groups = Group::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function($group) {
                $userCount = $group->users()
                    ->where('company_id', $this->company->id)
                    ->whereIn('status', User::STATUSES_ACTIVE)
                    ->where('is_deleted', 0)
                    ->count();
                $group->user_count = $userCount;
                return $group;
            });

        // Récupérer tous les employeurs avec le nombre d'utilisateurs
        $employers = Employer::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function($employer) {
                $userCount = User::where('company_id', $this->company->id)
                    ->where('employer_id', $employer->id)
                    ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                    ->count();
                $employer->user_count = $userCount;
                return $employer;
            });

        // Récupérer tous les sous-départements
        $subdepartments = Subdepartment::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();

        // Récupérer tous les jobs (postes)
        $jobs = Work::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();

        // Récupérer toutes les localisations
        $locations = Location::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();



        // Récupérer toutes les sections
        $sections = Section::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();

        // Récupérer toutes les équipes
        $teams = Team::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();

        // Récupérer toutes les catégories d'employés
        $employeeCategories = EmployeCategory::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();

        // Récupérer tous les lieux de naissance
        $birthPlaces = PlaceOfBirth::where('company_id', $this->company->id)
            ->orderBy('name', 'ASC')
            ->get();

        // Récupérer toutes les minorités (temporairement désactivé - modèle non trouvé)
        $minorities = collect(); // Minority::where('company_id', $this->company->id)->orWhereNull('company_id')->orderBy('name', 'ASC')->get();

        // Définir les langues disponibles (codes de langue statiques)
        $languages = collect([
            (object) ['id' => 'fr', 'name' => 'Français'],
            (object) ['id' => 'en', 'name' => 'English'],
            (object) ['id' => 'pt', 'name' => 'Português'],
            (object) ['id' => 'es', 'name' => 'Español'],
        ]);

        // Récupérer le nombre total de formations
        $totalTrainings = Training::where('company_id', $this->company->id)
            ->where('active', 1)
            ->where('is_archived', 0)
            // ->where('disable', 0)
            ->count();

        // Récupérer tous les groupes de formations
        $trainingGroups = TrainingGroup::where('company_id', $this->company->id)
            ->visibleToUser($this->user)
            ->orderBy('name', 'ASC')
            ->get();

        // Gérer les filtres si présents
        $filtered = false;
        $filters = [];
        
        if ($request->has('depVal') || $request->has('grVal') || $request->has('empVal')) {
            $filtered = true;
            $filters = [
                'depVal' => $request->get('depVal', ''),
                'grVal' => $request->get('grVal', ''),
                'empVal' => $request->get('empVal', '')
            ];
        }

        $data['categories'] = $categories;
        $data['departments'] = $departments;
        $data['groups'] = $groups;
        $data['employers'] = $employers;
        $data['subdepartments'] = $subdepartments;
        $data['locations'] = $locations;
        $data['sections'] = $sections;
        $data['teams'] = $teams;
        $data['employeeCategories'] = $employeeCategories;
        $data['birthPlaces'] = $birthPlaces;
        $data['minorities'] = $minorities;
        $data['languages'] = $languages;
        $data['jobs'] = $jobs;
        $data['trainingGroups'] = $trainingGroups;
        $data['totalTrainings'] = $totalTrainings;
        $data['filtered'] = $filtered;
        $data['filters'] = $filters;

        return view('training.user-assign.groups', $data);
    }

    /**
     * store - Traiter l'assignation des formations
     */
    public function store(Request $request, $locale)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale)) {
            return $redirect;
        }

        $data = $request->all();
        
        // Récupérer les valeurs des filtres
        $depVal = $request->get('depVal');
        $grVal = $request->get('grVal');
        $empVal = $request->get('empVal');
        
        // Récupérer les formations sélectionnées
        $selectedTrainings = $request->get('selected_trainings', []);
        
        if (empty($selectedTrainings)) {
            return redirect()->back()->with('error', __('app.no_trainings_selected'));
        }

        // Déterminer le type d'assignation et récupérer les utilisateurs
        $users = collect();
        
        if ($depVal) {
            // Assigner par département
            $users = User::where('company_id', $this->company->id)
                ->where('department_id', $depVal)
                ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                ->get();
        } elseif ($grVal) {
            // Assigner par groupe d'utilisateurs
            $group = Group::find($grVal);
            if ($group) {
                $users = $group->users()->where('company_id', $this->company->id)->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)->get();
            }
        } elseif ($empVal) {
            // Assigner par employeur
            $users = User::where('company_id', $this->company->id)
                ->where('employer_id', $empVal)
                ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                ->get();
        } else {
            // Assigner par filtres avancés
            $query = User::where('company_id', $this->company->id)->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0);
            
            if ($request->get('filterDepartment')) {
                $query->where('department_id', $request->get('filterDepartment'));
            }
            if ($request->get('filterSubdepartment')) {
                $query->where('subdepartment_id', $request->get('filterSubdepartment'));
            }
            if ($request->get('filterLocation')) {
                $query->where('location_id', $request->get('filterLocation'));
            }
            if ($request->get('filterEmployer')) {
                $query->where('employer_id', $request->get('filterEmployer'));
            }
            
            $users = $query->get();
        }

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', __('app.no_users_found'));
        }

        // Récupérer les formations
        $trainings = Training::whereIn('id', $selectedTrainings)
            ->where('company_id', $this->company->id)
            ->where('active', 1)
            // ->where('disable', 0)
            ->get();

        if ($trainings->isEmpty()) {
            return redirect()->back()->with('error', __('app.no_valid_trainings'));
        }

        // Assigner les formations aux utilisateurs
        $assignedCount = 0;
        $startDate = now()->format('Y-m-d');
        
        foreach ($users as $user) {
            foreach ($trainings as $training) {
                // Vérifier si la formation n'est pas déjà assignée
                $existingAssignment = UserTraining::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('status', '!=', 'Completed')
                    ->first();
                
                if (!$existingAssignment) {
                    // Créer l'assignation
                    $userTraining = new UserTraining();
                    $userTraining->user_id = $user->id;
                    $userTraining->training_id = $training->id;
                    $userTraining->start_date = $startDate;
                    $userTraining->status = 'Assigned';
                    $userTraining->save();
                    
                    $assignedCount++;
                }
            }
        }

        LogService::logTrainingAssignmentGroup($users, $trainings);

        return redirect()->back()->with('success', __('app.trainings_assigned_successfully', ['count' => $assignedCount]));
    }

    /**
     * getTrainings - Récupérer les formations disponibles selon les critères
     */
    public function getTrainings(Request $request, $locale)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale)) {
            return $redirect;
        }

        $type = $request->get('type'); // department, group, employer, filters
        $value = $request->get('value');
        
        $trainings = Training::where('company_id', $this->company->id)
            ->where('active', 1)
            ->where('is_archived', 0)
            // ->where('disable', 0)
            ->with(['category', 'platform'])
            ->orderBy('name', 'ASC');
        
        // Filtrer selon le type
        switch ($type) {
            case 'department':
                if ($value) {
                    $trainings->where('department_id', $value);
                }
                break;
                
            case 'employer':
                // Pour l'employeur, on peut filtrer par utilisateurs de cet employeur
                if ($value) {
                    $userIds = User::where('company_id', $this->company->id)
                        ->where('employer_id', $value)
                        ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                        ->pluck('id');
                    
                    // Récupérer les formations assignées à ces utilisateurs
                    $assignedTrainingIds = UserTraining::whereIn('user_id', $userIds)
                        ->pluck('training_id');
                    
                    // Exclure les formations déjà assignées
                    $trainings->whereNotIn('id', $assignedTrainingIds);
                }
                break;
                
            case 'group':
                if ($value) {
                    $group = Group::find($value);
                    if ($group) {
                        $userIds = $group->users()
                            ->where('company_id', $this->company->id)
                            ->whereIn('status', User::STATUSES_ACTIVE)
                            ->where('is_deleted', 0)
                            ->pluck('users.id');
                        
                        // Récupérer les formations assignées à ces utilisateurs
                        $assignedTrainingIds = UserTraining::whereIn('user_id', $userIds)
                            ->pluck('training_id');
                        
                        // Exclure les formations déjà assignées
                        $trainings->whereNotIn('id', $assignedTrainingIds);
                    }
                }
                break;
                
            case 'filters':
                // Pour les filtres avancés, on peut appliquer plusieurs critères
                $departmentId = $request->get('department');
                $subdepartmentId = $request->get('subdepartment');
                $locationId = $request->get('location');
                $employerId = $request->get('employer');
                
                if ($departmentId) {
                    $trainings->where('department_id', $departmentId);
                }
                if ($subdepartmentId) {
                    $trainings->where('subdepartment_id', $subdepartmentId);
                }
                if ($locationId) {
                    $trainings->where('location_id', $locationId);
                }
                if ($employerId) {
                    // Filtrer par employeur via les utilisateurs
                    $userIds = User::where('company_id', $this->company->id)
                        ->where('employer_id', $employerId)
                        ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                        ->pluck('id');
                    
                    $assignedTrainingIds = UserTraining::whereIn('user_id', $userIds)
                        ->pluck('training_id');
                    
                    $trainings->whereNotIn('id', $assignedTrainingIds);
                }
                break;
        }
        
        $trainings = $trainings->get();
        
        return response()->json([
            'success' => true,
            'trainings' => $trainings->map(function($training) {
                return [
                    'id' => $training->id,
                    'name' => $training->name,
                    'category' => $training->category ? $training->category->new_name : '',
                    'duration' => $this->minute_to_time($training->duration_pr + $training->duration_th), // #conversion-time (sec_to_time)
                    'status' => $training->active ? __('app.active') : __('app.inactive')
                ];
            })
        ]);
    }

    /**
     * getUserCount - Calculer le nombre d'utilisateurs selon les filtres
     */
    public function getUserCount(Request $request, $locale)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($locale)) {
            return $redirect;
        }

        $query = User::where('company_id', $this->company->id)
            ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0);
        
        // Appliquer tous les filtres
        if ($request->get('department')) {
            $query->where('department_id', $request->get('department'));
        }
        
        if ($request->get('subdepartment')) {
            $query->where('subdepartment_id', $request->get('subdepartment'));
        }
        
        if ($request->get('employer')) {
            $query->where('employer_id', $request->get('employer'));
        }
        
        if ($request->get('position')) {
            $query->where('work_id', $request->get('position'));
        }
        
        if ($request->get('location')) {
            $query->where('location_id', $request->get('location'));
        }
        
        if ($request->get('section')) {
            $query->where('section_id', $request->get('section'));
        }
        
        if ($request->get('team')) {
            $query->where('team_id', $request->get('team'));
        }
        
        if ($request->get('employee_category')) {
            $query->where('employe_category_id', $request->get('employee_category'));
        }
        
        if ($request->get('birth_place')) {
            $query->where('place_of_birth_id', $request->get('birth_place'));
        }
        
        if ($request->get('minority') !== null && $request->get('minority') !== '') {
            $query->where('minority', $request->get('minority'));
        }
        
        if ($request->get('gender') !== null && $request->get('gender') !== '') {
            $query->where('sex', $request->get('gender'));
        }
        
        if ($request->get('language')) {
            $query->where('lang', $request->get('language'));
        }
        
        if ($request->get('work_status') !== null && $request->get('work_status') !== '') {
            $query->where('job_status', $request->get('work_status'));
        }
        
        $userCount = $query->count();
        
        return response()->json([
            'success' => true,
            'user_count' => $userCount
        ]);
    }
}
