<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\User\TrackRecordController;
use App\Jobs\FriendlyReminderEmailJob;
use App\Jobs\FriendlyReminderToCompleteMailJob;
use App\Jobs\GroupTrainingEmailJob;
use App\Jobs\SendEmailJob;
use App\Jobs\TrainingEmailJob;
use App\Jobs\TrainingNotificationEmailJob;
use App\Mail\AssignTrainingEmail;
use App\Mail\ApsmTrainingEmail;
use App\Mail\FriendlyReminderMail;
use App\Mail\ReAssignTrainingEmail;
use App\Models\Activity;
use App\Models\AssignedTraining;
use App\Models\Category;
use App\Models\Department;
use App\Models\EmployeCategory;
use App\Models\Employer;
use App\Models\Form;
use App\Models\Report;
use App\Models\JobTrainingGroup;
use App\Models\TrackRecord;
use App\Models\TrackRecordAnswer;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingGroup;
use App\Models\TrainingSelection;
use App\Models\User;
use App\Models\UserForm;
use App\Models\UserTraining;
use App\Models\UserTrainingModule;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Instructor;
use App\Models\Supervisor;
use App\Models\LiveReading;
use App\Models\Location;
use App\Models\Section;
use App\Models\Subdepartment;
use App\Models\Team;
use App\Models\TrainingCategory;
use App\Models\TrainingModule;
use App\Models\Work;
use App\Models\PlaceOfBirth;
use App\Models\Langs;
use App\Models\Platform;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Symfony\Component\Mailer\Test\Constraint\EmailIsQueued;
use App\Models\Group;
use App\Models\UserTrainingJob;
use App\Services\LogService;
use Illuminate\Support\Facades\Auth;
use App\Models\UserTrainingQueue;
use App\Models\RList;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

class UserTrainingController extends Controller
{
    /**
     * create
     */
    public function create(Request $request)
    {
        $data = array();

        $user_id = $request->user_id;
        $category_id = $request->category_id;
        $platform_id = $request->platform_id;
        $platform_id = $platform_id ?? ($category_id == 1 ? 1: false);
        $user = User::find($user_id);
        $category = Category::find($category_id);
        if ($user && $category)
        {
            $contractor_assign = [0, 1];
            if ($this->user->role_user->role->id == 6)
            {
                $contractor_assign = [1];
            }
            $this->check_company($user);
            $data["user"] = $user;
            $data["category"] = $category;
            $trainings = Training::select('training.*')
                            ->leftJoin('user_training', function ($join) use ($user_id) {
                                $join->on('user_training.training_id', '=', 'training.id')
                                     ->where('user_training.user_id', '=', $user_id);
                            })
                            ->whereNull('user_training.id')
                            ->where('training.category_id', $category->id)
                            ->where('training.company_id', $this->company->id)
                            ->where('training.is_archived', 0)
                            ->where('training.active', 1)
                            ->where('training.paid', 0)
                            // ->where('training.disable', 0)
                            ->where('training.platform_id', ($platform_id ? '=' : '!='), ($platform_id ? : -1))
                            ->whereIn('training.contractor_assign', $contractor_assign)
                            ->orderBy('training.name', 'ASC')
                            ->get();
            $data["trainings"] = $trainings;
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create', $data);
    }

    /**
     * create_group
     */
    public function create_group(Request $request)
    {
        $data = array();

        $user_id = $request->user_id;
        $category_id = $request->category_id;

        $user = User::find($user_id);
        $category = Category::find($category_id);
        if ($user && $category)
        {
            $this->check_company($user);
            $data["user"] = $user;
            $data["category"] = $category;
            $training_groups = TrainingGroup::where('company_id', $this->company->id)
                            ->visibleToUser($this->user)
                            ->orderBy('name', 'ASC')
                            ->get();
            $data["type_list"] = $training_groups;
            $data["create_title"] = "assign_training_group_to_user";
            $data["create_add_title"] = "add_training_group";
            $data["create_select_title"] = "training_group";
            $data["type"] = "training_group";
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-other', $data);
    }

    /**
     * create_job_itinerary
     */
    public function create_job_itinerary(Request $request)
    {
        $data = array();

        $user_id = $request->user_id;
        $category_id = $request->category_id;

        $user = User::find($user_id);
        $category = Category::find($category_id);
        if ($user && $category)
        {
            $this->check_company($user);
            $data["user"] = $user;
            $data["category"] = $category;
            $job_itineraries = JobTrainingGroup::where('company_id', $this->company->id)
                            ->visibleToUser($this->user)
                            ->orderBy('name', 'ASC')
                            ->get();
            $data["type_list"] = $job_itineraries;
            $data["create_title"] = "assign_job_itinerary_to_user";
            $data["create_add_title"] = "add_job_itinerary";
            $data["create_select_title"] = "job_itinerary";
            $data["type"] = "job_itinerary";
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-other', $data);
    }

    /**
     * create_department
     */
    public function create_department(Request $request)
    {
        if ($this->user->role_user->role->id == 6) {
            return redirect()->route('assign-users.view', [app()->getLocale(), $request->user_id])->with('error', __('app.unauthorized_access'));
        }

        $data = array();

        $user_id = $request->user_id;
        $category_id = $request->category_id;

        $user = User::find($user_id);
        $category = Category::find($category_id);
        if ($user && $category)
        {
            $this->check_company($user);
            $data["user"] = $user;
            $data["category"] = $category;
            $departments = Department::where('company_id', $this->company->id)
                            ->orderBy('name', 'ASC')
                            ->get();
            $data["type_list"] = $departments;
            $data["create_title"] = "assign_department_trainings_to_user";
            $data["create_add_title"] = "add_department_trainings";
            $data["create_select_title"] = "department";
            $data["type"] = "department";
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-other', $data);
    }

    /**
     * create_department_group - Assigner des formations en groupe aux utilisateurs d'un département
     */
    public function create_department_group(Request $request)
    {
        $data = array();

        $department_id = $request->department_id;
        $category_id = $request->category_id;

        $department = Department::find($department_id);
        $category = Category::find($category_id);

        if ($department && $category)
        {
            // Vérifier que le département appartient à la compagnie
            if ($department->company_id && $department->company_id != $this->company->id) {
                $this->not_found();
            }

            // Récupérer tous les utilisateurs du département
            $users = User::where('company_id', $this->company->id)
                ->where('department_id', $department_id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
                ->orderBy('fname', 'ASC')
                ->orderBy('lname', 'ASC')
                ->get();

            // Récupérer les formations disponibles pour cette catégorie
            $trainings = Training::select('training.*')
                ->where('training.category_id', $category->id)
                ->where('training.company_id', $this->company->id)
                ->where('training.is_archived', 0)
                ->where('training.active', 1)
                ->where('training.paid', 0)
                // ->where('training.disable', 0)
                ->orderBy('training.name', 'ASC')
                ->get();

            $data["department"] = $department;
            $data["category"] = $category;
            $data["users"] = $users;
            $data["trainings"] = $trainings;
            $data["user_count"] = $users->count();
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-department-group', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {

        $validation = [
            'start_date' => 'required'
        ];
        $request->validate($validation);

        $user_id = $request->user_id;
        $training_id = $request->training_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $user = User::find($user_id);
        if ($user)
        {
            $this->check_company($user);

            $trainings = Training::whereIn('id', $training_id)
                ->where('is_archived', 0)
                ->where('active', 1)
                ->get();

            $trainer = Trainer::where('company_id', $this->company->id)
                            ->where('user_id', $user->id)
                            ->first();
            $survey = Training::where('company_id', $this->company->id)
                            ->where('category_id', 5)
                            ->where('is_archived', 0)
                            ->where('active', 1)
                            ->first();

            $user_training_ids = [];
            $queued_count = 0;
            $is_future = $this->isFutureAssignmentDate($start_date);

            foreach ($trainings as $training)
            {
                if ($is_future) {
                    if ($this->enqueueAssignment($user, $training, $start_date, $end_date, 1)) {
                        $queued_count++;
                        LogService::logTrainingAssignment($user, $training);
                    }
                    continue;
                }

                list($user_training, $assigned_training) = $this->store_template($training, $user, $start_date, $end_date, $trainer);

                if ($survey)
                {
                    /*
                    list($user_survey, $assigned_survey) = $this->store_template($survey, $user, $start_date, $end_date, $trainer);
                    $user_training->survey_id = $user_survey->id;
                    $user_training->save();
                    $assigned_training->survey_id = $user_survey->id;
                    $assigned_training->save();
                    */
                }
                $user_training_ids[] = $user_training->id;

                LogService::logTrainingAssignment($user, $training);

                // send email to user for new training assignation on queue
                if (!$user->isInactive()) {
                    dispatch(new TrainingEmailJob('new_training', $user, $training, null));
                } else {
                    $user->flashInactiveNotificationSkipped();
                }
            }

            if ($is_future) {
                $message = $queued_count
                    ? __('app.trainings_queued_for_future_date')
                    : __('app.nothing_reassigned');
                return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', $message);
            }
        }
        else
        {
            $this->not_found();
        }
        if($trainings[0]->category_id == 3){
            return redirect()->route('user-training.view', [$locale, $user_training_ids[0]])->with('success', __('message.successfully_registered'));
        }
        return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * store_other
     */
    public function store_other(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required'
        ];
        $request->validate($validation);

        $type = $request->type;
        $user_id = $request->user_id;
        $line_id = $request->line_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $user = User::find($user_id);
        if ($user)
        {
            $this->check_company($user);

            $is_contractor_responsible = $this->user->role_user->role->id == 6;
            if ($is_contractor_responsible && $type == 'department') {
                return redirect()->route('assign-users.view', [$locale, $user_id])->with('error', __('app.unauthorized_access'));
            }

            $trainings = [];
            $data_user_training = [];
            if ($type == 'training_group')
            {
                $training_group = TrainingGroup::where('id', $line_id)
                    ->where('company_id', $this->company->id)
                    ->when($is_contractor_responsible, fn ($q) => $q->where('contractor_assign', 1))
                    ->first();
                if (!$training_group) {
                    return redirect()->route('assign-users.view', [$locale, $user_id])->with('error', __('app.unauthorized_access'));
                }
                $trainings = $training_group->trainings;
                $data_user_training['training_group_id'] = $training_group->id;

            }
            if ($type == 'job_itinerary')
            {
                $job_itinerary = JobTrainingGroup::where('id', $line_id)
                    ->where('company_id', $this->company->id)
                    ->when($is_contractor_responsible, fn ($q) => $q->where('contractor_assign', 1))
                    ->first();
                if (!$job_itinerary) {
                    return redirect()->route('assign-users.view', [$locale, $user_id])->with('error', __('app.unauthorized_access'));
                }
                $trainings = $job_itinerary->trainings;
                $data_user_training['job_training_group_id'] = $job_itinerary->id;

                if (!$this->isFutureAssignmentDate($start_date)) {
                    $user_training_job = UserTrainingJob::where('user_id', $user->id)
                        ->where('job_training_group_id', $job_itinerary->id)
                        ->first();
                    if (!$user_training_job)
                    {
                        $user_training_job = new UserTrainingJob();
                        $user_training_job->user_id = $user->id;
                        $user_training_job->company_id = $this->company->id;
                        $user_training_job->job_training_group_id = $job_itinerary->id;
                        $user_training_job->date = $start_date;
                        $user_training_job->save();
                    }
                }
            }
            if ($type == 'department')
            {
                $department = Department::find($line_id);
                $trainings = $department->trainings;
            }

            $trainer = Trainer::where('company_id', $this->company->id)
                            ->where('user_id', $user->id)
                            ->first();

            $contractor_assign = [0, 1];
            if ($this->user->role_user->role->id == 6)
            {
                $contractor_assign = [1];
            }
            // Sondages déjà assignés dans ce lot (survey_id => UserTraining) : un sondage n'est créé qu'une fois
            $survey_cache = [];
            $is_future = $this->isFutureAssignmentDate($start_date);
            $queued_count = 0;

            foreach ($trainings as $training)
            {
                $user_trainings = UserTraining::select('id')->where('user_id', $user->id)->where('training_id', $training->id)->get();
                if (!count($user_trainings))
                {
                    if ($type == 'job_itinerary' && $training->platform_id == 2)
                    {
                        continue;
                    }

                    if ($is_future) {
                        if ($this->enqueueAssignment($user, $training, $start_date, $end_date, 1, $data_user_training)) {
                            $queued_count++;
                        }
                        continue;
                    }

                    list($user_training, $assigned_training) = $this->store_template($training, $user, $start_date, $end_date, $trainer, $data_user_training);
                    $this->assign_planned_survey($training, $user_training, $assigned_training, $user, $start_date, $end_date, $trainer, $survey_cache, $contractor_assign);
                }
            }

            LogService::logTrainingAssignmentGroup($user, $trainings);

            if ($is_future) {
                $message = $queued_count
                    ? __('app.trainings_queued_for_future_date')
                    : __('app.nothing_reassigned');
                return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', $message);
            }

            if (!$user->isInactive()) {
                dispatch(new GroupTrainingEmailJob('new_training', $user, $type));
            } else {
                $user->flashInactiveNotificationSkipped();
            }
        }
        else
        {
            $this->not_found();
        }
        return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * store_department_group - Assigner des formations en groupe aux utilisateurs d'un département
     */
    public function store_department_group(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'department_id' => 'required',
            'category_id' => 'required',
            'training_id' => 'required|array'
        ];
        $request->validate($validation);

        $department_id = $request->department_id;
        $category_id = $request->category_id;
        $training_ids = $request->training_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $department = Department::find($department_id);
        $category = Category::find($category_id);

        if (!$department || !$category) {
            return redirect()->back()->with('error', __('app.invalid_department_or_category'));
        }

        // Vérifier que le département appartient à la compagnie
        if ($department->company_id && $department->company_id != $this->company->id) {
            return redirect()->back()->with('error', __('app.unauthorized_department'));
        }

        // Récupérer tous les utilisateurs du département
        $users = User::where('company_id', $this->company->id)
            ->where('department_id', $department_id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->get();

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', __('app.no_users_in_department'));
        }

        // Récupérer les formations sélectionnées
        $trainings = Training::whereIn('id', $training_ids)
            ->where('category_id', $category_id)
            ->where('company_id', $this->company->id)
            ->where('is_archived', 0)
            ->where('active', 1)
            // ->where('disable', 0)
            ->get();

        if ($trainings->isEmpty()) {
            return redirect()->back()->with('error', __('app.no_valid_trainings'));
        }

        $assigned_count = 0;
        $skipped_count = 0;
        $is_future = $this->isFutureAssignmentDate($start_date);

        foreach ($users as $user) {
            // Sondages déjà assignés à cet utilisateur dans ce lot (survey_id => UserTraining)
            $survey_cache = [];
            foreach ($trainings as $training) {
                // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                $existing_assignment = UserTraining::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('attestation', '!=', 1)
                    ->where('certification', '!=', 1)
                    ->first();

                if (!$existing_assignment) {
                    if ($is_future) {
                        if ($this->enqueueAssignment($user, $training, $start_date, $end_date, 2)) {
                            $assigned_count++;
                        } else {
                            $skipped_count++;
                        }
                        continue;
                    }

                    // Récupérer le trainer pour cet utilisateur
                    $trainer = Trainer::where('company_id', $this->company->id)
                        ->where('user_id', $user->id)
                        ->first();

                    // Assigner la formation
                    list($user_training, $assigned_training) = $this->store_template($training, $user, $start_date, $end_date, $trainer);

                    // Sondage personnel : seulement s'il est prévu sur la formation, une fois par utilisateur
                    $this->assign_planned_survey($training, $user_training, $assigned_training, $user, $start_date, $end_date, $trainer, $survey_cache);

                    $assigned_count++;

                    // Envoyer l'email de notification
                    if (!$user->isInactive()) {
                        dispatch(new TrainingEmailJob('new_training', $user, $training, null));
                    } else {
                        $user->flashInactiveNotificationSkipped();
                    }
                } else {
                    $skipped_count++;
                }
            }
        }

        if (!$is_future) {
            // Envoyer l'email de groupe
            $departmentFirstUser = $users->first();
            if ($departmentFirstUser && !$departmentFirstUser->isInactive()) {
                dispatch(new GroupTrainingEmailJob('new_training', $departmentFirstUser, 'department'));
            } elseif ($departmentFirstUser) {
                $departmentFirstUser->flashInactiveNotificationSkipped();
            }
        }

        $message = $is_future
            ? __('app.trainings_queued_for_future_date')
            : __('app.trainings_queued_message_info');

        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * Sondage personnel prévu pour une formation (training.survey_id), s'il est actif.
     * Retourne null si la formation n'a aucun sondage configuré.
     */
    private function find_planned_survey($training, array $contractor_assign = [0, 1])
    {
        if (empty($training->survey_id)) {
            return null;
        }

        return Training::where('id', $training->survey_id)
            ->where('company_id', $this->company->id)
            ->where('category_id', 5)
            ->where('is_archived', 0)
            ->where('active', 1)
            ->whereIn('contractor_assign', $contractor_assign)
            ->first();
    }

    /**
     * Lie le sondage personnel prévu à une formation assignée, en l'assignant une seule fois
     * par utilisateur : $survey_cache (survey_id => UserTraining) est partagé entre les
     * formations d'un même lot (groupe, itinéraire, département), et un sondage déjà ouvert
     * chez l'utilisateur est réutilisé plutôt que recréé.
     */
    private function assign_planned_survey($training, $user_training, $assigned_training, $user, $start_date, $end_date, $trainer, array &$survey_cache, array $contractor_assign = [0, 1])
    {
        $survey = $this->find_planned_survey($training, $contractor_assign);
        if (!$survey) {
            return;
        }

        if (!isset($survey_cache[$survey->id])) {
            $survey_cache[$survey->id] = UserTraining::where('user_id', $user->id)
                ->where('training_id', $survey->id)
                ->where('attestation', '!=', 1)
                ->where('certification', '!=', 1)
                ->orderBy('id')
                ->first();

            if (!$survey_cache[$survey->id]) {
                list($survey_cache[$survey->id], ) = $this->store_template($survey, $user, $start_date, $end_date, $trainer);
            }
        }

        $user_training->survey_id = $survey_cache[$survey->id]->id;
        $user_training->save();
        $assigned_training->survey_id = $survey_cache[$survey->id]->id;
        $assigned_training->save();
    }

    /**
     * store_template
     */
    public function store_template($training, $user, $start_date, $end_date, $trainer, $data_user_training = [], $user_training = false)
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

            if (!$user_training)
            {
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
                $user_training->assigned_date = $start_date;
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

    /**
     * view
     */
    public function view(Request $request, $locale)
    {
        $data = [];

        $id = $request->id;
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

            if ($user_training->training->category_id == 2 && count($user_training->track_records) > 1)
            {
                $user_training->track_records = collect([$user_training->track_records->last()]);
            }
            
            $data['user_training'] = $user_training;

            $supervisors = User::select('users.id', 'users.fname', 'users.lname')
                            ->leftJoin('users_roles', 'users_roles.user_id', '=', 'users.id')
                            ->whereIn('users_roles.role_id', [1, 2, 5])
                            ->where('users.company_id', $this->company->id)
                            ->where('users.status', 1)
                            ->where('users.is_deleted', 0)
                            ->distinct()
                            ->whereIn('users.status', [1, 3, -10, 0])->where('users.is_deleted', 0)
                            ->get();
            $instructors = User::select('users.id', 'users.fname', 'users.lname')
                            ->leftJoin('users_roles', 'users_roles.user_id', '=', 'users.id')
                            ->whereIn('users_roles.role_id', [1, 2, 3, 5])
                            ->where('users.company_id', $this->company->id)
                            ->where('users.status', 1)
                            ->where('users.is_deleted', 0)
                            ->distinct()
                            ->whereIn('users.status', [1, 3, -10, 0])->where('users.is_deleted', 0)
                            ->get();
            $data['supervisors'] = $supervisors;
            $data['instructors'] = $instructors;

            $completed_info = AppController::completed_info($user_training);
            $data['completed_training'] = $completed_info['completed'];

            $track_record_modules = [];
            foreach ($user_training->track_records as $track_record)
            {
                $type_modules[$track_record->module->type][$track_record->module->id] = $track_record->module;
                $tasks[$track_record->module->id][] = $track_record->task;
                $track_record_modules[$track_record->module->id][] = $track_record;
            }

            // Créer les user_training_modules manquants (données migrées sans cette table)
            if ($user_training->user_training_modules->isEmpty() && !empty($track_record_modules))
            {
                // Vérifier aussi que training_modules existe pour l'ordre d'affichage
                $training = $user_training->training;
                foreach ($track_record_modules as $module_id => $records)
                {
                    UserTrainingModule::firstOrCreate(
                        ['user_training_id' => $user_training->id, 'module_id' => $module_id],
                        ['type' => $records[0]->module->type ?? 'Survey', 'score' => -1]
                    );
                    // Créer training_modules si manquant (nécessaire pour la relation avec join)
                    $existsInTrainingModules = \DB::table('training_modules')
                        ->where('training_id', $training->id)
                        ->where('module_id', $module_id)
                        ->exists();
                    if (!$existsInTrainingModules) {
                        \DB::table('training_modules')->insert([
                            'training_id' => $training->id,
                            'module_id' => $module_id,
                            'order' => 0,
                        ]);
                    }
                }
                // Recharger la relation
                $user_training->load('user_training_modules');
            }

            $status_modules = [];
            $completed_tasks = 0;
            $completed_tasks_list = [];
            $completed_tasks_list_all = [];
            $completed_tasks_list_a_i_s = [];
            $chart_modules_label = [];
            $categoryId = (int) $user_training->training->category->id;
            $isBookletCategory = in_array($categoryId, [3, 4, 5, 6], true);
            foreach ($track_record_modules as $module_id => $list_task)
            {
                $completed_tasks_list_a_i_s[$module_id]["i"] = 0;
                $completed_tasks_list_a_i_s[$module_id]["s"] = 0;
                $completed_tasks_list_a_i_s[$module_id]["a"] = 0;
                if ($isBookletCategory) {
                    $completed_tasks_list_a_i_s[$module_id]['a_read'] = 0;
                    $completed_tasks_list_a_i_s[$module_id]['a_progress'] = 0;
                    $completed_tasks_list_a_i_s[$module_id]['a_mastered'] = 0;
                }

                $completed_tasks_list[$module_id] = 0;
                $completed = true;
                foreach ($list_task as $i => $track_record)
                {
                    $chart_modules_label[$module_id] = $track_record->module->name;
                    if ($i == 0)
                    {
                        $timestamp = $isBookletCategory
                            ? ($track_record->trainee_date ?: $track_record->last_stop)
                            : $track_record->last_stop;
                    }
                    if ($categoryId === 2)
                    {
                        if ($track_record->trainee == 0)
                        {
                            $completed = false;
                            $completed_tasks_list_all[$module_id][$track_record->task_id] = false;
                        }
                        else
                        {
                            $completed_tasks++;
                            $completed_tasks_list[$module_id]++;
                            $completed_tasks_list_all[$module_id][$track_record->task_id] = $track_record->last_stop ? date("Y-m-d", $track_record->last_stop) : false;
                        }
                    }
                    elseif ($isBookletCategory)
                    {
                        if ((int) $track_record->trainee === 0)
                        {
                            $completed = false;
                            $completed_tasks_list_all[$module_id][$track_record->task_id] = false;
                        }
                        else
                        {
                            $completed_tasks++;
                            $completed_tasks_list[$module_id]++;
                            // Pour sondage (category 5), utiliser last_stop comme fallback si trainee_date est vide
                            $date = $track_record->trainee_date
                                ?: ($track_record->last_stop ? date("Y-m-d", $track_record->last_stop) : false);
                            $completed_tasks_list_all[$module_id][$track_record->task_id] = $date;
                        }

                        if ((int) $track_record->trainee === 1) {
                            $completed_tasks_list_a_i_s[$module_id]['a_read']++;
                        } elseif ((int) $track_record->trainee === 2) {
                            $completed_tasks_list_a_i_s[$module_id]['a_progress']++;
                        } elseif ((int) $track_record->trainee >= 3) {
                            $completed_tasks_list_a_i_s[$module_id]['a_mastered']++;
                        }

                        if ((int) $track_record->trainee > 0) {
                            $completed_tasks_list_a_i_s[$module_id]['a']++;
                        }
                        if ((int) $track_record->instructor === 1) {
                            $completed_tasks_list_a_i_s[$module_id]['i']++;
                        }
                        if ((int) $track_record->supervisor === 1) {
                            $completed_tasks_list_a_i_s[$module_id]['s']++;
                        }
                    }
                    else
                    {
                        if ($track_record->answer_points == -1)
                        {
                            $completed = false;
                            $completed_tasks_list_all[$module_id][$track_record->task_id] = false;
                        }
                        else
                        {
                            $completed_tasks++;
                            $completed_tasks_list[$module_id]++;
                            $completed_tasks_list_all[$module_id][$track_record->task_id] = $track_record->last_stop ? date("Y-m-d", $track_record->last_stop) : false;
                        }
                    }
                    if (!$isBookletCategory && $completed_tasks_list_all[$module_id][$track_record->task_id])
                    {
                        if ($track_record->instructor)
                        {
                            $completed_tasks_list_a_i_s[$module_id]["i"]++;
                        }
                        else if ($track_record->supervisor)
                        {
                            $completed_tasks_list_a_i_s[$module_id]["s"]++;
                        }
                        else
                        {
                            $completed_tasks_list_a_i_s[$module_id]["a"]++;
                        }
                    }
                }
                $status_modules[$module_id]['completed'] = $completed;
                $status_modules[$module_id]['date'] = $completed && $timestamp ? (is_numeric($timestamp) ? date("Y-m-d", $timestamp) : $timestamp) : null;
            }
            $data['status_modules'] = $status_modules;
            $data['track_record_modules'] = $track_record_modules;
            $data['completed_tasks_list'] = $completed_tasks_list;
            $data['completed_tasks_list_a_i_s'] = $completed_tasks_list_a_i_s;
            $data['completed_tasks_list_all'] = $completed_tasks_list_all;
            $tasks_total = count($user_training->track_records);
            $booklet_summary = null;
            $booklet_chart_data = null;

            if ($isBookletCategory) {
                $booklet_summary = [
                    'total' => $tasks_total,
                    'mastered' => $user_training->track_records->filter(fn($tr) => (int) $tr->trainee >= 3)->count(),
                    'read' => $user_training->track_records->where('trainee', 1)->count(),
                    'in_progress' => $user_training->track_records->where('trainee', 2)->count(),
                    'instructor' => $user_training->track_records->where('instructor', 1)->count(),
                    'supervisor' => $user_training->track_records->where('supervisor', 1)->count(),
                ];
                $booklet_chart_data = [
                    $tasks_total,
                    $booklet_summary['read'],
                    $booklet_summary['in_progress'],
                    $booklet_summary['mastered'],
                    $booklet_summary['instructor'],
                    $booklet_summary['supervisor'],
                ];
                // Sondage personnel (category 5) : utiliser le format simple [total, complété, non complété]
                if ($categoryId === 5) {
                    $tasks_status = [$tasks_total, $completed_tasks, $tasks_total - $completed_tasks];
                } else {
                    $tasks_status = $booklet_chart_data;
                }
            } else {
                $tasks_status = [$tasks_total, $completed_tasks, $tasks_total - $completed_tasks];
            }

            $data['tasks_status'] = $tasks_status;
            $data['booklet_summary'] = $booklet_summary;
            $data['booklet_chart_data'] = $booklet_chart_data;
            $data['is_booklet_category'] = $isBookletCategory;
            $data['chart_modules_label'] = $chart_modules_label;
            $chart_modules_data = [
                ["type" => "column", "name" => __('app.trainee_read'), "data" => []],
                ["type" => "column", "name" => __('app.trainee_in_progress'), "data" => []],
                ["type" => "column", "name" => __('app.trainee_mastered'), "data" => []],
                ["type" => "column", "name" => __('app.instructor'), "data" => []],
                ["type" => "column", "name" => __('app.supervisor'), "data" => []]
            ];

            $i = 0;
            foreach ($chart_modules_label as $module_id => $module_label)
            {
                $a_i_s = $completed_tasks_list_a_i_s[$module_id] ?? [];
                $moduleTaskCount = count($track_record_modules[$module_id] ?? []) ?: 1;

                if ($isBookletCategory) {
                    $chart_modules_data[0]['data'][$i] = round(($a_i_s['a_read'] ?? 0) / $moduleTaskCount * 100, 0);
                    $chart_modules_data[1]['data'][$i] = round(($a_i_s['a_progress'] ?? 0) / $moduleTaskCount * 100, 0);
                    $chart_modules_data[2]['data'][$i] = round(($a_i_s['a_mastered'] ?? 0) / $moduleTaskCount * 100, 0);
                    $chart_modules_data[3]['data'][$i] = round(($a_i_s['i'] ?? 0) / $moduleTaskCount * 100, 0);
                    $chart_modules_data[4]['data'][$i] = round(($a_i_s['s'] ?? 0) / $moduleTaskCount * 100, 0);
                } else {
                    $chart_modules_data[0]['data'][$i] = $a_i_s["a"] ?? 0;
                    $chart_modules_data[1]['data'][$i] = $a_i_s["a"] ?? 0;
                    $chart_modules_data[2]['data'][$i] = $a_i_s["a"] ?? 0;
                    $chart_modules_data[3]['data'][$i] = $a_i_s["i"] ?? 0;
                    $chart_modules_data[4]['data'][$i] = $a_i_s["s"] ?? 0;

                    $total = 0;
                    for ($j = 0; $j < 5; $j++) {
                        $total += $chart_modules_data[$j]['data'][$i];
                    }

                    if ($total > 0) {
                        for ($j = 0; $j < 5; $j++) {
                            $chart_modules_data[$j]['data'][$i] = round($chart_modules_data[$j]['data'][$i] / $total, 0);
                        }
                    }
                }
                $i++;
            }

            $chart_modules_data = json_encode($chart_modules_data);
            $chart_modules_data = str_replace('"type"', 'type', $chart_modules_data);
            $chart_modules_data = str_replace('"name"', 'name', $chart_modules_data);
            $chart_modules_data = str_replace('"data"', 'data', $chart_modules_data);
            $chart_modules_data = str_replace('"step"', 'step', $chart_modules_data);
            $data['chart_modules_data'] = $chart_modules_data;

            $documents = [];

            $presentiel_documents = [];
            foreach ($user_training->assigned_trainings as $assigned_training)
            {
                $presentiel_document = $this->unserialize($assigned_training->presentiel->documents ?? '');
                $presentiel_documents = array_merge($presentiel_documents, $presentiel_document);
            }
            $training_documents = $this->unserialize($user_training->training->documents);
            $training_documents = array_merge($training_documents, $presentiel_documents);
            $data['training_documents'] = $training_documents;
            $documents = array_merge($documents, $training_documents);

            $user_training_documents = $this->unserialize($user_training->documents);
            $data['user_training_documents'] = $user_training_documents;
            $documents = array_merge($documents, $user_training_documents);

            $documents_to_download = [];
            if ($user_training->attestation && $user_training->attest_date)
            {
                $name = '<i class="ti ti-certificate fs-5"></i> ' . __('app.attestation');
                $documents_to_download[$name] = route('user-training.view-attestation', [$locale, $user_training->id]);
            }
            if ($user_training->certification && $user_training->cert_date)
            {
                $name = '<i class="ti ti-certificate fs-5"></i> ' . __('app.certification');
                $documents_to_download[$name] = route('user-training.view-certification', [$locale, $user_training->id]);
            }
            if (($user_training->attestation && $user_training->attest_date) || ($user_training->certification && $user_training->cert_date))
            {
                $name = '<i class="ti ti-list fs-5"></i> ' . __('app.exam_sheet');
                $documents_to_download[$name] = route('user-training.view-exam-sheet', [$locale, $user_training->id]);
            }
            $data['documents_to_download'] = $documents_to_download;
            $documents = array_merge($documents, $documents_to_download);

            $documents_added_by_trainer = [];
            $assigned_trainings = $user_training->assigned_trainings;
            foreach ($assigned_trainings as $assigned_training)
            {
                $assigned_training_documents = $this->unserialize($assigned_training->documents);
                $documents_added_by_trainer = array_merge($documents_added_by_trainer, $assigned_training_documents);
            }
            // Ajouter les documents téléversés depuis trainer_documents
            $trainer_documents = $this->unserialize($user_training->trainer_documents);
            if (is_array($trainer_documents)) {
                $documents_added_by_trainer = array_merge($documents_added_by_trainer, $trainer_documents);
            }
            $data['documents_added_by_trainer'] = $documents_added_by_trainer;
            $documents = array_merge($documents, $documents_added_by_trainer);

            $activity_documents_added_by_trainer = [];
            $data['activity_documents_added_by_trainer'] = $activity_documents_added_by_trainer;
            $documents = array_merge($documents, $activity_documents_added_by_trainer);

            Session::put('downloads', $documents);

            return view('training.user-training.view', $data);
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

            $user_id = $user_training->user_id;

            UserTrainingController::destroy_related($user_training, false);

            return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    public function trainee($locale, $id){
        $model = UserTraining::find($id);

        $trackRecords = TrackRecord::select(['track_record.id','module_id', 'module_name', 'user_training_id', 'task_id', 'task_title', 'trainee', 'trainee_date', 'instructor', 'instructor_date', 'supervisor', 'supervisor_date', 'instructor_id', 'supervisor_id', 'comments', 'comments2', 'comments3', 'user_training.user_id'])
            ->join('user_training', 'track_record.user_training_id', '=', 'user_training.id')
            ->where('user_training_id', '=', $id)
            ->orderBy('module_order', 'ASC')
            ->orderBy('task_order', 'ASC')
            ->distinct()
            ->get();

          // Données pour le graphique général
          $chartData = [
            'totalTasks' => $trackRecords->count(),
            'traineeRead' => $trackRecords->where('trainee', 1)->count(),
            'traineeInProgress' => $trackRecords->where('trainee', 2)->count(),
            'traineeMastered' => $trackRecords->where('trainee', 3)->count(),
            'instructorApproved' => $trackRecords->where('instructor', 1)->count(),
            'supervisorApproved' => $trackRecords->where('supervisor', 1)->count(),
        ];

        // Données pour le graphique par module
        $modules = $trackRecords->groupBy('module_name');
        $moduleChartData = [];
        foreach ($modules as $moduleName => $tasks) {
            $total = $tasks->count() ?: 1;
            $moduleChartData[] = [
                'module' => $moduleName,
                'traineeRead' => round($tasks->where('trainee', 1)->count() / $total * 100, 1),
                'traineeInProgress' => round($tasks->where('trainee', 2)->count() / $total * 100, 1),
                'traineeMastered' => round($tasks->where('trainee', 3)->count() / $total * 100, 1),
                'instructorApproved' => round($tasks->where('instructor', 1)->count() / $total * 100, 1),
                'supervisorApproved' => round($tasks->where('supervisor', 1)->count() / $total * 100, 1),
            ];
        }

        $supervisorList = Supervisor::where('user_training_id', $id)->get();
        $instructorsList = Instructor::where('user_training_id', $id)->get();

        $isTrainee = false;
        $isInstructor = false;
        $isSupervisor = false;
        foreach($trackRecords as $trackRecord){
            if($trackRecord->user_id == $this->user->id){
                $isTrainee = true;
            }

             // Check if current user is an instructor for this training
            $instructors = Instructor::where('user_training_id', $trackRecord->user_training_id)
                ->where('user_id', $this->user->id)
                ->get();

            $isInstructor = $instructors->contains('user_id', $this->user->id);

            // Check if current user is a supervisor for this training
            $supervisors = Supervisor::where('user_training_id', $trackRecord->user_training_id)
                ->where('user_id', $this->user->id)
                ->get();

            $isSupervisor = $supervisors->contains('user_id', $this->user->id);
        }

        // //check role
        $connected_user = $this->user;
        $isSuper_trainer = false;
        $isTrainer = false;

        if($connected_user->role_user && $connected_user->role_user->role_id === 1){
            $isSuper_trainer = true;
        }

        if($connected_user->role_user && $connected_user->role_user->role_id === 5){
            $isTrainer = true;
        }

        if ($model !== null) {
            return view('training.user-training.trainee-view', ['model' => $model, 'trackRecords' => $trackRecords, 'supervisors' => $supervisorList, 'id' => $id, 'instructors' => $instructorsList, 'isSupervisor' => $isSupervisor, 'isInstructor' => $isInstructor, 'isSuper_trainer' => $isSuper_trainer, 'isTrainee' => $isTrainee, 'isTrainer' => $isTrainer, 'chartData' => $chartData, 'moduleChartData' => $moduleChartData]);
        }
    }

    public function manageTrainee($locale, $id){
        $model = UserTraining::find($id);

        $trackRecords = TrackRecord::select(['id','module_id', 'module_name', 'user_training_id', 'task_id', 'task_title', 'trainee', 'trainee_date', 'instructor', 'instructor_date', 'supervisor', 'supervisor_date', 'instructor_id', 'supervisor_id', 'comments', 'comments2', 'comments3'])
            ->where('user_training_id', '=', $id)
            ->orderBy('module_order', 'ASC')
            ->orderBy('task_order', 'ASC')
            ->distinct()
            ->get();

        $supervisorList = Supervisor::where('user_training_id', $id)->get();
        $instructorsList = Instructor::where('user_training_id', $id)->get();

         // Données pour le graphique général
         $chartData = [
            'totalTasks' => $trackRecords->count(),
            'traineeRead' => $trackRecords->where('trainee', 1)->count(),
            'traineeInProgress' => $trackRecords->where('trainee', 2)->count(),
            'traineeMastered' => $trackRecords->where('trainee', 3)->count(),
            'instructorApproved' => $trackRecords->where('instructor', 1)->count(),
            'supervisorApproved' => $trackRecords->where('supervisor', 1)->count(),
        ];

        // Données pour le graphique par module
        $modules = $trackRecords->groupBy('module_name');
        $moduleChartData = [];
        foreach ($modules as $moduleName => $tasks) {
            $total = $tasks->count() ?: 1;
            $moduleChartData[] = [
                'module' => $moduleName,
                'traineeRead' => round($tasks->where('trainee', 1)->count() / $total * 100, 1),
                'traineeInProgress' => round($tasks->where('trainee', 2)->count() / $total * 100, 1),
                'traineeMastered' => round($tasks->where('trainee', 3)->count() / $total * 100, 1),
                'instructorApproved' => round($tasks->where('instructor', 1)->count() / $total * 100, 1),
                'supervisorApproved' => round($tasks->where('supervisor', 1)->count() / $total * 100, 1),
            ];
        }


        $isTrainee = false;
        $isInstructor = false;
        $isSupervisor = false;
        foreach($trackRecords as $trackRecord){
            if($trackRecord->user_id == $this->user->id){
                $isTrainee = true;
            }

             // Check if current user is an instructor for this training
            $instructors = Instructor::where('user_training_id', $trackRecord->user_training_id)
                ->where('user_id', $this->user->id)
                ->get();

            $isInstructor = $instructors->contains('user_id', $this->user->id);

            // Check if current user is a supervisor for this training
            $supervisors = Supervisor::where('user_training_id', $trackRecord->user_training_id)
                ->where('user_id', $this->user->id)
                ->get();

            $isSupervisor = $supervisors->contains('user_id', $this->user->id);
        }

        // //check role
        $connected_user = $this->user;
        $isSuper_trainer = false;
        $isTrainer = false;

        if($connected_user->role_user && $connected_user->role_user->role_id === 1){
            $isSuper_trainer = true;
        }

        if($connected_user->role_user && $connected_user->role_user->role_id === 5){
            $isTrainer = true;
        }

        if ($model !== null) {
            return view('training.user-training.trainee', [
                'model' => $model,
                'trackRecords' => $trackRecords,
                'supervisors' => $supervisorList,
                'id' => $id,
                'instructors' => $instructorsList,
                'isSupervisor' => $isSupervisor,
                'isInstructor' => $isInstructor,
                'isSuper_trainer' => $isSuper_trainer,
                'isTrainee' => $isTrainee,
                'isTrainer' => $isTrainer,
                'chartData' => $chartData,
                'moduleChartData' => $moduleChartData
            ]);
        }

    }


    public function liveReading($locale, $training_id, $members)
    {
        // Get training and members
        $training = Training::findOrFail($training_id);
        $memberIds = explode(',', $members);


        // Create user training records for each member
        $userTrainings = [];
        foreach ($memberIds as $memberId) {
            $userTraining = UserTraining::where([
                'user_id' => $memberId,
                'training_id' => $training_id
            ])->first();

            dd($userTraining);

            if ($userTraining) {
                $userTrainings[] = $userTraining->id;
            }
        }

        // Get first module and create track record
        $firstModule = TrainingModule::where('training_id', $training_id)
            ->orderBy('order', 'asc')
            ->first();

        if (!$firstModule) {
            return redirect()->back()->with('error', 'No modules found for this training');
        }

        dd($userTrainings);

        $trackRecord = TrackRecord::where([
            'user_training_id' => $userTrainings[0],
            'module_id' => $firstModule->id,
            'task_order' => 1
        ])->first();

        if (!$trackRecord) {
            return redirect()->back()->with('error', 'No track records found');
        }

        // Create live reading history
        $history = LiveReading::create([
            'user_training_ids' => json_encode($userTrainings),
            'started_at' => now(),
            'completed' => false,
            'duration' => 0
        ]);

        // Start timer for first task
        $trackRecord->last_start = time();
        $trackRecord->save();

        // Get total tasks for first module
        $totalTasks = TrackRecord::where([
            'user_training_id' => $userTrainings[0],
            'module_id' => $firstModule->id
        ])->count();

        return view('training.live-reading', [
            'userTraining' => UserTraining::find($userTrainings[0]),
            'training' => $training,
            'trackRecord' => $trackRecord,
            'totalTasks' => $totalTasks
        ]);
    }

    /**
     * destroy_supervisor
     */
    public function destroy_supervisor(Request $request)
    {
        $id = $request->id;
        $supervisor = Supervisor::find($id);

        if ($supervisor)
        {
            $supervisor->delete();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * destroy_insructor
     */
    public function destroy_instructor(Request $request)
    {
        $id = $request->id;
        $instructor = Instructor::find($id);

        if ($instructor)
        {
            $instructor->delete();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * store_supervisor
     */
    public function store_supervisor(Request $request)
    {
        $user_training_id = $request->input('user_training_id');
        $supervisor_id = $request->input('supervisor_id');
        $user_training = UserTraining::find($user_training_id);

        if ($user_training)
        {
            $this->check_company($user_training);

            $supervisors = User::whereIn('id', $supervisor_id)->get();
            foreach ($supervisors as $user)
            {
                $supervisor = Supervisor::where('user_training_id', $user_training_id)
                                        ->where('user_id', $user->id)
                                        ->first();
                if (!$supervisor)
                {
                    $supervisor = new Supervisor();
                    $supervisor->user_training_id = $user_training_id;
                    $supervisor->user_id = $user->id;
                    $supervisor->prime = 0;
                    $supervisor->fname = $user->fname;
                    $supervisor->lname = $user->lname;
                }
                else
                {
                    $supervisor->fname = $user->fname;
                    $supervisor->lname = $user->lname;
                }
                $supervisor->save();
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * store_instructor
     */
    public function store_instructor(Request $request)
    {
        $user_training_id = $request->input('user_training_id');
        $instructor_id = $request->input('instructor_id');
        $user_training = UserTraining::find($user_training_id);

        if ($user_training)
        {
            $this->check_company($user_training);

            $instructors = User::whereIn('id', $instructor_id)->get();
            foreach ($instructors as $user)
            {
                $instructor = Instructor::where('user_training_id', $user_training_id)
                                        ->where('user_id', $user->id)
                                        ->first();
                if (!$instructor)
                {
                    $instructor = new Instructor();
                    $instructor->user_training_id = $user_training_id;
                    $instructor->user_id = $user->id;
                    $instructor->prime = 0;
                    $instructor->fname = $user->fname;
                    $instructor->lname = $user->lname;
                }
                else
                {
                    $instructor->fname = $user->fname;
                    $instructor->lname = $user->lname;
                }
                $instructor->save();
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * destroy_related
     */
    public static function destroy_related($user_training, $assigned_training, $reassign = false)
    {
        if ($user_training)
        {
            foreach ($user_training->user_training_modules as $user_training_module)
            {
                $user_training_module->delete();
            }

            foreach ($user_training->track_records as $track_record)
            {
                foreach ($track_record->track_record_answers as $track_record_answer)
                {
                    $track_record_answer->delete();
                }
                $track_record->delete();
            }

            foreach ($user_training->supervisors as $supervisor)
            {
                $supervisor->delete();
            }

            foreach ($user_training->instructors as $instructor)
            {
                $instructor->delete();
            }

            if ($assigned_training)
            {
                $assigned_training->delete();
            }
            else
            {
                if ($reassign == false)
                {
                    foreach ($user_training->assigned_trainings as $assigned_training)
                    {
                        if ($assigned_training)
                        {
                            foreach ($assigned_training->activities as $activity)
                            {
                                $activity->delete();
                            }
                            $assigned_training->delete();
                        }
                    }
                }
            }
            $user_training->delete();

            LogService::logUserTrainingDeletion($user_training, Auth::id());

            return true;
        }

        return false;
    }

    /**
     * get
     */
    public function get(Request $request)
    {
        $id = $request->id ? : 0;

        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $user_training->training = $user_training->training;
        }

        return $user_training;
    }

    /**
     * assign
     */
    public function assign(Request $request)
    {
        $id = $request->input('id');
        $assigned_date = $request->input('assigned_date');
        $due_date = $request->input('due_date');

        $user_training = UserTraining::find($id);

        $old_assigned_date = $user_training->assigned_date;
        $old_due_date = $user_training->due_date;

        if ($user_training)
        {
            $user_training->assigned_date = $assigned_date;
            $user_training->due_date = $due_date;
            $user_training->save();

            if ($old_assigned_date != $assigned_date) {
                LogService::logAssignmentDateModification($user_training, $assigned_date, $this->user);
            }
            if ($old_due_date != $due_date) {
                LogService::logDueDateModification($user_training, $due_date, $this->user);
            }

        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * reassign
     */
    public function reassign(Request $request)
    {
        $id = $request->input('id');
        $assigned_date = $request->input('assigned_date');
        $due_date = $request->input('due_date');

        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $exist_user_trainings = UserTraining::where('user_id', $user_training->user_id)
                                    ->where('training_id', $user_training->training_id)
                                    ->get();
            $not_completed = 0;
            foreach ($exist_user_trainings as $exist_user_training)
            {
                if (!$exist_user_training->attestation && !$exist_user_training->certification)
                {
                    $not_completed++;
                }
            }

            if ($not_completed == 0)
            {
                $training = $user_training->training;
                $user = $user_training->user;
                $start_date = $assigned_date;
                $end_date = $due_date;

                if ($this->isFutureAssignmentDate($start_date)) {
                    $queued = $this->enqueueAssignment($user, $training, $start_date, $end_date, 1, [
                        'reassign' => 1,
                    ]);
                    $message = $queued
                        ? __('app.trainings_queued_for_future_date')
                        : __('app.nothing_reassigned');
                    return redirect()->back()->with('success', $message);
                }

                $trainer = Trainer::where('company_id', $this->company->id)->where('user_id', $this->user->id)->first();
                $data_user_training = [];
                list($user_training, $assigned_training) = $this->store_template($training, $user, $start_date, $end_date, $trainer, $data_user_training);

                $user_training->reassigned = 1;
                $user_training->save();

                if ($user_training->user && !$user_training->user->isInactive()) {
                    dispatch(new TrainingEmailJob('renewal_training', $user_training->user,  $user_training, null));
                } elseif ($user_training->user) {
                    $user_training->user->flashInactiveNotificationSkipped();
                }

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }

        return redirect()->back()->with('warning', __('app.nothing_reassigned'));
    }

    /**
     * add_result_module
     */
    public function add_result_module(Request $request)
    {
        $id = $request->id;
        $date = date('Y-m-d');
        $user_training_module = UserTrainingModule::find($id);
        
        if ($user_training_module)
        {
            $user_training = $user_training_module->user_training;

            foreach($user_training->track_records as $track_record)
            {
                if ($track_record->module_id == $user_training_module->module_id)
                {
                    if ($user_training->training->category_id == 2)
                    {
                        $track_record->trainee = 1;
                    }
                    else
                    {
                        $track_record->answer_points = $track_record->task->id;
                    }
                    if (!$track_record->last_start)
                    {
                        $track_record->last_start = time();
                    }
                    if (!$track_record->last_stop)
                    {
                        $track_record->last_stop = time();
                    }
                    $track_record->save();
                }
            }

            $user_training_module->completion_date = $date;
            $user_training_module->score = 100;
            $user_training_module->save();

            $user_training = UserTraining::find($user_training->id);
            $user_training_module_is_completed = true;
            foreach ($user_training->user_training_modules as $user_training_module)
            {
                if (!$user_training_module->completion_date || $user_training_module->score < 80)
                {
                    $user_training_module_is_completed = false;
                }
            }
            if ($user_training_module_is_completed)
            {
                AppController::save_training($user_training, $user_training->assigned_trainings, $this->user->id, $date);
                if ($user_training->reassigned)
                {
                    TrackRecordController::reassign($user_training);
                }
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * enable
     */
    public function enable(Request $request)
    {
        $id = $request->user_training_id;
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

            $user_training->active = 1;
            $user_training->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * disable
     */
    public function disable(Request $request)
    {
        $id = $request->user_training_id;
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

            $user_training->active = 0;
            $user_training->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * add_result
     */
    public function add_result(Request $request)
    {
        $id = $request->input('id');
        $date = $request->input('date');
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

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
                if (!$track_record->last_start)
                {
                    $track_record->last_start = time();
                }
                if (!$track_record->last_stop)
                {
                    $track_record->last_stop = time();
                }
                $track_record->save();
            }

            foreach ($user_training->user_training_modules as $user_training_module)
            {
                $user_training_module->completion_date = date('Y-m-d');
                $user_training_module->score = 100;
                $user_training_module->save();
            }

            $user_training = UserTraining::find($id);
            AppController::save_training($user_training, $user_training->assigned_trainings, $this->user->id, $date);
            if ($user_training->reassigned)
            {
                TrackRecordController::reassign($user_training);
            }

            // Notification "on completion" configurée dans /{locale}/notifications
            // Cas assign-users/view : ajout manuel attestation/certification via user-training.add-result
            $notification = Notification::where('training_id', $user_training->training_id)
                ->where('notify_on', Notification::NOTIFY_ON_COMPLETED)
                ->first();
            if ($notification) {
                TrainingNotificationEmailJob::dispatchSync($notification, $user_training, Notification::NOTIFY_ON_COMPLETED);
            }

            // Envoyer une notification si c'est une formation APSM (préfixe commençant par APSM-F)
            // Vérifier si l'attestation ou la certification a été ajoutée
            if ($user_training->training && $user_training->training->prefix && str_starts_with($user_training->training->prefix, 'APSM-F')) {
                // Vérifier si une attestation ou certification a été ajoutée
                $has_attestation = $user_training->training->result == 1 && $user_training->attestation > 0 && $user_training->attest_date;
                $has_certification = $user_training->training->result == 2 && $user_training->certification > 0 && $user_training->cert_date;
                
                if ($has_attestation || $has_certification) {
                    try {
                        // Recharger le user_training pour avoir les dernières valeurs
                        $user_training->refresh();
                        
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
                                $user_training->training, 
                                $score,
                                $user_training
                            ));
                            
                            // Log de l'envoi d'email réussi
                            \Log::info('Email de notification APSM-F envoyé après attestation/certification à ' . implode(', ', $recipients) . ' - Formation: ' . $user_training->training->name);
                        }
                        
                    } catch (\Exception $e) {
                        // Log de l'erreur d'envoi d'email
                        \Log::error('Erreur lors de l\'envoi de l\'email de notification APSM-F après attestation/certification: ' . $e->getMessage());
                    }
                }
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            return redirect()->back()->with('error', __('message.not_found'));
        }
    }

    /**
     * remove_result
     */
    public function remove_result(Request $request)
    {
        $id = $request->input('id');
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

            // Remettre la formation en état NON COMPLÉTÉ (rouge, sans étoile) PARTOUT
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

            // Propager à tous les assigned_trainings du même user_training
            // (suivi de formation, dossier utilisateur, statistiques)
            foreach ($user_training->assigned_trainings as $at) {
                $at->attest_date = null;
                $at->cert_date = null;
                $at->refresh_date = null;
                $at->result = 0;
                $at->status = 'In Progress';
                $at->training_passed = 0;
                $at->completed = 0;
                $at->save();

                foreach ($at->activities as $activity) {
                    $activity->completed = 0;
                    $activity->status = 'Not Completed';
                    $activity->save();
                }
            }

            // Supprimer aussi les attestations réassignées à d'autres formations identiques
            $relatedUserTrainings = UserTraining::where('user_id', $user_training->user_id)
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

            if ($user_training->training->result == 1)
            {
                LogService::logUserTrainingAttestationDeletion($user_training, Auth::id());
            }
            if ($user_training->training->result == 2)
            {
                LogService::logUserTrainingCertificationDeletion($user_training, Auth::id());
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            return redirect()->back()->with('error', __('message.not_found'));
        }
    }

    public function create_reminder()
    {
        $trainingCategories = Category::whereIn('code', [
                'online_training_and_evaluation',
                'online_reading_procedures',
                'interactive_apprentice_booklet',
                'form',
            ])
            ->select('id', 'cat_name', 'new_name', 'code')
            ->orderBy('id')
            ->get();

        
        $departments = Department::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $subdepartments = Subdepartment::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $employers = Employer::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $jobs = Work::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $locations = Location::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $sections = Section::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $teams = Team::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        $employeCategories = EmployeCategory::select('id', 'name')
            ->where('company_id', $this->user->company_id)
            ->orderBy('name')
            ->get();

        return view('training.reminder.create', compact('trainingCategories','employers', 'departments', 'subdepartments', 'jobs', 'locations', 'sections', 'teams', 'employeCategories'));
    }

    public function store_reminder(Request $request)
    {
        $request->validate([
            'training_category_id' => 'required',
            'training_id' => 'required',
        ]);

        $userIds = $this->getFilteredUsersQuery($request)
            ->distinct()
            ->pluck('users.id');

        $managerMessage = trim((string) $request->input('message', ''));

        foreach ($userIds as $userId) {
            dispatch(new FriendlyReminderToCompleteMailJob($userId, $managerMessage !== '' ? $managerMessage : null));
        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    public function getFilteredUsers(Request $request)
    {
        if (empty($request->training_id) || empty($request->training_category_id)) {
            return response()->json([
                'count' => 0,
                'count_email' => 0,
                'count_no_email_perso' => 0,
                'count_no_email_pro' => 0,
                'users' => []
            ]);
        }

        $query = $this->getFilteredUsersQuery($request);

        $count = (clone $query)->distinct('users.id')->count('users.id');

        $count_email = (clone $query)
            ->where(function ($q) {
                $q->where(function ($sq) {
                    $sq->whereNotNull('users.email')
                       ->where('users.email', '<>', '');
                })->orWhere(function ($sq) {
                    $sq->whereNotNull('users.email2')
                       ->where('users.email2', '<>', '');
                });
            })
            ->distinct('users.id')
            ->count('users.id');

        $count_no_email_perso = (clone $query)
            ->where(function ($q) {
                $q->whereNull('users.email')
                  ->orWhere('users.email', '');
            })
            ->distinct('users.id')
            ->count('users.id');

        $count_no_email_pro = (clone $query)
            ->where(function ($q) {
                $q->whereNull('users.email2')
                  ->orWhere('users.email2', '');
            })
            ->distinct('users.id')
            ->count('users.id');

        $users = (clone $query)
            ->select('users.id', 'users.fname', 'users.lname')
            ->distinct()
            ->orderBy('users.fname')
            ->orderBy('users.lname')
            ->get();

        return response()->json([
            'count' => $count,
            'count_email' => $count_email,
            'count_no_email_perso' => $count_no_email_perso,
            'count_no_email_pro' => $count_no_email_pro,
            'users' => $users
        ]);
    }

    private function getFilteredUsersQuery(Request $request)
    {
        $category = $request->training_category_id
            ? Category::select('id', 'code')->find($request->training_category_id)
            : null;

        if ($category && $category->code === 'form') {
            return $this->getFilteredFormUsersQuery($request);
        }

        $query = UserTraining::query()
            ->join('users', 'user_training.user_id', '=', 'users.id');

        if ($request->training_category_id) {
            $query->where('category_id', $request->training_category_id);
        }

        if ($request->training_id) {
            $query->where('training_id', $request->training_id);
        }

        if ($request->department_id) {
            $query->where('users.department_id', $request->department_id);
        }

        if ($request->subdepartment_id) {
            $query->where('users.subdepartment_id', $request->subdepartment_id);
        }

        if ($request->employer_id) {
            $query->where('users.employer_id', $request->employer_id);
        }

        if ($request->job_id) {
            $query->where('job_id', $request->job_id);
        }

        if ($request->location_id) {
            $query->where('users.location_id', $request->location_id);
        }

        if ($request->section_id) {
            $query->where('users.section_id', $request->section_id);
        }

        if ($request->employe_category_id) {
            $query->where('users.employe_category_id', $request->employe_category_id);
        }

        if ($request->team_id) {
            $query->where('users.team_id', $request->team_id);
        }

        // (ni attestation, ni certification).
        $query->where(function ($q) {
            $q->where('user_training.attestation', 0)
              ->orWhereNull('user_training.attestation');
        })->where(function ($q) {
            $q->where('user_training.certification', 0)
              ->orWhereNull('user_training.certification');
        });

        return $query;
    }

    private function getFilteredFormUsersQuery(Request $request)
    {
        $query = UserForm::query()
            ->join('users', 'user_forms.user_id', '=', 'users.id');

        if ($request->training_category_id) {
            $query->where('user_forms.category_id', $request->training_category_id);
        }

        if ($request->training_id) {
            $query->where('user_forms.form_id', $request->training_id);
        }

        if ($request->department_id) {
            $query->where('users.department_id', $request->department_id);
        }

        if ($request->subdepartment_id) {
            $query->where('users.subdepartment_id', $request->subdepartment_id);
        }

        if ($request->employer_id) {
            $query->where('users.employer_id', $request->employer_id);
        }

        if ($request->job_id) {
            $query->where('users.work_id', $request->job_id);
        }

        if ($request->location_id) {
            $query->where('users.location_id', $request->location_id);
        }

        if ($request->section_id) {
            $query->where('users.section_id', $request->section_id);
        }

        if ($request->employe_category_id) {
            $query->where('users.employe_category_id', $request->employe_category_id);
        }

        if ($request->team_id) {
            $query->where('users.team_id', $request->team_id);
        }

        $query->where(function ($q) {
            $q->where('user_forms.completed', 0)
              ->orWhereNull('user_forms.completed');
        });

        return $query;
    }

    /**
     * create_user_group - Assigner des formations en groupe aux utilisateurs d'un groupe
     */
    public function create_user_group(Request $request)
    {
        $data = array();

        $group_id = $request->group_id;
        $category_id = $request->category_id;

        $group = Group::find($group_id);
        $category = Category::find($category_id);

        if ($group && $category)
        {
            // Vérifier que le groupe appartient à la compagnie
            if ($group->company_id && $group->company_id != $this->company->id) {
                $this->not_found();
            }

            // Récupérer tous les utilisateurs du groupe
            $users = $group->users()
                ->where('company_id', $this->company->id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
                ->orderBy('fname', 'ASC')
                ->orderBy('lname', 'ASC')
                ->get();

            // Définir les catégories de formulaires et reports
            $form_category_ids = [7, 9];
            $report_category_ids = [8];
            
            // Récupérer les formations, formulaires ou reports disponibles pour cette catégorie
            if (in_array($category_id, $form_category_ids)) {
                // Pour les catégories de formulaires, récupérer les formulaires
                $trainings = Form::select('forms.*')
                    ->where('forms.category_id', $category->id)
                    ->where('forms.company_id', $this->company->id)
                    ->where('forms.is_archived', 0)
                    ->orderBy('forms.name', 'ASC')
                    ->get();
            } elseif (in_array($category_id, $report_category_ids)) {
                // Pour la catégorie de reports, récupérer les reports
                $trainings = Report::select('reports.*')
                    ->where('reports.company_id', $this->company->id)
                    ->where('reports.is_archived', 0)
                    ->orderBy('reports.name', 'ASC')
                    ->get();
            } else {
                // Pour les autres catégories, récupérer les formations
                $trainings = Training::select('training.*')
                    ->where('training.category_id', $category->id)
                    ->where('training.company_id', $this->company->id)
                    ->where('training.is_archived', 0)
                    ->where('training.active', 1)
                    ->where('training.paid', 0)
                    ->where('training.platform_id', 1)
                    // ->where('training.disable', 0)
                    ->orderBy('training.name', 'ASC');
                
                // Pour la catégorie 1 (formations et évaluations en ligne), exclure les formations présentielle et réunions/présentations
                if ($category_id == 1) {
                    $trainings->whereNotIn('training.platform_id', [2, 5]);
                }
                
                $trainings = $trainings->get();
            }

            $data["group"] = $group;
            $data["category"] = $category;
            $data["users"] = $users;
            $data["trainings"] = $trainings;
            $data["user_count"] = $users->count();
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-user-group', $data);
    }

    /**
     * solo training for user_group , ok
     */
    public function store_user_group(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'group_id' => 'required',
            'category_id' => 'required',
            'training_id' => 'required|array'
        ];
        $request->validate($validation);

        $group_id = $request->group_id;
        $category_id = $request->category_id;
        
        // Définir les catégories de formulaires et reports
        $form_category_ids = [7, 9];
        $report_category_ids = [8];
        $is_form_category = in_array($category_id, $form_category_ids);
        $is_report_category = in_array($category_id, $report_category_ids);

        $training_ids = $request->training_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $group = Group::find($group_id);
        $category = Category::find($category_id);

        if (!$group || !$category) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_group_or_category'));
        }

        // Vérifier que le groupe appartient à la compagnie
        if ($group->company_id && $group->company_id != $this->company->id) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.unauthorized_access'));
        }

        // Récupérer tous les utilisateurs du groupe
        $users = $group->users()
            ->where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->get();

        if ($users->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_users_in_group'));
        }

        // Récupérer les formations, formulaires ou reports sélectionnés
        if ($is_form_category) {
            // Pour les catégories de formulaires, récupérer les formulaires
            $items = Form::whereIn('id', $training_ids)
                ->where('category_id', $category->id)
                ->where('company_id', $this->company->id)
                ->where('is_archived', 0)
                ->get();
        } elseif ($is_report_category) {
            // Pour la catégorie de reports, récupérer les reports
            $items = Report::whereIn('id', $training_ids)
                ->where('company_id', $this->company->id)
                ->where('is_archived', 0)
                ->get();
            } else {
                // Pour les autres catégories, récupérer les formations
                $items = Training::whereIn('id', $training_ids)
                    ->where('category_id', $category->id)
                    ->where('company_id', $this->company->id)
                    ->where('is_archived', 0)
                    ->where('active', 1)
                    // ->where('disable', 0)
                    ->get();
            }

        if ($items->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_valid_trainings_selected'));
        }

        $success_count = 0;
        $error_count = 0;

        foreach ($users as $user) {
            foreach ($items as $item) {
                // Vérifier si l'élément n'est pas déjà assigné à cet utilisateur
                $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                    ->where('training_id', $item->id)
                    ->where('category_id', $category->id)
                    ->where('priority', 2)
                    ->where('completed', 0)
                    ->first();

                if ($existing_assignment) {
                    $error_count++;
                    continue;
                }

                $queue = new UserTrainingQueue();
                $queue->user_id = $user->id;
                $queue->category_id = $category->id;
                
                // Pour les formulaires (catégories 7 et 9), on stocke l'ID du formulaire dans training_id
                // Pour les reports (catégorie 8), on stocke l'ID du report dans training_id
                // Pour les formations, on stocke l'ID de la formation dans training_id
                // La distinction se fera lors du traitement de la queue en vérifiant la catégorie
                $queue->training_id = $item->id;
                
                $queue->date_start = $start_date;
                $queue->date_due = $end_date;
                $queue->training_group_id = 0;
                $queue->job_training_group_id = 0;
                $queue->company_id = $this->company->id;
                $queue->priority = 2;
                $queue->completed = 0;
                $queue->save();

                $success_count++;
            }
        }

        // Logger l'affectation au groupe
        if ($success_count > 0 && !$is_form_category) {
            LogService::logTrainingAssignmentGroup($users, $items, Auth::user());
        }

        $message = $this->queuedAssignmentMessage($start_date);

        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * create_employer_group - Assigner des formations en groupe aux utilisateurs d'un employeur
     */
    public function create_employer_group(Request $request)
    {
        $data = array();

        $employer_id = $request->employer_id;
        $category_id = $request->category_id;

        $employer = Employer::find($employer_id);
        $category = Category::find($category_id);

        if ($employer && $category)
        {
            // Vérifier que l'employeur appartient à la compagnie
            if ($employer->company_id && $employer->company_id != $this->company->id) {
                $this->not_found();
            }

            // Récupérer tous les utilisateurs de l'employeur
            $users = User::where('company_id', $this->company->id)
                ->where('employer_id', $employer_id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
                ->orderBy('fname', 'ASC')
                ->orderBy('lname', 'ASC')
                ->get();

            // Récupérer les formations disponibles pour cette catégorie
            $trainings = Training::select('training.*')
                ->where('training.category_id', $category->id)
                ->where('training.company_id', $this->company->id)
                ->where('training.is_archived', 0)
                ->where('training.active', 1)
                ->where('training.paid', 0)
                // ->where('training.disable', 0)
                ->orderBy('training.name', 'ASC')
                ->get();

            $data["employer"] = $employer;
            $data["category"] = $category;
            $data["users"] = $users;
            $data["trainings"] = $trainings;
            $data["user_count"] = $users->count();
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-employer-group', $data);
    }

    /**
     * store_employer_group - Assigner des formations en groupe aux utilisateurs d'un employeur
     */
    public function store_employer_group(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'employer_id' => 'required',
            'category_id' => 'required',
            'training_id' => 'required|array'
        ];
        $request->validate($validation);

        $employer_id = $request->employer_id;
        $category_id = $request->category_id;
        $training_ids = $request->training_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $employer = Employer::find($employer_id);
        $category = Category::find($category_id);

        if (!$employer || !$category) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_employer_or_category'));
        }

        // Vérifier que l'employeur appartient à la compagnie
        if ($employer->company_id && $employer->company_id != $this->company->id) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.unauthorized_access'));
        }

        // Récupérer tous les utilisateurs de l'employeur
        $users = User::where('company_id', $this->company->id)
            ->where('employer_id', $employer_id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->get();

        if ($users->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_users_for_employer'));
        }

        // Récupérer les formations sélectionnées
        $trainings = Training::whereIn('id', $training_ids)
            ->where('category_id', $category->id)
            ->where('company_id', $this->company->id)
            ->where('is_archived', 0)
            ->where('active', 1)
            // ->where('disable', 0)
            ->get();

        if ($trainings->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_valid_trainings_selected'));
        }

        $assigned_count = 0;
        $skipped_count = 0;
        $is_future = $this->isFutureAssignmentDate($start_date);

        foreach ($users as $user) {
            foreach ($trainings as $training) {
                // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                $existing_assignment = AssignedTraining::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('status', '!=', 'Completed')
                    ->first();

                if ($existing_assignment) {
                    $skipped_count++;
                    continue;
                }

                try {
                    if ($is_future) {
                        if ($this->enqueueAssignment($user, $training, $start_date, $end_date, 2)) {
                            $assigned_count++;
                        } else {
                            $skipped_count++;
                        }
                        continue;
                    }

                    // Récupérer le formateur par défaut
                    $trainer = Trainer::where('company_id', $this->company->id)
                        ->where('lname', $training->platform->type)
                        ->first();

                    // Créer l'assignation
                    list($user_training, $assigned_training) = $this->store_template($training, $user, $start_date, $end_date, $trainer);

                    $assigned_count++;

                    // Envoyer un email de notification si configuré
                    if (config('app.send_training_emails', true)) {
                        if (!$user->isInactive()) {
                            dispatch(new GroupTrainingEmailJob('new_training', $user, 'employer'));
                        } else {
                            $user->flashInactiveNotificationSkipped();
                        }
                    }

                } catch (\Exception $e) {
                    $skipped_count++;
                    \Log::error('Erreur lors de l\'assignation de formation par employeur: ' . $e->getMessage());
                }
            }
        }

        $message = $is_future
            ? __('app.trainings_queued_for_future_date')
            : __('app.trainings_queued_message_info');

        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * create_filters_group - Assigner des formations en groupe aux utilisateurs selon des filtres avancés
     */
    public function create_filters_group($locale, $category_id, Request $request)
    {
            
        \Log::info('=== DÉBUT create_filters_group ===');
        \Log::info('URL complète:', ['url' => $request->fullUrl()]);
        \Log::info('Paramètres de route:', ['category_id' => $category_id]);
        \Log::info('Paramètres de requête:', ['query_params' => $request->query()]);

        $data = array();

        // Préférer le paramètre de route, fallback sur la requête
        $category_id = $category_id ?? $request->category_id;
        $department_id = $request->query('department_id');
        $subdepartment_id = $request->query('subdepartment_id');
        $employer_id = $request->query('employer_id');
        $position_id = $request->query('position_id');

        $location_id = $request->query('location_id');
        $section_id = $request->query('section_id');
        $team_id = $request->query('team_id');
        $employee_category_id = $request->query('employee_category_id');
        $birth_place_id = $request->query('birth_place_id');
        $minority_id = $request->query('minority_id');
        $gender = $request->query('gender');
        $language_id = $request->query('language_id');
        $work_status = $request->query('work_status');
        $all_active = $request->query('all_active');

        \Log::info('create_filters_group appelée', [
            'category_id' => $category_id,
            'department_id' => $department_id,
            'subdepartment_id' => $subdepartment_id,
            'employer_id' => $employer_id,
            'position_id' => $position_id,

            'location_id' => $location_id,
            'section_id' => $section_id,
            'team_id' => $team_id,
            'employee_category_id' => $employee_category_id,
            'birth_place_id' => $birth_place_id,
            'minority_id' => $minority_id,
            'gender' => $gender,
            'language_id' => $language_id,
            'work_status' => $work_status,
            'all_query_params' => $request->query(),
            'user_id' => auth()->id(),
            'company_id' => $this->company->id ?? 'non défini'
        ]);

        $category = Category::find($category_id);

        \Log::info('Catégorie recherchée', [
            'category_id' => $category_id,
            'category_found' => $category ? 'oui' : 'non',
            'category_name' => $category ? $category->name : 'non trouvée'
        ]);

        if ($category)
        {
            // Construire la requête pour récupérer les utilisateurs selon les filtres
            $usersQuery = User::where('company_id', $this->company->id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

            // Appliquer tous les filtres
            if ($department_id) {
                $usersQuery->where('department_id', $department_id);
            }
            if ($subdepartment_id) {
                $usersQuery->where('subdepartment_id', $subdepartment_id);
            }
            if ($employer_id) {
                $usersQuery->where('employer_id', $employer_id);
            }
            if ($position_id) {
                $usersQuery->where('work_id', $position_id);
            }
            if ($location_id) {
                $usersQuery->where('location_id', $location_id);
            }
            if ($employer_id) {
                $usersQuery->where('employer_id', $employer_id);
            }
            if ($section_id) {
                $usersQuery->where('section_id', $section_id);
            }
            if ($team_id) {
                $usersQuery->where('team_id', $team_id);
            }
            if ($employee_category_id) {
                $usersQuery->where('employe_category_id', $employee_category_id);
            }
            if ($birth_place_id) {
                $usersQuery->where('place_of_birth_id', $birth_place_id);
            }
            if ($minority_id !== null && $minority_id !== '') {
                $usersQuery->where('minority', $minority_id);
            }
            if ($gender !== null && $gender !== '') {
                $usersQuery->where('sex', $gender);
            }
            if ($language_id) {
                $usersQuery->where('lang', $language_id);
            }
            if ($work_status !== null && $work_status !== '') {
                $usersQuery->where('job_status', $work_status);
            }

            $users = $usersQuery->orderBy('fname', 'ASC')
                ->orderBy('lname', 'ASC')
                ->get();

            // Définir les catégories de formulaires et reports
            $form_category_ids = [7, 9];
            $report_category_ids = [8];

            // Récupérer les formations, formulaires ou reports disponibles pour cette catégorie
            if (in_array((int) $category_id, $form_category_ids)) {
                $trainings = Form::select('forms.*')
                    ->where('forms.category_id', $category->id)
                    ->where('forms.company_id', $this->company->id)
                    ->where('forms.is_archived', 0)
                    ->orderBy('forms.name', 'ASC')
                    ->get();
            } elseif (in_array((int) $category_id, $report_category_ids)) {
                $trainings = Report::select('reports.*')
                    ->where('reports.company_id', $this->company->id)
                    ->where('reports.is_archived', 0)
                    ->orderBy('reports.name', 'ASC')
                    ->get();
            } else {
                $trainings = Training::select('training.*')
                    ->where('training.category_id', $category->id)
                    ->where('training.company_id', $this->company->id)
                    ->where('training.is_archived', 0)
                    ->where('training.active', 1)
                    ->where('training.paid', 0)
                    ->where('training.platform_id', 1)
                    // ->where('training.disable', 0)
                    ->orderBy('training.name', 'ASC')
                    ->get();
            }

            // Récupérer les informations des filtres pour l'affichage
            $filters_info = [];
            if ($department_id) {
                $department = Department::find($department_id);
                $filters_info[] = __('app.department') . ': ' . ($department ? $department->name : 'N/A');
           }
            if ($subdepartment_id) {
                $subdepartment = Subdepartment::find($subdepartment_id);
                 $filters_info[] = __('app.subdepartment') . ': ' . ($subdepartment ? $subdepartment->name : 'N/A');
            }
                if ($employer_id) {
                $employer = Employer::find($employer_id);
                $filters_info[] = __('app.employer') . ': ' . ($employer ? $employer->name : 'N/A');
            }
            if ($position_id) {
                $position = Work::find($position_id);
                $filters_info[] = __('app.position') . ': ' . ($position ? $position->name : 'N/A');
            }

            if ($location_id) {
                $location = Location::find($location_id);
                $filters_info[] = __('app.location') . ': ' . ($location ? $location->name : 'N/A');
            }
            if ($section_id) {
                $section = Section::find($section_id);
                $filters_info[] = __('app.section') . ': ' . ($section ? $section->name : 'N/A');
            }
            if ($team_id) {
                $team = Team::find($team_id);
                $filters_info[] = __('app.team') . ': ' . ($team ? $team->name : 'N/A');
            }
            if ($employee_category_id) {
                $employeeCategory = EmployeCategory::find($employee_category_id);
                $filters_info[] = __('app.employee_category') . ': ' . ($employeeCategory ? $employeeCategory->name : 'N/A');
            }
            if ($birth_place_id) {
                $birthPlace = PlaceOfBirth::find($birth_place_id);
                $filters_info[] = __('app.birth_place') . ': ' . ($birthPlace ? $birthPlace->name : 'N/A');
            }
            if ($minority_id !== null && $minority_id !== '') {
                $minorityText = $minority_id == 1 ? __('app.yes') : __('app.no');
                $filters_info[] = __('app.minority') . ': ' . $minorityText;
            }
            if ($gender !== null && $gender !== '') {
                $genderText = match ((string) $gender) {
                    '0' => __('app.male'),
                    '1' => __('app.female'),
                    default => __('app.other'),
                };
                $filters_info[] = __('app.gender') . ': ' . $genderText;
            }
            if ($language_id) {
                $languageNames = [
                    'fr' => 'Français',
                    'en' => 'English',
                    'pt' => 'Português',
                    'es' => 'Español'
                ];
                $languageName = $languageNames[$language_id] ?? $language_id;
                $filters_info[] = __('app.language') . ': ' . $languageName;
            }
            if ($work_status !== null && $work_status !== '') {
                $workStatusText = match($work_status) {
                    '1' => __('app.permanent'),
                    '2' => __('app.permanent_part_time'),
                    '3' => __('app.temporary_full_time'),
                    '4' => __('app.temporary_part_time'),
                    default => $work_status
                };
                $filters_info[] = __('app.work_status') . ': ' . $workStatusText;
            }
            if ($all_active) {
                $filters_info[] = __('app.all_active_users');
            }

            $data["category"] = $category;
            $data["users"] = $users;
            $data["trainings"] = $trainings;
            $data["user_count"] = $users->count();
            $data["filters_info"] = $filters_info;
            $data["department_id"] = $department_id;
            $data["subdepartment_id"] = $subdepartment_id;
            $data["employer_id"] = $employer_id;
            $data["position_id"] = $position_id;

            $data["location_id"] = $location_id;
            $data["section_id"] = $section_id;
            $data["team_id"] = $team_id;
            $data["employee_category_id"] = $employee_category_id;
            $data["birth_place_id"] = $birth_place_id;
            $data["minority_id"] = $minority_id;
            $data["gender"] = $gender;
            $data["language_id"] = $language_id;
            $data["work_status"] = $work_status;
        }
        else
        {
            \Log::error('=== ERREUR create_filters_group - Catégorie non trouvée ===', ['category_id' => $category_id]);

            $this->not_found();
        }
        \Log::info('=== FIN create_filters_group - Retour de la vue ===');

        return view('training.user-training.create-filters-group', $data);
    }

    /**
     * create_job_itinerary_group - Assigner des itinéraires de travail en groupe aux utilisateurs
     */
    public function create_job_itinerary_group(Request $request, $group_id, $category_id)
    {
        $data = array();

        $group = Group::find($group_id);
        $category = Category::find($category_id);

        if (!$group || !$category) {
            $this->not_found();
        }

        // Récupérer les utilisateurs du groupe
        $users = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->whereHas('user_groups', function($query) use ($group_id) {
                $query->where('group_id', $group_id);
            })
            ->get();

        // Récupérer tous les itinéraires de travail disponibles
        $jobItineraries = JobTrainingGroup::where('company_id', $this->company->id)
            ->visibleToUser($this->user)
            ->orderBy('name', 'ASC')
            ->get();

        $data["group"] = $group;
        $data["category"] = $category;
        $data["users"] = $users;
        $data["job_itineraries"] = $jobItineraries;
        $data["user_count"] = $users->count();
        $data["create_title"] = "assign_job_itinerary_to_user";
        $data["create_add_title"] = "add_job_itinerary";
        $data["create_select_title"] = "job_itinerary";
        $data["type"] = "job_itinerary";

        return view('training.user-training.create-job-itinerary-group', $data);
    }

    /**
     * store_job_itinerary_group - Sauvegarder l'assignation d'itinéraires de travail en groupe
     */
    public function store_job_itinerary_group(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'category_id' => 'required',
            'job_itinerary_id' => 'required|array|min:1'
        ];
        $request->validate($validation);

        $category_id = $request->category_id;
        $job_itinerary_ids = $request->job_itinerary_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $group_id = $request->group_id;

        $category = Category::find($category_id);
        $group = Group::find($group_id);

        if (!$category || !$group) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_data'));
        }

        // Récupérer les utilisateurs du groupe
        $users = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->whereHas('user_groups', function($query) use ($group_id) {
                $query->where('group_id', $group_id);
            })
            ->get();

        $success_count = 0;
        $error_count = 0;

        foreach ($job_itinerary_ids as $job_itinerary_id) {
            $jobItinerary = JobTrainingGroup::find($job_itinerary_id);

            if (!$jobItinerary) {
                continue;
            }

            // Récupérer toutes les formations du groupe d'itinéraire directement depuis job_training_selection
            // pour s'assurer de récupérer toutes les formations liées au groupe
            $trainings = Training::join('job_training_selection', 'training.id', '=', 'job_training_selection.training_id')
                ->where('job_training_selection.job_training_group_id', $job_itinerary_id)
                ->where('training.company_id', $this->company->id)
                ->where('training.is_archived', 0)
                ->where('training.active', 1)
                ->where('training.disable', 0)
                ->select('training.*')
                ->get();

            foreach ($users as $user) {
                foreach ($trainings as $training) {
                    // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                    $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                        ->where('training_id', $training->id)
                        ->where('priority', 2)
                        ->where('completed', 0)
                        ->first();

                    if ($existing_assignment) {
                        $error_count++;
                        continue;
                    }

                    $queue = new UserTrainingQueue();

                    $queue->user_id = $user->id;
                    $queue->category_id = $training->category_id;
                    $queue->training_id = $training->id;
                    $queue->date_start = $start_date;
                    $queue->date_due = $end_date;
                    $queue->training_group_id = $group_id;
                    $queue->job_training_group_id = $jobItinerary->id;
                    $queue->company_id = $this->company->id;
                    $queue->priority = 2;
                    $queue->completed = 0;
                    $queue->save();

                    $success_count++;
                }
            }
        }

        $message = $this->queuedAssignmentMessage($start_date);
        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * create_job_itinerary_filters - Assigner des itinéraires de travail aux utilisateurs selon des filtres avancés
     */
    public function create_job_itinerary_filters(Request $request, $category_id)
    {
        $data = array();

        $category = Category::find($category_id);

        if ($category) {
            // Récupérer tous les paramètres de filtres
            $department_id = $request->query('department_id');
            $subdepartment_id = $request->query('subdepartment_id');
            $employer_id = $request->query('employer_id');
            $position_id = $request->query('position_id');
            $location_id = $request->query('location_id');
            $section_id = $request->query('section_id');
            $team_id = $request->query('team_id');
            $employee_category_id = $request->query('employee_category_id');
            $birth_place_id = $request->query('birth_place_id');
            $minority_id = $request->query('minority_id');
            $gender = $request->query('gender');
            $language_id = $request->query('language_id');
            $work_status = $request->query('work_status');
            $all_active = $request->query('all_active');

            \Log::info('create_job_itinerary_filters appelée', [
                'category_id' => $category_id,
                'department_id' => $department_id,
                'subdepartment_id' => $subdepartment_id,
                'employer_id' => $employer_id,
                'position_id' => $position_id,
                'location_id' => $location_id,
                'section_id' => $section_id,
                'team_id' => $team_id,
                'employee_category_id' => $employee_category_id,
                'birth_place_id' => $birth_place_id,
                'minority_id' => $minority_id,
                'gender' => $gender,
                'language_id' => $language_id,
                'work_status' => $work_status
            ]);

            // Construire la requête pour récupérer les utilisateurs selon les filtres
            $usersQuery = User::where('company_id', $this->company->id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

            // Appliquer tous les filtres
            if ($department_id) {
                $usersQuery->where('department_id', $department_id);
            }
            if ($subdepartment_id) {
                $usersQuery->where('subdepartment_id', $subdepartment_id);
            }
            if ($employer_id) {
                $usersQuery->where('employer_id', $employer_id);
            }
            if ($position_id) {
                $usersQuery->where('work_id', $position_id);
            }
            if ($location_id) {
                $usersQuery->where('location_id', $location_id);
            }
            if ($section_id) {
                $usersQuery->where('section_id', $section_id);
            }
            if ($team_id) {
                $usersQuery->where('team_id', $team_id);
            }
            if ($employee_category_id) {
                $usersQuery->where('employe_category_id', $employee_category_id);
            }
            if ($birth_place_id) {
                $usersQuery->where('place_of_birth_id', $birth_place_id);
            }
            if ($minority_id !== null && $minority_id !== '') {
                $usersQuery->where('minority', $minority_id);
            }
            if ($gender !== null && $gender !== '') {
                $usersQuery->where('sex', $gender);
            }
            if ($language_id) {
                $usersQuery->where('lang', $language_id);
            }
            if ($work_status !== null && $work_status !== '') {
                $usersQuery->where('job_status', $work_status);
            }

            $users = $usersQuery->get();

            // Récupérer tous les itinéraires de travail disponibles
            $jobItineraries = JobTrainingGroup::where('company_id', $this->company->id)
                ->visibleToUser($this->user)
                ->orderBy('name', 'ASC')
                ->get();

            // Récupérer les informations des filtres pour l'affichage
            $filters_info = [];
            if ($department_id) {
                $department = Department::find($department_id);
                $filters_info[] = __('app.department') . ': ' . ($department ? $department->name : 'N/A');
            }
            if ($subdepartment_id) {
                $subdepartment = Subdepartment::find($subdepartment_id);
                $filters_info[] = __('app.subdepartment') . ': ' . ($subdepartment ? $subdepartment->name : 'N/A');
            }
            if ($employer_id) {
                $employer = Employer::find($employer_id);
                $filters_info[] = __('app.employer') . ': ' . ($employer ? $employer->name : 'N/A');
            }
            if ($position_id) {
                $position = Work::find($position_id);
                $filters_info[] = __('app.position') . ': ' . ($position ? $position->name : 'N/A');
            }
            if ($location_id) {
                $location = Location::find($location_id);
                $filters_info[] = __('app.location') . ': ' . ($location ? $location->name : 'N/A');
            }
            if ($section_id) {
                $section = Section::find($section_id);
                $filters_info[] = __('app.section') . ': ' . ($section ? $section->name : 'N/A');
            }
            if ($team_id) {
                $team = Team::find($team_id);
                $filters_info[] = __('app.team') . ': ' . ($team ? $team->name : 'N/A');
            }
            if ($employee_category_id) {
                $employeeCategory = EmployeCategory::find($employee_category_id);
                $filters_info[] = __('app.employee_category') . ': ' . ($employeeCategory ? $employeeCategory->name : 'N/A');
            }
            if ($birth_place_id) {
                $birthPlace = PlaceOfBirth::find($birth_place_id);
                $filters_info[] = __('app.birth_place') . ': ' . ($birthPlace ? $birthPlace->name : 'N/A');
            }
            if ($minority_id !== null && $minority_id !== '') {
                $minorityText = $minority_id == 1 ? __('app.yes') : __('app.no');
                $filters_info[] = __('app.minority') . ': ' . $minorityText;
            }
            if ($gender !== null && $gender !== '') {
                $genderText = match ((string) $gender) {
                    '0' => __('app.male'),
                    '1' => __('app.female'),
                    default => __('app.other'),
                };
                $filters_info[] = __('app.gender') . ': ' . $genderText;
            }
            if ($language_id) {
                $languageNames = [
                    'fr' => 'Français',
                    'en' => 'English',
                    'pt' => 'Português',
                    'es' => 'Español'
                ];
                $languageName = $languageNames[$language_id] ?? $language_id;
                $filters_info[] = __('app.language') . ': ' . $languageName;
            }
            if ($work_status !== null && $work_status !== '') {
                $workStatusText = match($work_status) {
                    '1' => __('app.permanent'),
                    '2' => __('app.permanent_part_time'),
                    '3' => __('app.temporary_full_time'),
                    '4' => __('app.temporary_part_time'),
                    default => $work_status
                };
                $filters_info[] = __('app.work_status') . ': ' . $workStatusText;
            }
            if ($all_active) {
                $filters_info[] = __('app.all_active_users');
            }

            $data["category"] = $category;
            $data["users"] = $users;
            $data["job_itineraries"] = $jobItineraries;
            $data["user_count"] = $users->count();
            $data["filters_info"] = $filters_info;
            $data["department_id"] = $department_id;
            $data["subdepartment_id"] = $subdepartment_id;
            $data["employer_id"] = $employer_id;
            $data["position_id"] = $position_id;
            $data["location_id"] = $location_id;
            $data["section_id"] = $section_id;
            $data["team_id"] = $team_id;
            $data["employee_category_id"] = $employee_category_id;
            $data["birth_place_id"] = $birth_place_id;
            $data["minority_id"] = $minority_id;
            $data["gender"] = $gender;
            $data["language_id"] = $language_id;
            $data["work_status"] = $work_status;
            $data["create_title"] = "assign_job_itinerary_to_user";
            $data["create_add_title"] = "add_job_itinerary";
            $data["create_select_title"] = "job_itinerary";
            $data["type"] = "job_itinerary";
        }
        else
        {
            \Log::error('=== ERREUR create_job_itinerary_filters - Catégorie non trouvée ===', ['category_id' => $category_id]);
            $this->not_found();
        }

        return view('training.user-training.create-job-itinerary-filters', $data);
    }

    /**
     * store_job_itinerary_filters - Sauvegarder l'assignation d'itinéraires de travail par filtres
     */
    public function store_job_itinerary_filters(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'category_id' => 'required',
            'job_itinerary_id' => 'required|array|min:1'
        ];
        $request->validate($validation);

        $category_id = $request->category_id;
        $job_itinerary_ids = $request->job_itinerary_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $department_id = $request->department_id;
        $subdepartment_id = $request->subdepartment_id;
        $employer_id = $request->employer_id;
        $position_id = $request->position_id;
        $location_id = $request->location_id;
        $section_id = $request->section_id;
        $team_id = $request->team_id;
        $employee_category_id = $request->employee_category_id;
        $birth_place_id = $request->birth_place_id;
        $minority_id = $request->minority_id;
        $gender = $request->gender;
        $language_id = $request->language_id;
        $work_status = $request->work_status;

        $category = Category::find($category_id);

        if (!$category) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_data'));
        }

        // Construire la requête pour récupérer les utilisateurs selon les filtres
        $usersQuery = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

        // Appliquer tous les filtres
        if ($department_id) {
            $usersQuery->where('department_id', $department_id);
        }
        if ($subdepartment_id) {
            $usersQuery->where('subdepartment_id', $subdepartment_id);
        }
        if ($employer_id) {
            $usersQuery->where('employer_id', $employer_id);
        }
        if ($position_id) {
            $usersQuery->where('work_id', $position_id);
        }
        if ($location_id) {
            $usersQuery->where('location_id', $location_id);
        }
        if ($section_id) {
            $usersQuery->where('section_id', $section_id);
        }
        if ($team_id) {
            $usersQuery->where('team_id', $team_id);
        }
        if ($employee_category_id) {
            $usersQuery->where('employe_category_id', $employee_category_id);
        }
        if ($birth_place_id) {
            $usersQuery->where('place_of_birth_id', $birth_place_id);
        }
        if ($minority_id !== null && $minority_id !== '') {
            $usersQuery->where('minority', $minority_id);
        }
        if ($gender !== null && $gender !== '') {
            $usersQuery->where('sex', $gender);
        }
        if ($language_id) {
            $usersQuery->where('lang', $language_id);
        }
        if ($work_status !== null && $work_status !== '') {
            $usersQuery->where('job_status', $work_status);
        }

        $users = $usersQuery->get();
        $success_count = 0;
        $error_count = 0;
        $is_future = $this->isFutureAssignmentDate($start_date);

        foreach ($job_itinerary_ids as $job_itinerary_id) {
            $jobItinerary = JobTrainingGroup::find($job_itinerary_id);

            if (!$jobItinerary) {
                continue;
            }

            $trainings = $jobItinerary->trainings;

            foreach ($users as $user) {
                foreach ($trainings as $training) {
                    try {
                        $data_user_training = [
                            'job_training_group_id' => $jobItinerary->id,
                        ];

                        if ($is_future) {
                            if ($this->enqueueAssignment($user, $training, $start_date, $end_date, 2, $data_user_training)) {
                                $success_count++;
                            } else {
                                $error_count++;
                            }
                            continue;
                        }

                        $this->store_template($training, $user, $start_date, $end_date, null, $data_user_training);
                        $success_count++;
                    } catch (\Exception $e) {
                        \Log::error('Erreur lors de l\'assignation d\'itinéraire de travail par filtres', [
                            'user_id' => $user->id,
                            'training_id' => $training->id,
                            'error' => $e->getMessage()
                        ]);
                        $error_count++;
                    }
                }
            }
        }

        $message = $is_future
            ? __('app.trainings_queued_for_future_date')
            : __('app.trainings_queued_message_info');

        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * test_filters_group - Méthode de test pour vérifier l'accès à la route
     */
    public function test_filters_group(Request $request, $category_id)
    {
        \Log::info('=== TEST create_filters_group ===');
        \Log::info('Category ID:', ['category_id' => $category_id]);
        \Log::info('User ID:', ['user_id' => auth()->id()]);
        \Log::info('Company ID:', ['company_id' => $this->company->id ?? 'non défini']);

        $category = Category::find($category_id);
        \Log::info('Category found:', ['found' => $category ? 'yes' : 'no']);

        return response()->json([
            'success' => true,
            'message' => 'Route accessible',
            'category_id' => $category_id,
            'category_found' => $category ? 'yes' : 'no',
            'user_id' => auth()->id(),
            'company_id' => $this->company->id ?? 'non défini'
        ]);
    }

    /**
     * solo training  by filters, ok
     */
    public function store_filters_group(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'category_id' => 'required',
            'training_id' => 'required|array'
        ];
        $request->validate($validation);

        $category_id = $request->category_id;
        $training_ids = $request->training_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $department_id = $request->department_id;
        $subdepartment_id = $request->subdepartment_id;
        $employer_id = $request->employer_id;
        $position_id = $request->position_id;

        $location_id = $request->location_id;
        $section_id = $request->section_id;
        $team_id = $request->team_id;
        $employee_category_id = $request->employee_category_id;
        $birth_place_id = $request->birth_place_id;
        $minority_id = $request->minority_id;
        $gender = $request->gender;
        $language_id = $request->language_id;
        $work_status = $request->work_status;

        $category = Category::find($category_id);

        if (!$category) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_category'));
        }

        // Construire la requête pour récupérer les utilisateurs selon les filtres
        $usersQuery = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

        // Appliquer tous les filtres
        if ($department_id) {
            $usersQuery->where('department_id', $department_id);
        }
        if ($subdepartment_id) {
            $usersQuery->where('subdepartment_id', $subdepartment_id);
        }
        if ($employer_id) {
            $usersQuery->where('employer_id', $employer_id);
        }
        if ($position_id) {
            $usersQuery->where('work_id', $position_id);
        }

        if ($location_id) {
            $usersQuery->where('location_id', $location_id);
        }
        if ($section_id) {
            $usersQuery->where('section_id', $section_id);
        }
        if ($team_id) {
            $usersQuery->where('team_id', $team_id);
        }
        if ($employee_category_id) {
            $usersQuery->where('employe_category_id', $employee_category_id);
        }
        if ($birth_place_id) {
            $usersQuery->where('place_of_birth_id', $birth_place_id);
        }
        if ($minority_id !== null && $minority_id !== '') {
            $usersQuery->where('minority', $minority_id);
        }
        if ($gender !== null && $gender !== '') {
            $usersQuery->where('sex', $gender);
        }
        if ($language_id) {
            $usersQuery->where('lang', $language_id);
        }
        if ($work_status !== null && $work_status !== '') {
            $usersQuery->where('job_status', $work_status);
        }

        $users = $usersQuery->get();

        if ($users->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_users_match_filters'));
        }

        // Définir les catégories de formulaires et reports
        $form_category_ids = [7, 9];
        $report_category_ids = [8];
        $is_form_category = in_array((int) $category_id, $form_category_ids);
        $is_report_category = in_array((int) $category_id, $report_category_ids);

        // Récupérer les formations, formulaires ou reports sélectionnés
        if ($is_form_category) {
            $trainings = Form::whereIn('id', $training_ids)
                ->where('category_id', $category->id)
                ->where('company_id', $this->company->id)
                ->where('is_archived', 0)
                ->get();
        } elseif ($is_report_category) {
            $trainings = Report::whereIn('id', $training_ids)
                ->where('company_id', $this->company->id)
                ->where('is_archived', 0)
                ->get();
        } else {
            $trainings = Training::whereIn('id', $training_ids)
                ->where('category_id', $category->id)
                ->where('company_id', $this->company->id)
                ->where('is_archived', 0)
                ->where('active', 1)
                // ->where('disable', 0)
                ->get();
        }

        if ($trainings->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_valid_trainings_selected'));
        }

        $assigned_count = 0;
        $skipped_count = 0;

        \Log::info('Début assignation par filtres', [
            'users_count' => $users->count(),
            'trainings_count' => $trainings->count(),
            'start_date' => $start_date,
            'end_date' => $end_date,
            'training_ids' => $training_ids,
            'is_form_category' => $is_form_category,
            'is_report_category' => $is_report_category,
        ]);

        foreach ($users as $user) {
            \Log::info('Traitement utilisateur', ['user_id' => $user->id, 'user_name' => $user->fname . ' ' . $user->lname]);
            foreach ($trainings as $training) {
                 \Log::info('Traitement formation', ['training_id' => $training->id, 'training_name' => $training->name]);
                // Vérifier si l'élément n'est pas déjà assigné à cet utilisateur
                $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('category_id', $category->id)
                    ->where('priority', 2)
                    ->where('completed', 0)
                    ->first();

                if ($existing_assignment) {
                    \Log::info('Formation déjà assignée, ignorée', [
                        'user_id' => $user->id,
                        'training_id' => $training->id,
                        'existing_assignment_id' => $existing_assignment->id
                    ]);
                    $skipped_count++;
                    continue;
                }

                try {
                    // Créer l'assignation
                    $queue = new UserTrainingQueue();
                    $queue->user_id = $user->id;
                    $queue->category_id = $category->id;
                    // Pour formulaires/reports, training_id stocke l'ID du formulaire/report
                    $queue->training_id = $training->id;
                    $queue->date_start = $start_date;
                    $queue->date_due = $end_date;
                    $queue->training_group_id = 0;
                    $queue->job_training_group_id = 0;
                    $queue->company_id = $this->company->id;
                    $queue->priority = 2;
                    $queue->completed = 0;
                    $queue->save();

                    $assigned_count++;

                    // Les notifications sont envoyées à 20h par AssignQueuedTrainings
                    // lors de l'assignation réelle, pas à la mise en file.

                } catch (\Exception $e) {
                    $skipped_count++;
                    \Log::error('Erreur lors de l\'assignation de formation par filtres: ' . $e->getMessage());
                }
            }
        }
        if ($assigned_count > 0 && !$is_form_category && !$is_report_category) {
            LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
        }

        \Log::info('Fin assignation par filtres', [
            'assigned_count' => $assigned_count,
            'skipped_count' => $skipped_count
        ]);

        // Construire le message avec les filtres appliqués
        $filters_text = [];
        if ($department_id) {
            $department = Department::find($department_id);
            $filters_text[] = 'Département: ' . ($department ? $department->name : 'N/A');
        }
        if ($subdepartment_id) {
            $subdepartment = Subdepartment::find($subdepartment_id);
            $filters_text[] = 'Sous-département: ' . ($subdepartment ? $subdepartment->name : 'N/A');
        }
        if ($location_id) {
            $location = Location::find($location_id);
            $filters_text[] = 'Emplacement: ' . ($location ? $location->name : 'N/A');
        }
        if ($employer_id) {
            $employer = Employer::find($employer_id);
            $filters_text[] = 'Employeur: ' . ($employer ? $employer->name : 'N/A');
        }

        $filters_summary = implode(', ', $filters_text);

        $message = $this->queuedAssignmentMessage($start_date);

        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * retake_exam
     */
    public function retake_exam(Request $request)
    {
        $id = $request->id;
        $user_training = UserTraining::find($id);

        if ($user_training)
        {
            $this->check_company($user_training);

            $count_total = 0;
            $count_exam = 0;
            foreach ($user_training->track_records as $track_record)
            {
                if ($track_record->module->type == 'Exam')
                {
                    $track_record->answer_points = -1;
                    $track_record->duration = 0;
                    $track_record->save();

                    $count_exam++;
                }
                $count_total++;
            }

            if ($count_exam)
            {
                foreach ($user_training->user_training_modules as $user_training_module)
                {
                    if ($user_training_module->type == 'Exam')
                    {
                        $user_training_module->completion_date = null;
                        $user_training_module->save();
                    }
                }

                $user_training->progress = $user_training->progress - 1;
                $user_training->save();
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * create_user_training_group - Assigner un groupe de formations à un groupe d'utilisateurs
     */
    public function create_user_training_group(Request $request)
    {
        $data = array();

        $user_group_id = $request->user_group_id;
        $training_group_id = $request->training_group_id;

        $userGroup = Group::find($user_group_id);
        $trainingGroup = TrainingGroup::find($training_group_id);

        if ($userGroup && $trainingGroup)
        {
            // Vérifier que le groupe d'utilisateurs appartient à la compagnie
            if ($userGroup->company_id && $userGroup->company_id != $this->company->id) {
                $this->not_found();
            }

            // Vérifier que le groupe de formations appartient à la compagnie
            if ($trainingGroup->company_id && $trainingGroup->company_id != $this->company->id) {
                $this->not_found();
            }

            // Récupérer tous les utilisateurs du groupe
            $users = $userGroup->users()
                ->where('company_id', $this->company->id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
                ->orderBy('fname', 'ASC')
                ->orderBy('lname', 'ASC')
                ->get();

            // Récupérer toutes les formations du groupe sélectionné directement depuis training_selection
            // pour s'assurer de récupérer toutes les formations liées au groupe
            $trainings = Training::join('training_selection', 'training.id', '=', 'training_selection.training_id')
                ->where('training_selection.training_group_id', $trainingGroup->id)
                ->where('training.company_id', $this->company->id)
                ->where('training.is_archived', 0)
                ->where('training.active', 1)
                ->where('training.disable', 0)
                ->orderBy('training.name', 'ASC')
                ->select('training.*')
                ->get();

            $data["userGroup"] = $userGroup;
            $data["trainingGroup"] = $trainingGroup;
            $data["users"] = $users;
            $data["trainings"] = $trainings;
            $data["user_count"] = $users->count();
            $data["training_count"] = $trainings->count();
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.create-user-training-group', $data);
    }

    /**
     * store_user_training_group - Assigner un groupe de formations à un groupe d'utilisateurs
     */
    public function store_user_training_group(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'user_group_id' => 'required',
            'training_group_id' => 'required'
        ];
        $request->validate($validation);

        $user_group_id = $request->user_group_id;
        $training_group_id = $request->training_group_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $userGroup = Group::find($user_group_id);
        $trainingGroup = TrainingGroup::find($training_group_id);

        if (!$userGroup || !$trainingGroup) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_group'));
        }

        // Vérifier que le groupe d'utilisateurs appartient à la compagnie
        if ($userGroup->company_id && $userGroup->company_id != $this->company->id) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.unauthorized_access'));
        }

        // Vérifier que le groupe de formations appartient à la compagnie
        if ($trainingGroup->company_id && $trainingGroup->company_id != $this->company->id) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.unauthorized_access'));
        }

        // Récupérer tous les utilisateurs du groupe
        $users = $userGroup->users()
            ->where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->get();

        if ($users->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_users_in_group'));
        }

        // Récupérer toutes les formations du groupe sélectionné directement depuis training_selection
        // pour s'assurer de récupérer toutes les formations liées au groupe
        $trainings = Training::join('training_selection', 'training.id', '=', 'training_selection.training_id')
            ->where('training_selection.training_group_id', $training_group_id)
            ->where('training.company_id', $this->company->id)
            ->where('training.is_archived', 0)
            ->where('training.active', 1)
            ->where('training.disable', 0)
            ->select('training.*')
            ->get();

        if ($trainings->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_trainings_in_group'));
        }

        $assigned_count = 0;
        $skipped_count = 0;
        $is_future = $this->isFutureAssignmentDate($start_date);

        // Log pour diagnostic
        \Log::info('Début assignation groupe de formations', [
            'user_group_id' => $user_group_id,
            'training_group_id' => $training_group_id,
            'users_count' => $users->count(),
            'trainings_count' => $trainings->count(),
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);

        DB::beginTransaction();
        try {
            foreach ($users as $user) {
                \Log::info('Traitement utilisateur', ['user_id' => $user->id, 'user_name' => $user->fname . ' ' . $user->lname]);

                $user_assigned_count = 0;

                foreach ($trainings as $training) {
                    \Log::info('Traitement formation', ['training_id' => $training->id, 'training_name' => $training->name]);

                    // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                    $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                        ->where('training_id', $training->id)
                        ->where('priority', 2)
                        ->where('completed', 0)
                        ->first();

                    if ($existing_assignment) {
                        \Log::info('Formation déjà assignée, ignorée', [
                            'user_id' => $user->id,
                            'training_id' => $training->id,
                            'existing_assignment_id' => $existing_assignment->id
                        ]);
                        $skipped_count++;
                        continue;
                    }

                    if ($is_future) {
                        if ($this->enqueueAssignment($user, $training, $start_date, $end_date, 2, [
                            'training_group_id' => $training_group_id,
                        ])) {
                            $assigned_count++;
                            $user_assigned_count++;
                        } else {
                            $skipped_count++;
                        }
                        continue;
                    }

                    // Récupérer le formateur par défaut
                    $trainer = Trainer::where('company_id', $this->company->id)
                        ->where('lname', $training->platform->type)
                        ->first();

                    \Log::info('Formateur trouvé', [
                        'trainer_id' => $trainer ? $trainer->id : null,
                        'trainer_name' => $trainer ? $trainer->fname . ' ' . $trainer->lname : 'Non trouvé',
                        'platform_type' => $training->platform->type ?? 'Non défini'
                    ]);

                    // Créer l'assignation
                    list($user_training, $assigned_training) = $this->store_template($training, $user, $start_date, $end_date, $trainer);

                    \Log::info('Assignation créée avec succès', [
                        'user_training_id' => $user_training->id,
                        'assigned_training_id' => $assigned_training->id
                    ]);

                    $assigned_count++;
                    $user_assigned_count++;
                }

                // Une seule notification par utilisateur (pas une par formation du groupe)
                if (!$is_future && $user_assigned_count > 0 && config('app.send_training_emails', true)) {
                    if (!$user->isInactive()) {
                        dispatch(new GroupTrainingEmailJob('new_training', $user, 'group'));
                    } else {
                        $user->flashInactiveNotificationSkipped();
                    }
                }
            }

            \Log::info('Fin assignation groupe de formations', [
                'assigned_count' => $assigned_count,
                'skipped_count' => $skipped_count
            ]);

            DB::commit();

            $message = $is_future
                ? __('app.trainings_queued_for_future_date')
                : __('app.training_group_assigned_to_user_group', [
                    'assigned' => $assigned_count,
                    'skipped' => $skipped_count,
                    'user_group' => $userGroup->name,
                    'training_group' => $trainingGroup->name
                ]);

            return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur lors de l\'assignation de groupe de formations: ' . $e->getMessage());

            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.assignment_error'));
        }
    }

    /**
     * select_training_group - Page de sélection des groupes de formations pour un groupe d'utilisateurs
     */
    public function select_training_group(Request $request)
    {
        $data = array();

        $user_group_id = $request->user_group_id;

        $userGroup = Group::find($user_group_id);

        if ($userGroup)
        {
            // Vérifier que le groupe d'utilisateurs appartient à la compagnie
            if ($userGroup->company_id && $userGroup->company_id != $this->company->id) {
                $this->not_found();
            }

            // Récupérer tous les utilisateurs du groupe
            $users = $userGroup->users()
                ->where('company_id', $this->company->id)
                ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
                ->orderBy('fname', 'ASC')
                ->orderBy('lname', 'ASC')
                ->get();

            // Récupérer tous les groupes de formations disponibles
            $trainingGroups = TrainingGroup::where('company_id', $this->company->id)
                ->visibleToUser($this->user)
                ->orderBy('name', 'ASC')
                ->get()
                ->map(function($trainingGroup) {
                    // Compter directement dans la table training_selection pour avoir le nombre exact
                    $trainingCount = TrainingSelection::where('training_group_id', $trainingGroup->id)
                        ->count();
                    $trainingGroup->training_count = $trainingCount;
                    return $trainingGroup;
                });

            $data["userGroup"] = $userGroup;
            $data["users"] = $users;
            $data["trainingGroups"] = $trainingGroups;
            $data["user_count"] = $users->count();
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-training.select-training-group', $data);
    }

    /**
     * group training for user group, ok2
     */
    public function storeUserTrainingGroup(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required|date',
            'user_group_id' => 'required|exists:groups,id',
            'training_group_id' => 'required|exists:training_group,id'
        ];

        $request->validate($validation);

        $user_group_id = $request->user_group_id;
        $training_group_id = $request->training_group_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $userGroup = Group::find($user_group_id);
        $trainingGroup = TrainingGroup::find($training_group_id);

        if (!$userGroup || !$trainingGroup) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_group'));
        }

        // Vérifier que le groupe d'utilisateurs appartient à la compagnie
        if ($userGroup->company_id && $userGroup->company_id != $this->company->id) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.unauthorized_access'));
        }

        // Vérifier que le groupe de formations appartient à la compagnie
        if ($trainingGroup->company_id && $trainingGroup->company_id != $this->company->id) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.unauthorized_access'));
        }

        // Récupérer tous les utilisateurs du groupe
        $users = $userGroup->users()
            ->where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->get();

        if ($users->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_users_in_group'));
        }

        // Récupérer toutes les formations du groupe sélectionné directement depuis training_selection
        // pour s'assurer de récupérer toutes les formations liées au groupe
        $trainings = Training::join('training_selection', 'training.id', '=', 'training_selection.training_id')
            ->where('training_selection.training_group_id', $training_group_id)
            ->where('training.company_id', $this->company->id)
            ->where('training.is_archived', 0)
            ->where('training.active', 1)
            ->select('training.*')
            ->get();

        if ($trainings->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_trainings_in_group'));
        }

        $assigned_count = 0;
        $skipped_count = 0;

        DB::beginTransaction();
        try {
            foreach ($users as $user) {
                foreach ($trainings as $training) {
                    // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                    $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                        ->where('training_id', $training->id)
                        ->where('priority', 2)
                        ->where('completed', 0)
                        ->first();

                    if ($existing_assignment) {
                        $skipped_count++;
                        continue;
                    }

                    // Récupérer le formateur par défaut
                    $trainer = Trainer::where('company_id', $this->company->id)
                        ->where('lname', $training->platform->type)
                        ->first();

                    // Créer l'assignation
                    $queue = new UserTrainingQueue();
                    $queue->user_id = $user->id;
                    $queue->category_id = $training->category_id;
                    $queue->training_id = $training->id;
                    $queue->date_start = $start_date;
                    $queue->date_due = $end_date;
                    $queue->training_group_id = $training_group_id;
                    $queue->job_training_group_id = 0;
                    $queue->company_id = $this->company->id;
                    $queue->priority = 2;
                    $queue->completed = 0;
                    $queue->save();

                    $assigned_count++;


                }
            }

            DB::commit();
            if ($assigned_count > 0) {
                LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
            }

            $message = $this->queuedAssignmentMessage($start_date);

            return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur lors de l\'assignation de groupe de formations: ' . $e->getMessage());

            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.assignment_error'));
        }
    }

    /**
     * Affiche la sélection de groupe de formations par filtres multiples
     */
    public function select_training_group_filters(Request $request, $locale)
    {
        $department_id = $request->query('department_id');
        $subdepartment_id = $request->query('subdepartment_id');
        $employer_id = $request->query('employer_id');
        $position_id = $request->query('position_id');
        $location_id = $request->query('location_id');
        $section_id = $request->query('section_id');
        $team_id = $request->query('team_id');
        $employee_category_id = $request->query('employee_category_id');
        $birth_place_id = $request->query('birth_place_id');
        $minority_id = $request->query('minority_id');
        $gender = $request->query('gender');
        $language_id = $request->query('language_id');
        $work_status = $request->query('work_status');
        $all_active = $request->query('all_active');

        $trainingGroups = \App\Models\TrainingGroup::where('company_id', $this->company->id)
            ->visibleToUser($this->user)
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function($trainingGroup) {
                // Compter directement dans la table training_selection pour avoir le nombre exact
                $trainingCount = TrainingSelection::where('training_group_id', $trainingGroup->id)
                    ->count();
                $trainingGroup->training_count = $trainingCount;
                return $trainingGroup;
            });

        return view('training.user-training.select-training-group-filters', [
            'trainingGroups' => $trainingGroups,
            'department_id' => $department_id,
            'subdepartment_id' => $subdepartment_id,
            'employer_id' => $employer_id,
            'position_id' => $position_id,
            'location_id' => $location_id,
            'section_id' => $section_id,
            'team_id' => $team_id,
            'employee_category_id' => $employee_category_id,
            'birth_place_id' => $birth_place_id,
            'minority_id' => $minority_id,
            'gender' => $gender,
            'language_id' => $language_id,
            'work_status' => $work_status,
            'all_active' => $all_active,
        ]);
    }

    /**
     * group training for user group by filters, ok
     */
    public function store_training_group_filters(Request $request, $locale)
    {
        $validation = [
            'start_date' => 'required',
            'training_group_id' => 'required|exists:training_group,id'
        ];
        $request->validate($validation);

        $training_group_id = $request->training_group_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $department_id = $request->department_id;
        $subdepartment_id = $request->subdepartment_id;
        $employer_id = $request->employer_id;
        $position_id = $request->position_id;
        $location_id = $request->location_id;
        $section_id = $request->section_id;
        $team_id = $request->team_id;
        $employee_category_id = $request->employee_category_id;
        $birth_place_id = $request->birth_place_id;
        $minority_id = $request->minority_id;
        $gender = $request->gender;
        $language_id = $request->language_id;
        $work_status = $request->work_status;

        $trainingGroup = \App\Models\TrainingGroup::find($training_group_id);

        if (!$trainingGroup) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_training_group'));
        }

        // Construire la requête pour récupérer les utilisateurs selon les filtres
        $usersQuery = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

        // Appliquer tous les filtres
        if ($department_id) {
            $usersQuery->where('department_id', $department_id);
        }
        if ($subdepartment_id) {
            $usersQuery->where('subdepartment_id', $subdepartment_id);
        }
        if ($employer_id) {
            $usersQuery->where('employer_id', $employer_id);
        }
        if ($position_id) {
            $usersQuery->where('work_id', $position_id);
        }
        if ($location_id) {
            $usersQuery->where('location_id', $location_id);
        }
        if ($section_id) {
            $usersQuery->where('section_id', $section_id);
        }
        if ($team_id) {
            $usersQuery->where('team_id', $team_id);
        }
        if ($employee_category_id) {
            $usersQuery->where('employe_category_id', $employee_category_id);
        }
        if ($birth_place_id) {
            $usersQuery->where('place_of_birth_id', $birth_place_id);
        }
        if ($minority_id !== null && $minority_id !== '') {
            $usersQuery->where('minority', $minority_id);
        }
        if ($gender !== null && $gender !== '') {
            $usersQuery->where('sex', $gender);
        }
        if ($language_id) {
            $usersQuery->where('lang', $language_id);
        }
        if ($work_status !== null && $work_status !== '') {
            $usersQuery->where('job_status', $work_status);
        }

        $users = $usersQuery->get();

        if ($users->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_users_match_filters'));
        }

        // Récupérer les formations du groupe sélectionné directement depuis training_selection
        // pour s'assurer de récupérer toutes les formations liées au groupe
        $trainings = Training::join('training_selection', 'training.id', '=', 'training_selection.training_id')
            ->where('training_selection.training_group_id', $training_group_id)
            ->where('training.company_id', $this->company->id)
            ->where('training.is_archived', 0)
            ->where('training.active', 1)
            ->select('training.*')
            ->get();

        if ($trainings->isEmpty()) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.no_trainings_in_group'));
        }

        $assigned_count = 0;
        $skipped_count = 0;

        \Log::info('Début assignation de groupe de formations par filtres', [
            'training_group_id' => $training_group_id,
            'training_group_name' => $trainingGroup->name,
            'users_count' => $users->count(),
            'trainings_count' => $trainings->count(),
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);

        foreach ($users as $user) {
            \Log::info('Traitement utilisateur', ['user_id' => $user->id, 'user_name' => $user->fname . ' ' . $user->lname]);
            foreach ($trainings as $training) {
                \Log::info('Traitement formation', ['training_id' => $training->id, 'training_name' => $training->name]);
                // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('priority', 2)
                    ->where('completed', 0)
                    ->first();

                if ($existing_assignment) {
                    \Log::info('Formation déjà assignée, ignorée', [
                        'user_id' => $user->id,
                        'training_id' => $training->id,
                        'existing_assignment_id' => $existing_assignment->id
                    ]);
                    $skipped_count++;
                    continue;
                }

                try {
                    // Récupérer le formateur par défaut
                    $trainer = Trainer::where('company_id', $this->company->id)
                        ->where('lname', $training->platform->type)
                        ->first();

                    \Log::info('Formateur trouvé', [
                        'trainer_id' => $trainer ? $trainer->id : null,
                        'trainer_name' => $trainer ? $trainer->fname . ' ' . $trainer->lname : 'Non trouvé',
                        'platform_type' => $training->platform->type ?? 'Non défini'
                    ]);

                    // Créer l'assignation
                    $queue = new UserTrainingQueue();
                    $queue->user_id = $user->id;
                    $queue->category_id = $training->category_id;
                    $queue->training_id = $training->id;
                    $queue->date_start = $start_date;
                    $queue->date_due = $end_date;
                    $queue->training_group_id = $training_group_id;
                    $queue->job_training_group_id = 0;
                    $queue->company_id = $this->company->id;
                    $queue->priority = 2;
                    $queue->completed = 0;
                    $queue->save();



                    $assigned_count++;



                } catch (\Exception $e) {
                    $skipped_count++;
                    \Log::error('Erreur lors de l\'assignation de groupe de formations par filtres: ' . $e->getMessage());
                }
            }
        }

        \Log::info('Fin assignation de groupe de formations par filtres', [
            'assigned_count' => $assigned_count,
            'skipped_count' => $skipped_count
        ]);

        // Construire le message avec les filtres appliqués
        $filters_text = [];
        if ($department_id) {
            $department = Department::find($department_id);
            $filters_text[] = 'Département: ' . ($department ? $department->name : 'N/A');
        }
        if ($subdepartment_id) {
            $subdepartment = Subdepartment::find($subdepartment_id);
            $filters_text[] = 'Sous-département: ' . ($subdepartment ? $subdepartment->name : 'N/A');
        }
        if ($location_id) {
            $location = Location::find($location_id);
            $filters_text[] = 'Emplacement: ' . ($location ? $location->name : 'N/A');
        }
        if ($employer_id) {
            $employer = Employer::find($employer_id);
            $filters_text[] = 'Employeur: ' . ($employer ? $employer->name : 'N/A');
        }

        $filters_summary = implode(', ', $filters_text);

        if ($assigned_count > 0) {
            LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
        }

        $message = $this->queuedAssignmentMessage($start_date);

        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * select_job_itinerary - Page de sélection d'itinéraire de travail pour un groupe d'utilisateurs
     */
    public function select_job_itinerary(Request $request, $locale, $user_group_id)
    {
        $userGroup = Group::find($user_group_id);

        if (!$userGroup) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.group_not_found'));
        }

        // Récupérer les utilisateurs du groupe
        $users = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->whereHas('user_groups', function($query) use ($user_group_id) {
                $query->where('group_id', $user_group_id);
            })
            ->get();

        // Récupérer tous les itinéraires de travail disponibles
        $jobItineraries = JobTrainingGroup::where('company_id', $this->company->id)
            ->visibleToUser($this->user)
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function($itinerary) {
                $itinerary->training_count = $itinerary->trainings->count();
                return $itinerary;
            });

        return view('training.user-training.select-job-itinerary', [
            'userGroup' => $userGroup,
            'users' => $users,
            'user_count' => $users->count(),
            'jobItineraries' => $jobItineraries
        ]);
    }

    /**
     * select_job_itinerary_filters - Page de sélection d'itinéraire de travail pour des filtres
     */
    public function select_job_itinerary_filters(Request $request, $locale)
    {
        // Récupérer tous les paramètres de filtres
        $department_id = $request->query('department_id');
        $subdepartment_id = $request->query('subdepartment_id');
        $employer_id = $request->query('employer_id');
        $position_id = $request->query('position_id');
        $location_id = $request->query('location_id');
        $section_id = $request->query('section_id');
        $team_id = $request->query('team_id');
        $employee_category_id = $request->query('employee_category_id');
        $birth_place_id = $request->query('birth_place_id');
        $minority_id = $request->query('minority_id');
        $gender = $request->query('gender');
        $language_id = $request->query('language_id');
        $work_status = $request->query('work_status');
        $all_active = $request->query('all_active');

        // Construire la requête pour récupérer les utilisateurs selon les filtres
        $usersQuery = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

        // Appliquer tous les filtres
        if ($department_id) {
            $usersQuery->where('department_id', $department_id);
        }
        if ($subdepartment_id) {
            $usersQuery->where('subdepartment_id', $subdepartment_id);
        }
        if ($employer_id) {
            $usersQuery->where('employer_id', $employer_id);
        }
        if ($position_id) {
            $usersQuery->where('work_id', $position_id);
        }
        if ($location_id) {
            $usersQuery->where('location_id', $location_id);
        }
        if ($section_id) {
            $usersQuery->where('section_id', $section_id);
        }
        if ($team_id) {
            $usersQuery->where('team_id', $team_id);
        }
        if ($employee_category_id) {
            $usersQuery->where('employe_category_id', $employee_category_id);
        }
        if ($birth_place_id) {
            $usersQuery->where('place_of_birth_id', $birth_place_id);
        }
        if ($minority_id !== null && $minority_id !== '') {
            $usersQuery->where('minority', $minority_id);
        }
        if ($gender !== null && $gender !== '') {
            $usersQuery->where('sex', $gender);
        }
        if ($language_id) {
            $usersQuery->where('lang', $language_id);
        }
        if ($work_status !== null && $work_status !== '') {
            $usersQuery->where('job_status', $work_status);
        }

        $users = $usersQuery->get();

        // Récupérer tous les itinéraires de travail disponibles
        $jobItineraries = JobTrainingGroup::where('company_id', $this->company->id)
            ->visibleToUser($this->user)
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function($itinerary) {
                $itinerary->training_count = $itinerary->trainings->count();
                return $itinerary;
            });

        return view('training.user-training.select-job-itinerary-filters', [
            'users' => $users,
            'user_count' => $users->count(),
            'jobItineraries' => $jobItineraries,
            'department_id' => $department_id,
            'subdepartment_id' => $subdepartment_id,
            'employer_id' => $employer_id,
            'position_id' => $position_id,
            'location_id' => $location_id,
            'section_id' => $section_id,
            'team_id' => $team_id,
            'employee_category_id' => $employee_category_id,
            'birth_place_id' => $birth_place_id,
            'minority_id' => $minority_id,
            'gender' => $gender,
            'language_id' => $language_id,
            'work_status' => $work_status,
            'all_active' => $all_active
        ]);
    }

    /**
     * job itinerary direct for user group, ok
     */
    public function store_user_job_itinerary_direct(Request $request, $locale)
    {
        $validation = [
            'user_group_id' => 'required',
            'job_itinerary_id' => 'required',
            'start_date' => 'required'
        ];
        $request->validate($validation);

        $user_group_id = $request->user_group_id;
        $job_itinerary_id = $request->job_itinerary_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $userGroup = Group::find($user_group_id);
        $jobItinerary = JobTrainingGroup::find($job_itinerary_id);

        if (!$userGroup || !$jobItinerary) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_data'));
        }

        // Récupérer les utilisateurs du groupe
        $users = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0)
            ->whereHas('user_groups', function($query) use ($user_group_id) {
                $query->where('group_id', $user_group_id);
            })
            ->get();

        // Récupérer toutes les formations du groupe d'itinéraire directement depuis job_training_selection
        // pour s'assurer de récupérer toutes les formations liées au groupe
        $trainings = Training::join('job_training_selection', 'training.id', '=', 'job_training_selection.training_id')
            ->where('job_training_selection.job_training_group_id', $job_itinerary_id)
            ->where('training.company_id', $this->company->id)
            ->where('training.is_archived', 0)
            ->where('training.active', 1)
            ->select('training.*')
            ->get();

        $success_count = 0;
        $error_count = 0;

        foreach ($users as $user) {
            foreach ($trainings as $training) {
                // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('priority', 2)
                    ->where('completed', 0)
                    ->first();

                if ($existing_assignment) {
                    $error_count++;
                    continue;
                }

                $queue = new UserTrainingQueue();
                $queue->user_id = $user->id;
                $queue->category_id = $training->category_id;
                $queue->training_id = $training->id;
                $queue->date_start = $start_date;
                $queue->date_due = $end_date;
                $queue->training_group_id = 0;
                $queue->job_training_group_id = $jobItinerary->id;
                $queue->company_id = $this->company->id;
                $queue->priority = 2;
                $queue->completed = 0;
                $queue->save();

                $success_count++;
            }
        }
        if ($success_count > 0) {
            LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
        }

        $message = $this->queuedAssignmentMessage($start_date);
        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * filters for job itinerary direct for user group, ok
     */
    public function store_user_job_itinerary_filters_direct(Request $request, $locale)
    {
        $validation = [
            'job_itinerary_id' => 'required',
            'start_date' => 'required'
        ];
        $request->validate($validation);

        $job_itinerary_id = $request->job_itinerary_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $department_id = $request->department_id;
        $subdepartment_id = $request->subdepartment_id;
        $employer_id = $request->employer_id;
        $position_id = $request->position_id;
        $location_id = $request->location_id;
        $section_id = $request->section_id;
        $team_id = $request->team_id;
        $employee_category_id = $request->employee_category_id;
        $birth_place_id = $request->birth_place_id;
        $minority_id = $request->minority_id;
        $gender = $request->gender;
        $language_id = $request->language_id;
        $work_status = $request->work_status;

        $jobItinerary = JobTrainingGroup::find($job_itinerary_id);

        if (!$jobItinerary) {
            return redirect()->route('training.user-assign.groups', [$locale])->with('error', __('app.invalid_data'));
        }

        // Construire la requête pour récupérer les utilisateurs selon les filtres
        $usersQuery = User::where('company_id', $this->company->id)
            ->whereIn('status', [1, 2, 3, -10])->where('is_deleted', 0);

        // Appliquer tous les filtres
        if ($department_id) {
            $usersQuery->where('department_id', $department_id);
        }
        if ($subdepartment_id) {
            $usersQuery->where('subdepartment_id', $subdepartment_id);
        }
        if ($employer_id) {
            $usersQuery->where('employer_id', $employer_id);
        }
        if ($position_id) {
            $usersQuery->where('work_id', $position_id);
        }
        if ($location_id) {
            $usersQuery->where('location_id', $location_id);
        }
        if ($section_id) {
            $usersQuery->where('section_id', $section_id);
        }
        if ($team_id) {
            $usersQuery->where('team_id', $team_id);
        }
        if ($employee_category_id) {
            $usersQuery->where('employe_category_id', $employee_category_id);
        }
        if ($birth_place_id) {
            $usersQuery->where('place_of_birth_id', $birth_place_id);
        }
        if ($minority_id !== null && $minority_id !== '') {
            $usersQuery->where('minority', $minority_id);
        }
        if ($gender !== null && $gender !== '') {
            $usersQuery->where('sex', $gender);
        }
        if ($language_id) {
            $usersQuery->where('lang', $language_id);
        }
        if ($work_status !== null && $work_status !== '') {
            $usersQuery->where('job_status', $work_status);
        }

        $users = $usersQuery->get();
        
        // Récupérer toutes les formations du groupe d'itinéraire directement depuis job_training_selection
        // pour s'assurer de récupérer toutes les formations liées au groupe
        $trainings = Training::join('job_training_selection', 'training.id', '=', 'job_training_selection.training_id')
            ->where('job_training_selection.job_training_group_id', $job_itinerary_id)
            ->where('training.company_id', $this->company->id)
            ->where('training.active', 1)
            ->select('training.*')
            ->get();

        $success_count = 0;
        $error_count = 0;

        foreach ($users as $user) {
            foreach ($trainings as $training) {
                // Vérifier si la formation n'est pas déjà assignée à cet utilisateur
                $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('priority', 2)
                    ->where('completed', 0)
                    ->first();

                if ($existing_assignment) {
                    $error_count++;
                    continue;
                }

                $queue = new UserTrainingQueue();
                $queue->user_id = $user->id;
                $queue->category_id = $training->category_id;
                $queue->training_id = $training->id;
                $queue->date_start = $start_date;
                $queue->date_due = $end_date;
                $queue->training_group_id = 0;
                $queue->job_training_group_id = $job_itinerary_id;
                $queue->company_id = $this->company->id;
                $queue->priority = 2;
                $queue->completed = 0;

                if($queue->save()){
                    $success_count++;
                }else{
                    $error_count++;
                }
            }
        }

        if ($success_count > 0) {
            LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
        }

        $message = $this->queuedAssignmentMessage($start_date);
        return redirect()->route('training.user-assign.groups', [$locale])->with('success', $message);
    }

    /**
     * atestation_module
     */
    public function atestation_module(Request $request)
    {
        $user_training_id = $request->user_training_id;
        $user_training_module_id = $request->user_training_module_id;

        $user_training = UserTraining::find($user_training_id);
        $user_training_module = UserTrainingModule::find($user_training_module_id);
        if ($user_training && $user_training_module)
        {
            $this->check_company($user_training);

            $user_training_module->completion_date = date('Y-m-d');
            $user_training_module->score = 80;
            $user_training_module->save();
            
            foreach ($user_training->track_records as $track_record)
            {
                if ($track_record->module_id == $user_training_module->module_id)
                {
                    $track_record = AppController::save_track_record($track_record);
                }
            }
            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else 
        {
            $this->not_found();
        }
    }

    /**
     * save_signature
     */
    public function save_signature(Request $request)
    {
        $user_training_id = $request->user_training_id;
        $signature = $request->signature;

        $user_training = UserTraining::find($user_training_id);
        if ($user_training)
        {
            $user_training->signature = $signature;
            $user_training->save();
        }
    }

    /**
     * upload
     */
    public function upload(Request $request, $locale)
    {
        $data = [];

        $id = $request->id;

        $user_training = UserTraining::find($id);

        if (!$user_training) {
            $this->not_found();
        }

        $this->check_company($user_training);

        $data["user_training"] = $user_training;

        return view('training.user-training.upload', $data);
    }

    /**
     * store_upload
     */
    public function store_upload(Request $request, $locale)
    {
        $user_training_id = $request->input('user_training_id');
        $user_training = UserTraining::find($user_training_id);

        if ($user_training) {
            $this->check_company($user_training);
            
            if ($request->hasFile('documents')) {
                try {
                    // S'assurer que les chemins sont initialisés
                    $this->set_path();
                    
                    $file_paths = $this->store_files($request->file('documents'), 'documents');
                    \Log::info('Fichiers téléversés:', ['file_paths' => $file_paths]);
                    
                    $existing_documents = $this->unserialize($user_training->trainer_documents);
                    if (!is_array($existing_documents)) {
                        $existing_documents = [];
                    }
                    
                    $documents = array_merge($existing_documents, $file_paths);
                    \Log::info('Documents combinés:', ['documents' => $documents]);
                    
                    $user_training->trainer_documents = serialize($documents);
                    \Log::info('Avant sauvegarde - user_training->trainer_documents:', ['trainer_documents' => $user_training->trainer_documents]);
                    
                    if ($user_training->save()) {
                        \Log::info('Sauvegarde réussie pour user_training ID: ' . $user_training_id);
                        // Vérifier après sauvegarde
                        $saved = UserTraining::find($user_training_id);
                        \Log::info('Après sauvegarde - trainer_documents dans DB:', ['trainer_documents' => $saved->trainer_documents]);
                        
                        return redirect()->route('assign-users.view', [$locale, $user_training->user_id])->with('success', __('message.successfully_registered'));
                    } else {
                        \Log::error('Échec de la sauvegarde pour user_training ID: ' . $user_training_id);
                        return redirect()->back()->with('error', __('message.error_deleting'));
                    }
                } catch (\Exception $e) {
                    \Log::error('Erreur lors du téléversement de documents pour user_training ' . $user_training_id . ': ' . $e->getMessage());
                    \Log::error('Stack trace: ' . $e->getTraceAsString());
                    return redirect()->back()->with('error', __('message.error_deleting') . ': ' . $e->getMessage());
                }
            } else {
                \Log::warning('Aucun fichier dans la requête pour user_training ID: ' . $user_training_id);
                return redirect()->back()->with('error', __('app.no_results_found'));
            }
        } else {
            \Log::error('UserTraining non trouvé avec ID: ' . $user_training_id);
            $this->not_found();
        }
    }

    /**
     * bulk_action
     */
    public function bulk_action(Request $request)
    {
        $bulk_action_type = $request->input('bulk_action_type');
        $user_training_ids = $request->input('user_training_id') ?: [];
        if (is_string($user_training_ids))
        {
            $user_training_ids = explode(',', $user_training_ids);
        }
        $user_trainings = UserTraining::whereIn('id', $user_training_ids)->get();
        if ($bulk_action_type == 'delete')
        {
            $success_count = 0;
            foreach ($user_trainings as $user_training)
            {
                $result_destroy = UserTrainingController::destroy_related($user_training, false);

                if ($result_destroy)
                {
                    $success_count++;
                }
            }

            if ($success_count)
            {
                return redirect()->back()->with('success', __('message.successfully_deleted'));
            }
            else 
            {
                return redirect()->back()->with('warning', __('message.not_found'));
            }
        }
        else if ($bulk_action_type == 'reassign')
        {
            $assigned_date = $request->input('assigned_date');
            $due_date = $request->input('due_date');

            $success_count = 0;
            $users = [];
            $trainings = [];
            foreach ($user_trainings as $user_training)
            {
                $user = $user_training->user;
                $training = $user_training->training;
                $refresh = $training->refresh;

                $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('priority', 1)
                    ->where('completed', 0)
                    ->first();

                if ($existing_assignment) 
                {
                    continue;
                }
                
                $exist_user_trainings = UserTraining::where('user_id', $user_training->user_id)
                        ->where('training_id', $user_training->training_id)
                        ->where('attestation', 0)
                        ->where('certification', 0)
                        ->exists();
                if ($exist_user_trainings)
                {
                    continue;
                }

                $start_date = $assigned_date ?: date('Y-m-d');
                $refresh_date = $refresh ? date('Y-m-d', strtotime("+$refresh year")) : null;
                $end_date = $due_date ?: null;

                $queue = new UserTrainingQueue();
                $queue->user_id = $user->id;
                $queue->category_id = $training->category_id;
                $queue->training_id = $training->id;
                $queue->date_start = $start_date;
                $queue->date_due = $end_date;
                $queue->training_group_id = 0;
                $queue->job_training_group_id = 0;
                $queue->company_id = $this->company->id;
                $queue->priority = 1;
                $queue->completed = 0;
                $queue->reassign = 1;
                $queue = $queue->save();
                if ($queue)
                {
                    $success_count++;
                    $users[$user->id] = $user;
                    $trainings[$training->id] = $training;
                    
                    $completed_user_trainings = UserTraining::where('user_id', $user_training->user_id)
                        ->where('training_id', $user_training->training_id)
                        ->get();
                    foreach ($completed_user_trainings as $completed_user_training)
                    {
                        $completed_user_training->expired = 0;
                        $completed_user_training->save();
                    }
                }
            }

            if ($success_count > 0) 
            {
                if (!$this->isFutureAssignmentDate($start_date)) {
                    Artisan::call('training:queue-assign', ['priority' => 1]);
                }

                $users = collect($users);
                $trainings = collect($trainings);
                LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
                $message = $this->isFutureAssignmentDate($start_date)
                    ? __('app.trainings_queued_for_future_date')
                    : __('app.trainings_reassigned');
                return redirect()->back()->with('success', $message);
            }
            else 
            {
                return redirect()->back()->with('warning', __('app.nothing_reassigned'));
            }
        }
        else if ($bulk_action_type == 'hide')
        {
            $success_count = 0;
            foreach ($user_trainings as $user_training)
            {
                $user_training->expired = 0;
                $user_training->save();

                $success_count++;
            }

            if ($success_count)
            {
                return redirect()->back()->with('success', __('message.successfully_deleted'));
            }
            else 
            {
                return redirect()->back()->with('warning', __('message.not_found'));
            }
        }

        return redirect()->back();
    }
    
    /**
     * expired
     */
    public function expired(Request $request, $locale)
    {
        $data = array();

        $type = $request->type ?? 'lms';
        switch ($type) 
        {
            case 'lms';
                $category_id = 1;
                $platform_id = 1;
                $training_iconify_icon = 'healthicons:i-training-class-outline';
                $training_category_name = 'online_training_and_evaluation';
                break;
            case 'presentiel';
                $category_id = 1;
                $platform_id = 2;
                $training_iconify_icon = 'mdi:account-group';
                $training_category_name = 'presentiel_trainings';
                break;
            case 'procedure';
                $category_id = 2;
                $platform_id = null;
                $training_iconify_icon = 'ant-design:delivered-procedure-outlined';
                $training_category_name = 'online_reading_procedures';
                break;
            default:
                $category_id = 1;
                $platform_id = 1;
                $training_iconify_icon = 'healthicons:i-training-class-outline';
                $training_category_name = 'online_training_and_evaluation';
        }

        $request_data = $request->all();
        $parameters = $request_data;
        $parameters['locale'] = $locale;
        $request_data = $this->set_request_data($request_data);

        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        $select_colomns = [
            'user_training.id',
            'user_training.attestation', 
            'user_training.certification',
            'user_training.attest_date',
            'user_training.cert_date',
            'user_training.refresh_date',
            'user_training.prev_attestations',
            'user_training.assigned_date',
            'user_training.due_date',
            'user_training.user_id'
        ];
        if ($type == 'presentiel')
        {
            $select_colomns[] = 'assigned_training.training_id';
            $training_table = 'training_assigned';
        }
        else 
        {
            $select_colomns[] = 'user_training.training_id';
            $training_table = 'training_user';
        }
        $qb_user_trainings = UserTraining::select($select_colomns);
        $qb_user_trainings = $qb_user_trainings->leftJoin('assigned_training', 'assigned_training.user_training_id', '=', 'user_training.id');
        $qb_user_trainings = $qb_user_trainings->leftJoin('training AS training_user', 'training_user.id', '=', 'user_training.training_id');
        $qb_user_trainings = $qb_user_trainings->leftJoin('training AS training_assigned', 'training_assigned.id', '=', 'assigned_training.training_id');
        $qb_user_trainings = $qb_user_trainings->leftJoin('users', 'users.id', '=', 'user_training.user_id');
        $qb_user_trainings = $qb_user_trainings->where('users.is_deleted', 0)->where('users.status', '!=', 0);
        $qb_user_trainings = $qb_user_trainings->where('assigned_training.company_id', $this->company->id);
        $qb_user_trainings = $qb_user_trainings->where(function ($query) use ($category_id, $platform_id)
        {
            $query->where(function ($query_user_training) use ($category_id, $platform_id)
            {
                $query_user_training = $query_user_training->where('training_user.category_id', $category_id);
                if ($platform_id)
                {
                    $query_user_training = $query_user_training->where('training_user.platform_id', $platform_id);
                }
            })
            ->orWhere(function ($query_assigned_training) use ($category_id, $platform_id)
            {
                $query_assigned_training = $query_assigned_training->where('training_assigned.category_id', $category_id);
                if ($platform_id)
                {
                    $query_assigned_training = $query_assigned_training->where('training_assigned.platform_id', $platform_id);
                }
            });
        });
        $qb_user_trainings = $qb_user_trainings->whereNotNull('user_training.refresh_date');
        $qb_user_trainings = $qb_user_trainings->whereRaw('IFNULL(user_training.expired, 1) = 1');
        $qb_user_trainings = $qb_user_trainings->whereDate('user_training.refresh_date', '<=', Carbon::now()->addMonth());
        $qb_user_trainings = $qb_user_trainings->groupBy('user_training.id');

        $attestation = $request_data['attestation'] ?? '';
        $certification = $request_data['certification'] ?? '';
        $user_name = $request_data['user_name'] ?? '';
        if ($attestation == '0') $qb_user_trainings = $qb_user_trainings->where('user_training.attestation', 0);
        else if ($attestation == '1') $qb_user_trainings = $qb_user_trainings->where('user_training.attestation', '>=', 1);
        if ($certification == '0') $qb_user_trainings = $qb_user_trainings->where('user_training.certification', 0);
        else if ($certification == '1') $qb_user_trainings = $qb_user_trainings->where('user_training.certification', '>=', 1);
        if ($user_name)
        {
            $qb_user_trainings = $qb_user_trainings->where(function ($query) use ($user_name)
            {
                $query->where('users.fname', 'like', "%$user_name%")
                    ->orWhere('users.lname', 'like', "%$user_name%")
                    ->orWhere('users.uid', 'like', "%$user_name%")
                    ->orWhere('users.nas', 'like', "%$user_name%");
            });
        }
        $this->set_qb('refresh', 'user_training.refresh_date', '=', $qb_user_trainings);
        $this->set_qb('department_id', "$training_table.department_id", '=', $qb_user_trainings);
        $this->set_qb('subdepartment_id', "$training_table.subdepartment_id", '=', $qb_user_trainings);
         $this->set_qb('location_id', "$training_table.location_id", '=', $qb_user_trainings);
        $this->set_qb('prefix', "$training_table.prefix", 'like', $qb_user_trainings);
        $this->set_qb('rev', "$training_table.rev", 'like', $qb_user_trainings);
        $this->set_qb('prefix', "$training_table.prefix", 'like', $qb_user_trainings);
        $this->set_qb('training_name', "$training_table.name", 'like', $qb_user_trainings);

        $sort_by = $request->get('sort_by', 'user_training.refresh_date');
        $sort_order = $request->get('sort_order', 'asc');
        if ($sort_by == 'users.fullnames')
        {
            $qb_user_trainings = $qb_user_trainings->orderBy('users.fname', $sort_order);
            $qb_user_trainings = $qb_user_trainings->orderBy('users.lname', $sort_order);
            $qb_user_trainings = $qb_user_trainings->orderBy('users.uid', $sort_order);
            $qb_user_trainings = $qb_user_trainings->orderBy('users.nas', $sort_order);
        }
        else 
        {
            $qb_user_trainings = $qb_user_trainings->orderBy($sort_by, $sort_order);
        }

        $user_trainings = $qb_user_trainings->paginate($this->setting->paginate);
        
        $data['parameters'] = $parameters;

        $data['yes_or_no_lists'] = RList::where('type', 'yes_or_no')->get();
        $data['departments'] = Department::where('company_id', $this->company->id)->get();
        $data['subdepartments'] = Subdepartment::where('company_id', $this->company->id)->get();
        $data['locations'] = Location::where('company_id', $this->company->id)->get();
        
        $data['type'] = $type;
        $data['category_id'] = $category_id;
        $data['platform_id'] = $platform_id;
        $data['training_iconify_icon'] = $training_iconify_icon;
        $data['training_category_name'] = $training_category_name;
        $data['user_trainings'] = $user_trainings;

        $data['sort_by'] = $sort_by;
        $data['sort_order'] = $sort_order;

        $data['training_table'] = $training_table;

        return view('training.user-assign.expired', $data);
    }

    /**
     * True si la date d'assignation est strictement après aujourd'hui.
     */
    private function isFutureAssignmentDate(?string $start_date): bool
    {
        if (!$start_date) {
            return false;
        }

        try {
            return Carbon::parse($start_date)->startOfDay()->gt(Carbon::today());
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Met une formation (ou formulaire/rapport) en file d'attente d'assignation.
     */
    private function enqueueAssignment($user, $item, $start_date, $end_date, int $priority, array $extra = []): bool
    {
        $category_id = $extra['category_id'] ?? ($item->category_id ?? null);

        $existing = UserTrainingQueue::where('user_id', $user->id)
            ->where('training_id', $item->id)
            ->where('category_id', $category_id)
            ->where('priority', $priority)
            ->where('completed', 0)
            ->first();

        if ($existing) {
            return false;
        }

        $queue = new UserTrainingQueue();
        $queue->user_id = $user->id;
        $queue->category_id = $category_id;
        $queue->training_id = $item->id;
        $queue->date_start = $start_date;
        $queue->date_due = $end_date;
        $queue->training_group_id = $extra['training_group_id'] ?? 0;
        $queue->job_training_group_id = $extra['job_training_group_id'] ?? 0;
        $queue->company_id = $extra['company_id'] ?? $this->company->id;
        $queue->priority = $priority;
        $queue->completed = 0;
        if (isset($extra['reassign'])) {
            $queue->reassign = $extra['reassign'];
        }
        if (isset($extra['training_update'])) {
            $queue->training_update = $extra['training_update'];
        }
        if (isset($extra['source'])) {
            $queue->source = $extra['source'];
        }
        $queue->save();

        return true;
    }

    /**
     * Message de succès selon que l'assignation est immédiate (20h) ou planifiée à une date future.
     */
    private function queuedAssignmentMessage(?string $start_date): string
    {
        return $this->isFutureAssignmentDate($start_date)
            ? __('app.trainings_queued_for_future_date')
            : __('app.trainings_queued_message_info');
    }
}
